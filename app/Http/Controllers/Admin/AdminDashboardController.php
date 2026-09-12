<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Product;
use App\Models\ProductionQuotation;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Admin dashboard shell — mirrors FacultyDashboardController::index().
     * The shell itself renders NO KPI numbers: #panel-overview is a lazy
     * <turbo-frame> that fetches admin.overview, and only that partial reads
     * $kpis. buildKpis() used to run here as well, so every admin page load
     * paid for 11 aggregates (6 of them whereHas subqueries) twice over.
     */
    public function index(Request $request)
    {
        $profile = Auth::user()->profile;
        $user    = Auth::user();

        return view('admindash', [
            'profile'     => $profile,
            'user'        => $user,
            'initialTab'  => $request->query('tab', 'overview'),
        ]);
    }

    /**
     * Turbo Frame endpoint (id="overview-panel"). Server-renders the KPI
     * cards + empty chart canvases; overview.js fills the charts via
     * chartData() below so the frame itself stays fast/cacheable.
     */
    public function overview(Request $request)
    {
        if (!$request->header('Turbo-Frame') && !$request->ajax()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admindash-partials.overview', [
            'kpis' => $this->buildKpis(),
        ]);
    }

    private function buildKpis(): array
    {
        $totalUsers   = User::withRole('user')->count();
        $totalFaculty = User::withRole('faculty')->count();
        $products     = Product::count();
        $orders       = Product::whereIn('status', ['sampling', 'production'])->count();

        $paidSampling   = Quotation::whereHas('product', fn ($q) => $q->whereIn('status', ['sampling', 'production']))->sum('total_price');
        $paidProduction = ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', 'production'))->sum('total_price');
        $revenue        = (float) $paidSampling + (float) $paidProduction;

        $pendingSampling   = Quotation::whereHas('product', fn ($q) => $q->where('status', 'quoted'))->count();
        $pendingProduction = ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', '!=', 'production'))->count();
        $pendingPayments   = $pendingSampling + $pendingProduction;

        $completedSampling   = Quotation::whereHas('product', fn ($q) => $q->whereIn('status', ['sampling', 'production']))->count();
        $completedProduction = ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', 'production'))->count();
        $completedPayments    = $completedSampling + $completedProduction;

        $activeChats = Conversation::where('status', 'open')->count();

        return [
            'total_users'       => $totalUsers,
            'total_faculty'     => $totalFaculty,
            'products'          => $products,
            'orders'            => $orders,
            'revenue'           => round($revenue, 2),
            'pending_payments'  => $pendingPayments,
            'completed_payments'=> $completedPayments,
            'active_chats'      => $activeChats,
        ];
    }

    /**
     * JSON feed powering the Chart.js visuals on the Overview tab.
     * GET /admin/overview/chart-data?range=30
     */
    public function chartData(Request $request)
    {
        $days = (int) $request->query('range', 30);
        $days = max(7, min($days, 90));
        $start = Carbon::now()->subDays($days - 1)->startOfDay();

        $dateRange = collect(range(0, $days - 1))->map(
            fn ($i) => $start->copy()->addDays($i)->format('Y-m-d')
        );

        // ── Revenue (paid sampling + production invoices, by day) ──
        $samplingRevenue = Quotation::whereHas('product', fn ($q) => $q->whereIn('status', ['sampling', 'production']))
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, SUM(total_price) as total')
            ->groupBy('d')->pluck('total', 'd');

        $productionRevenue = ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', 'production'))
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, SUM(total_price) as total')
            ->groupBy('d')->pluck('total', 'd');

        $revenueSeries = $dateRange->map(fn ($d) => round(
            (float) ($samplingRevenue[$d] ?? 0) + (float) ($productionRevenue[$d] ?? 0), 2
        ));

        // ── New users, by day ──
        $newUsersRaw = User::withRole('user')
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')->pluck('c', 'd');
        $newUsersSeries = $dateRange->map(fn ($d) => (int) ($newUsersRaw[$d] ?? 0));

        // ── Orders (products created), by day ──
        $ordersRaw = Product::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')->pluck('c', 'd');
        $ordersSeries = $dateRange->map(fn ($d) => (int) ($ordersRaw[$d] ?? 0));

        // ── Payments: paid vs pending (all-time snapshot, doughnut) ──
        $paidCount = Quotation::whereHas('product', fn ($q) => $q->whereIn('status', ['sampling', 'production']))->count()
            + ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', 'production'))->count();
        $pendingCount = Quotation::whereHas('product', fn ($q) => $q->where('status', 'quoted'))->count()
            + ProductionQuotation::whereHas('product', fn ($q) => $q->where('procurement_status', '!=', 'production'))->count();

        // ── Product status distribution ──
        $statusCounts = Product::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $statusLabels = ['pending' => 'Pending', 'request_quote' => 'Under Review', 'quoted' => 'Quoted', 'sampling' => 'Sampling', 'production' => 'Production'];

        return response()->json([
            'labels' => $dateRange->map(fn ($d) => Carbon::parse($d)->format('M d'))->values(),
            'revenue' => $revenueSeries->values(),
            'new_users' => $newUsersSeries->values(),
            'orders' => $ordersSeries->values(),
            'payments' => ['paid' => $paidCount, 'pending' => $pendingCount],
            'product_status' => [
                'labels' => collect($statusLabels)->values(),
                'data'   => collect($statusLabels)->keys()->map(fn ($k) => (int) ($statusCounts[$k] ?? 0))->values(),
            ],
        ]);
    }

    /**
     * Lightweight recent-activity feed for the overview panel.
     * Pulls the newest few conversations, products, and payments together.
     */
    public function recentActivity()
    {
        $recentProducts = Product::with('user.profile')->latest()->limit(5)->get()->map(fn ($p) => [
            'icon'  => 'product',
            'title' => "New product \"{$p->name}\"",
            'meta'  => trim(($p->user->profile->first_name ?? '') . ' ' . ($p->user->profile->last_name ?? '')) ?: $p->user->email,
            'time'  => $p->created_at->diffForHumans(),
            'ts'    => $p->created_at->timestamp,
        ]);

        $recentConvos = Conversation::with('customer.profile')->latest()->limit(5)->get()->map(fn ($c) => [
            'icon'  => 'chat',
            'title' => 'New conversation started',
            'meta'  => trim(($c->customer->profile->first_name ?? '') . ' ' . ($c->customer->profile->last_name ?? '')) ?: $c->customer->email,
            'time'  => $c->created_at->diffForHumans(),
            'ts'    => $c->created_at->timestamp,
        ]);

        $recentPaid = Quotation::with('product.user.profile')
            ->whereHas('product', fn ($q) => $q->whereIn('status', ['sampling', 'production']))
            ->latest()->limit(5)->get()->map(fn ($q) => [
                'icon'  => 'payment',
                'title' => "Payment received — \${$q->total_price}",
                'meta'  => $q->product->name ?? '—',
                'time'  => $q->updated_at->diffForHumans(),
                'ts'    => $q->updated_at->timestamp,
            ]);

        $feed = $recentProducts->concat($recentConvos)->concat($recentPaid)
            ->sortByDesc('ts')->take(10)->values();

        return response()->json(['activity' => $feed]);
    }
}