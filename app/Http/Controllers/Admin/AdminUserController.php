<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /** Turbo Frame shell (id="users-panel"). */
    public function index(Request $request)
    {
        if (!$request->header('Turbo-Frame') && !$request->ajax()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admindash-partials.users');
    }

    // ─────────────────────────────────────────────────────────────
    // FACULTY
    // ─────────────────────────────────────────────────────────────

    /** GET /admin/users/faculty?q= */
    public function facultyList(Request $request)
    {
        $query = User::withRole('faculty')->with('profile')->withTrashed(false);

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($qq) use ($search) {
                $qq->where('email', 'like', "%{$search}%")
                   ->orWhereHas('profile', fn ($p) => $p->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%"));
            });
        }

        $faculty = $query->latest()->get()->map(fn ($f) => $this->facultyToArray($f));

        return response()->json(['success' => true, 'faculty' => $faculty]);
    }

    /** POST /admin/users/faculty — create faculty, auto-assigns the faculty role. */
    public function storeFaculty(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:190|unique:users,email',
            'password'   => 'required|string|min:8|max:100',
        ]);

        $facultyRole = Role::where('name', 'faculty')->firstOrFail();

        $user = DB::transaction(function () use ($data, $facultyRole) {
            $user = User::create([
                'email'        => strtolower($data['email']),
                'password'     => Hash::make($data['password']),
                'role_id'      => $facultyRole->id,
                'is_active'    => true,
                'is_confirmed' => true,
                'email_verified_at' => now(),
            ]);

            UserProfile::create([
                'user_id'    => $user->id,
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
            ]);

            return $user;
        });

        $user->load('profile');

        return response()->json(['success' => true, 'faculty' => $this->facultyToArray($user)], 201);
    }

    /** PATCH /admin/users/faculty/{user} */
    public function updateFaculty(Request $request, User $user)
    {
        abort_unless($user->isFaculty(), 404);

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update(['email' => strtolower($data['email'])]);
        $user->profile()->updateOrCreate(['user_id' => $user->id], [
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
        ]);

        $user->load('profile');

        return response()->json(['success' => true, 'faculty' => $this->facultyToArray($user)]);
    }

    /** DELETE /admin/users/faculty/{user} */
    public function destroyFaculty(User $user)
    {
        abort_unless($user->isFaculty(), 404);

        $user->delete(); // soft delete — User uses SoftDeletes

        return response()->json(['success' => true]);
    }

    /**
     * POST /admin/users/faculty/{user}/reset-password
     * Generates a strong temporary password, hashes + stores it, and
     * returns the PLAINTEXT value exactly once in this response so the
     * admin can relay it to the faculty member. It is never stored or
     * shown again after this.
     */
    public function resetFacultyPassword(User $user)
    {
        abort_unless($user->isFaculty(), 404);

        $tempPassword = Str::password(12, symbols: true);
        $user->update(['password' => Hash::make($tempPassword)]);

        return response()->json([
            'success'        => true,
            'temp_password'  => $tempPassword,
            'message'        => 'Temporary password generated. Share it securely — it will not be shown again.',
        ]);
    }

    private function facultyToArray(User $f): array
    {
        return [
            'id'         => $f->id,
            'first_name' => $f->profile->first_name ?? '',
            'last_name'  => $f->profile->last_name ?? '',
            'full_name'  => trim(($f->profile->first_name ?? '') . ' ' . ($f->profile->last_name ?? '')) ?: '—',
            'email'      => $f->email,
            'is_active'  => (bool) $f->is_active,
            'chat_disabled' => (bool) $f->chat_disabled,
            'created_at' => $f->created_at->format('M d, Y'),
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // NORMAL USERS (brands)
    // ─────────────────────────────────────────────────────────────

    /** GET /admin/users/customers?q=&status= */
    public function customerList(Request $request)
    {
        $query = User::withRole('user')->with('profile');

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($qq) use ($search) {
                $qq->where('email', 'like', "%{$search}%")
                   ->orWhereHas('profile', fn ($p) => $p->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('brand_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        // products_count comes from a single aggregate instead of one COUNT per
        // row (24 rows = 24 extra queries before).
        $users = $query->withCount(['conversationsAsCustomer', 'products'])->latest()->paginate(24)->withQueryString();

        $mapped = $users->getCollection()->map(fn ($u) => [
            'id'          => $u->id,
            'full_name'   => trim(($u->profile->first_name ?? '') . ' ' . ($u->profile->last_name ?? '')) ?: '—',
            'brand_name'  => $u->profile->brand_name ?? '—',
            'email'       => $u->email,
            'is_active'   => (bool) $u->is_active,
            'products_count' => (int) ($u->products_count ?? 0),
            'joined'      => $u->created_at->format('M d, Y'),
        ]);

        return response()->json([
            'success' => true,
            'users'   => $mapped,
            'current_page' => $users->currentPage(),
            'last_page'    => $users->lastPage(),
            'total'        => $users->total(),
        ]);
    }

    /** GET /admin/users/customers/{user} */
    public function showCustomer(User $user)
    {
        abort_unless($user->isUser(), 404);
        $user->load('profile');

        return response()->json([
            'success' => true,
            'user' => [
                'id'                => $user->id,
                'first_name'        => $user->profile->first_name ?? '',
                'last_name'         => $user->profile->last_name ?? '',
                'brand_name'        => $user->profile->brand_name ?? '',
                'email'             => $user->email,
                'is_active'         => (bool) $user->is_active,
                'production_volume' => $user->profile->production_volume ?? '—',
                'situation'         => $user->profile->situation ?? '—',
                'products_count'    => $user->products()->count(),
                'joined'            => $user->created_at->format('M d, Y \a\t h:i A'),
            ],
        ]);
    }

    /** PATCH /admin/users/customers/{user}/toggle-active */
    public function toggleActive(User $user)
    {
        abort_unless($user->isUser(), 404);

        $user->update(['is_active' => !$user->is_active]);

        return response()->json(['success' => true, 'is_active' => (bool) $user->is_active]);
    }
}