<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\UserDashboardController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\BrandDashboardController;
use App\Http\Controllers\Dashboard\FacultyDashboardController;
use App\Http\Controllers\Dashboard\QuotationController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Dashboard\BillingController;
use App\Http\Controllers\Dashboard\SamplingController;
use App\Http\Controllers\Dashboard\ProductionQuoteController;
use App\Http\Controllers\Dashboard\ProductionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Dashboard\ChatPanelController;
use App\Http\Controllers\Faculty\ChatPanelController as FacultyChatPanelController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminBillingController;
use App\Http\Controllers\Dashboard\TechPackController;
use App\Http\Controllers\Dashboard\BillingPinController; // BILLING PIN: new controller


/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/



Route::get('/', function () {
    return view('purlstudios');
})->name('home');
// Public URL is /how-it-works. The route NAME stays 'how-works' so every
// route('how-works') link across the site (navbar, footer, CTAs) picks up the
// new URL automatically.
Route::get('/how-it-works', function () {
    return view('how-works');
})->name('how-works');

// The old URL was already indexed by Google - a 301 passes its ranking signals
// to the new one and keeps any existing links/bookmarks working.
Route::permanentRedirect('/how-works', '/how-it-works');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/terms', function () {
    return view('terms');
})->name('terms');
Route::get('/capabilities', function () {
    return view('capabilities');
})->name('capabilities');
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');
Route::get('/sustainability', function () {
    return view('sustainability-report');
})->name('sustainability');
Route::get('/merchandise', function () {
    return view('merchandise');
})->name('merchandise');

Route::get('/gallery', function () {
    return view('Gallery');
})->name('gallery');

Route::get('/t-shirts', function () {
    return view('t-shirts');
})->name('t-shirts');

Route::get('/hoodies', function () {
    return view('hoodies');
})->name('hoodies');

Route::get('/faqs', function () {
    return view('faqs');
})->name('faqs');

// Blog: /blogs (paginated cards) and /blog/{slug} (one post, own URL).
Route::get('/blogs', [\App\Http\Controllers\BlogController::class, 'index'])->name('blogs');
Route::permanentRedirect('/blog', '/blogs');
Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('blog.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:contact-send')
    ->name('contact.send');

/*
|--------------------------------------------------------------------------
| Auth routes — guests only
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [RegisterController::class, 'showForm'])->name('login');

    Route::post('/login',    [LoginController::class,    'login'])   ->name('login.post');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');

    Route::get('/auth/google',          [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

/*
|--------------------------------------------------------------------------
| OTP verification — NOT inside guest middleware
| because after redirect()->route('login') the guest middleware
| would block the POST if the session still has verify_user_id.
| This route is protected by checking session('verify_user_id') inside
| the controller itself.
|--------------------------------------------------------------------------
*/

Route::post('/verify-otp', [OtpController::class, 'verify'])->name('verify.otp');
Route::post('/resend-otp', [OtpController::class, 'resend'])
    ->name('resend.otp');


/*
|--------------------------------------------------------------------------
| Logout — goes to nav-hero
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    // routes/web.php, right after your existing POST /logout route
Route::get('/logout', function () {
    return redirect()->route('home');
})->name('logout.get');

    

/*
|--------------------------------------------------------------------------
| Authenticated routes — role-based dashboards
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'account.active'])->group(function () {

    Route::get('/dashboard', [LoginController::class, 'redirectToDashboard'])->name('dashboard');

    Route::middleware('role:admin')
        ->get('/admin/dashboard', fn () => view('admindash'))
        ->name('admin.dashboard');

    Route::middleware('role:manufacturer')
        ->get('/factory/dashboard', fn () => view('factorydash'))
        ->name('manufacturer.dashboard');

    Route::middleware('role:faculty')
    ->get('/faculty/dashboard', [FacultyDashboardController::class, 'index'])
    ->name('faculty.dashboard');

  

    Route::middleware('role:user')
    ->get('/user/dashboard', [BrandDashboardController::class, 'index'])
    ->name('brand.dashboard');
});

/*
|--------------------------------------------------------------------------
| Email verification (Laravel built-in signed URLs)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('dashboard');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:verification-send')->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Password reset
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    // A 15-minute code is a longer brute-force window than a 3-minute one, so
    // guessing and mail-sending are rate limited. These are NAMED limiters
    // (see RouteServiceProvider::configureRateLimiting) because an inline
    // throttle:10,1 keys only on sha1(domain|ip) and would put sending,
    // guessing and email verification in one shared bucket.
    //
    // TrustProxies is registered globally with $proxies = '*', so
    // request()->ip() is the real client address behind Fly rather than one
    // bucket for the whole site. Limits are loose enough not to punish an
    // office sitting behind a single NAT address.
    Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])
        ->middleware('throttle:password-otp-send')->name('password.send-otp');
    Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])
        ->middleware('throttle:password-otp-verify')->name('password.verify-otp');
    Route::post('/forgot-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])
        ->middleware('throttle:password-otp-send')->name('password.resend-otp');
    Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
});

/*
|--------------------------------------------------------------------------
| Ajax helpers
|--------------------------------------------------------------------------
*/

// Real-time email uniqueness check used by the signup wizard JS
Route::post('/check-email', function (\Illuminate\Http\Request $request) {

    $request->validate([
        'email' => 'required|email'
    ]);

    $user = \App\Models\User::where(
        'email',
        strtolower($request->email)
    )->first();


    return response()->json([

        'exists' => $user ? true : false,

        'confirmed' => $user ? (bool)$user->is_confirmed : false,

    ]);

})->name('check.email');

/*RESEND EXISTING OTP*/

Route::post('/resend-existing-otp', [RegisterController::class, 'resendExistingOtp'])
    ->name('resend.existing.otp');


// TURBO ROUTES
Route::middleware(['auth', 'account.active'])->group(function () {
      Route::get('/user/dashboard/products', [BrandDashboardController::class, 'products'])
        ->name('dashboard.products');

      Route::middleware('role:faculty,admin')
        ->get('/faculty/dashboard/products', [FacultyDashboardController::class, 'products'])
        ->name('faculty.dashboard.products');       
});



// ─────────────────────────────────────────────────────────────────────────────
// USER DASHBOARD PRODUCT ROUTES
// ─────────────────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'account.active'])->prefix('dashboard')->group(function () {

    // ── Collections ──────────────────────────────────────────────
    Route::post  ('/collections',           [ProductController::class, 'storeCollection'])   ->name('collections.store');
    Route::patch ('/collections/{collection}', [ProductController::class, 'updateCollection'])->name('collections.update');
    Route::delete('/collections/{collection}', [ProductController::class, 'destroyCollection'])->name('collections.destroy');

    // ── Products ─────────────────────────────────────────────────
    Route::post  ('/products/upload',       [ProductController::class, 'storeUpload'])       ->name('products.storeUpload');
    Route::patch ('/products/{product}',    [ProductController::class, 'update'])            ->name('products.update');
    Route::delete('/products/{product}',    [ProductController::class, 'destroy'])           ->name('products.destroy');
    Route::get('/products/{product}/download', 
    [BrandDashboardController::class, 'download']
)->name('products.download');

 // ⭐ REQUEST QUOTE (ROLE PROTECTED)
    Route::middleware('role:user')->post(
        '/products/{product}/request-quote',
        [ProductController::class, 'requestQuote']
    );
    
});

// QUOTE FACULTY DASHBOARD ROUTES
Route::middleware(['auth', 'role:faculty','account.active'])
    ->prefix('faculty/dashboard')
    ->name('faculty.dashboard.')
    ->group(function () {
        Route::get('/products', [FacultyDashboardController::class, 'products'])->name('products');
        Route::patch('/products/{product}/status', [FacultyDashboardController::class, 'updateProductStatus'])->name('products.status');
        Route::get('/products/{product}/quote', [FacultyDashboardController::class, 'quoteBuilder'])->name('products.quote');
        Route::post('/products/{product}/quote', [FacultyDashboardController::class, 'storeQuote'])->name('products.quote.store');
        
        // FACULTY DOWNLOAD AND VIEW ROUTES
         Route::get('/products/{product}/download', [FacultyDashboardController::class, 'download'])
    ->name('faculty.dashboard.products.download');

// Additive: the whole tech pack (sheet + generated charts + customer
// uploads) as a single ZIP. The individual download above is untouched.
// NOTE: named relative to the group's "faculty.dashboard." prefix, so the
// full name is faculty.dashboard.products.download-folder.
Route::get('/products/{product}/download-folder', [FacultyDashboardController::class, 'downloadFolder'])
    ->name('products.download-folder');

Route::get('/products/{product}/view', [FacultyDashboardController::class, 'showProduct'])
    ->name('faculty.dashboard.products.view');
    });

    // USER LIVE STATUS POLLING ROUTE

    Route::middleware(['auth', 'role:user', 'account.active'])->group(function () {
    Route::get('/dashboard/products/status-poll', [ProductController::class, 'statusPoll'])
        ->name('dashboard.products.status-poll');

    Route::get('/dashboard/products/{product}/quote', [QuotationController::class, 'show'])
        ->name('dashboard.products.quote.show');

    Route::get('/dashboard/quotes', [QuotationController::class, 'index'])
        ->name('dashboard.quotes.index');
});

 Route::middleware(['auth', 'account.active'])->group(function () {
   Route::get('/notifications', [NotificationController::class, 'index']);
Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);
Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);
// ← NEW: Mark tab badges as seen
    Route::post('/notifications/tab-seen', [NotificationController::class, 'markTabSeen'])
        ->name('notifications.tab.seen');
});

// STRIPE CHECKOUT ROUTES
Route::middleware('auth')->group(function () {
    Route::post('/dashboard/products/{product}/checkout', [StripeCheckoutController::class, 'createSession'])
        ->name('products.checkout');

    Route::get('/dashboard/products/checkout/success', [StripeCheckoutController::class, 'success'])
        ->name('products.checkout.success');

    Route::get('/dashboard/products/checkout/cancel', [StripeCheckoutController::class, 'cancel'])
        ->name('products.checkout.cancel');
});

// Webhook — must be public, no auth, no CSRF
Route::post('/stripe/webhook', [StripeCheckoutController::class, 'handleWebhook'])
    ->name('stripe.webhook');

// Procurement Routes
use App\Http\Controllers\Dashboard\ProcurementController;

Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/dashboard/procurement', [ProcurementController::class, 'index'])
        ->name('dashboard.procurement');


        Route::get('/dashboard/products/{product}/production-quote', [QuotationController::class, 'showProduction'])
    ->name('dashboard.products.production-quote.show');
});


// faculty procurement status routes

Route::middleware(['auth', 'role:faculty', 'account.active'])
    ->prefix('faculty/dashboard')
    ->name('faculty.dashboard.')
    ->group(function () {
        // ...your existing routes stay as-is

        
  Route::get('/products/{product}/production-quote', [FacultyDashboardController::class, 'productionQuoteBuilder'])
            ->name('products.production-quote');

        Route::post('/products/{product}/production-quote', [FacultyDashboardController::class, 'storeProductionQuote'])
            ->name('products.production-quote.store');

        Route::patch('/products/{product}/sampling-status', [FacultyDashboardController::class, 'updateSamplingStatus'])
            ->name('products.sampling-status');
        Route::patch('/products/{product}/production-status', [FacultyDashboardController::class, 'updateProductionStatus'])
            ->name('products.production-status');
            Route::get('/billing', [FacultyDashboardController::class, 'billing'])->name('billing');
Route::get('/sampling', [FacultyDashboardController::class, 'sampling'])->name('sampling');
Route::get('/production-quoting', [FacultyDashboardController::class, 'productionQuoting'])->name('production-quoting');
Route::get('/production', [FacultyDashboardController::class, 'production'])->name('production');

Route::get('/products/{product}/quote-view', [FacultyDashboardController::class, 'showQuoteForFaculty'])->name('products.quote-view');
Route::get('/products/{product}/production-quote-view', [FacultyDashboardController::class, 'showProductionQuoteForFaculty'])->name('products.production-quote-view');
   Route::get('/billing/card/{product}', [FacultyDashboardController::class, 'billingCard'])
            ->name('billing.card');
    });


    Route::middleware(['auth', 'role:user', 'account.active'])->group(function () {
    Route::get('/dashboard/billing', [BillingController::class, 'index'])
        ->middleware('billing.pin') // BILLING PIN: gates this route behind the PIN
        ->name('dashboard.billing');
Route::get('/dashboard/sampling', [SamplingController::class, 'index'])->name('dashboard.sampling');
Route::get('/dashboard/production', [ProductionController::class, 'index'])->name('dashboard.production');
Route::get('/dashboard/chat', [ChatPanelController::class, 'index'])->name('dashboard.chat');
Route::get('/dashboard/settings', [SettingsController::class, 'index'])->name('dashboard.settings');
Route::post('/dashboard/settings/update', [SettingsController::class, 'update'])->name('dashboard.settings.update');
Route::post('/dashboard/settings/avatar', [SettingsController::class, 'uploadAvatar'])->name('dashboard.settings.avatar');
Route::post('/dashboard/settings/password', [SettingsController::class, 'updatePassword'])->name('dashboard.settings.password');

// BILLING PIN: new routes — unlock/lock the Billing tab, and set/change the PIN from Settings
Route::post('/dashboard/billing/unlock', [BillingPinController::class, 'unlock'])
    ->middleware('throttle:10,1')
    ->name('dashboard.billing.unlock');
Route::post('/dashboard/billing/lock', [BillingPinController::class, 'lock'])
    ->name('dashboard.billing.lock');
Route::post('/dashboard/settings/billing-pin/send-otp', [BillingPinController::class, 'sendOtp'])
    ->middleware('throttle:5,1')
    ->name('dashboard.settings.billing-pin.send-otp');
Route::post('/dashboard/settings/billing-pin', [BillingPinController::class, 'update'])
    ->middleware('throttle:10,1')
    ->name('dashboard.settings.billing-pin.update');
// END BILLING PIN routes

// user side
Route::get('/dashboard/products/{product}/tracking', [\App\Http\Controllers\Dashboard\TrackingController::class, 'show'])
    ->name('dashboard.products.tracking');

    //user screen routes
    // ═════════════════════════════════════════════════════════════════════════════
// USER DASHBOARD — TAB & SCREEN SWITCHING ROUTES
// ═════════════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:user', 'account.active'])->group(function () {

    // ── Tab Switching ─────────────────────────────────────────────────────────
    // /dashboard/products  →  /user/dashboard?tab=products
    // /dashboard/billing →  /user/dashboard?tab=billing
    // etc.
    Route::get('/dashboard/{tab}', function (string $tab) {
        return redirect()->route('brand.dashboard', ['tab' => $tab]);
    })->where('tab', 'products|billing|sampling|production|chat|settings|dashboard')
      ->name('dashboard.tab');

    // ── New Product Screens ───────────────────────────────────────────────────
    Route::get('/dashboard/products/new', function () {
        return redirect()->route('brand.dashboard', [
            'tab'    => 'products',
            'screen' => 'choice'
        ]);
    })->name('dashboard.products.new');

    Route::get('/dashboard/products/new/upload', function () {
        return redirect()->route('brand.dashboard', [
            'tab'    => 'products',
            'screen' => 'upload'
        ]);
    })->name('dashboard.products.new.upload');

    // NOTE: this URL is only ever put in the address bar by history.pushState()
    // while the Tech Pack Builder is open — nothing links to it and nothing
    // calls route('dashboard.products.new.scratch'). So a real GET here is
    // always a page refresh (or a stale bookmark), where re-opening a BLANK
    // Pre Developed Fits intake form is never what the user wants. Land them
    // on the Products tab instead. The path and the route name are unchanged
    // so every existing pushState / reverse-route lookup still resolves.
    Route::get('/dashboard/products/new/scratch', function () {
        return redirect()->route('brand.dashboard', [
            'tab' => 'products',
        ]);
    })->name('dashboard.products.new.scratch');

    Route::get('/dashboard/tab/{tab}', function (string $tab) {
    return redirect()->route('brand.dashboard', ['tab' => $tab]);
})->where('tab', 'products|billing|sampling|production|chat|settings|dashboard')
  ->name('dashboard.tab.alt');

  Route::get('/dashboard/techpack/fits', [TechPackController::class, 'listFits'])->name('techpack.fits.index');
Route::get('/dashboard/techpack/fits/{fit}', [TechPackController::class, 'showFit'])->name('techpack.fits.show');
Route::get('/dashboard/techpack/products/{product}/progress', [TechPackController::class, 'progress'])->name('techpack.products.progress');
Route::post('/dashboard/techpack/save-step', [TechPackController::class, 'saveStep'])->name('techpack.saveStep');

});

});

// routes/web.php — new faculty tab-shell route (distinct path so it
// doesn't collide with the existing turbo-frame endpoints at the same base URLs)
Route::middleware(['auth', 'role:faculty', 'account.active'])->group(function () {
    Route::get('/faculty/dashboard/tab/{tab}', function (string $tab) {
        return redirect()->route('faculty.dashboard', ['tab' => $tab]);
    })->where('tab', 'products|billing|sampling|production|chat|dashboard')
      ->name('faculty.dashboard.tab');
});


/* ═══════════════════════════════════════════════════════════════
   CUSTOMER CHAT ROUTES  (any authenticated user)
   ═══════════════════════════════════════════════════════════════ */
Route::middleware(['auth', 'account.active'])
    ->prefix('chat')
    ->name('chat.')
    ->group(function () {
        Route::get('/conversations', [ChatController::class, 'index'])->name('index');
        Route::get('/conversations/{conversation}', [ChatController::class, 'show'])->name('show');
        Route::post('/start', [ChatController::class, 'start'])->name('start');
        Route::post('/start/product/{product}', [ChatController::class, 'startForProduct'])->name('start.product');
        Route::post('/conversations/{conversation}/messages', [ChatController::class, 'sendMessage'])->name('messages.store');
        Route::post('/conversations/{conversation}/read', [ChatController::class, 'markRead'])->name('read');
        Route::post('/conversations/{conversation}/reopen', [ChatController::class, 'reopen'])->name('reopen');
        // Customer-side "Mark as closed" / "Delete conversation" (3-dot menu in
        // the dashboard chat tab). Both controller methods already gate access
        // with authorizeParticipant(), so a customer can only touch their own.
        Route::post('/conversations/{conversation}/close', [ChatController::class, 'close'])->name('close');
        Route::delete('/conversations/{conversation}', [ChatController::class, 'destroy'])->name('destroy');

        Route::get('/unread-count', [ChatController::class, 'unreadCount'])->name('unread-count');
        // FIX: removed duplicate /chat prefix
        Route::get('/attachments/{attachment}/stream', [\App\Http\Controllers\ChatController::class, 'streamAttachment'])
            ->name('attachment.stream');
    });
    

/* ═══════════════════════════════════════════════════════════════
   FACULTY-ONLY CHAT ROUTES
   ═══════════════════════════════════════════════════════════════ */
Route::middleware(['auth', 'role:faculty', 'account.active'])
    ->prefix('faculty/chat')
    ->name('faculty.chat.')
    ->group(function () {
        Route::get('/queue', [ChatController::class, 'queue'])->name('queue');
        Route::get('/search', [ChatController::class, 'search'])->name('search');
        Route::post('/conversations/{conversation}/assign', [ChatController::class, 'assign'])->name('assign');
        Route::post('/start/product/{product}', [ChatController::class, 'facultyStartForProduct'])->name('start.product');

        // MOVED HERE — faculty only
        Route::post('/conversations/{conversation}/close', [ChatController::class, 'close'])->name('close');
    });

// FACULTY CHAT PANEL ROUTE (Turbo frame content)
Route::middleware(['auth', 'role:faculty', 'account.active'])
    ->get('/faculty/dashboard/chat', [FacultyChatPanelController::class, 'index'])
    ->name('faculty.dashboard.chat');

    /*
|--------------------------------------------------------------------------
| SUPER ADMIN ROUTES
|--------------------------------------------------------------------------
| Drop this file in routes/admin.php, then in routes/web.php add:
|
|     require __DIR__.'/admin.php';
|
| (anywhere after the auth middleware group is defined — order doesn't
| matter since every route below declares its own middleware).
|
| Everything here is gated by role:admin. The chat sub-group additionally
| runs EnsureChatEnabled so a faculty member who's been locked out by the
| admin can't touch chat through any other surface either — but since these
| routes are admin-only that middleware is actually applied on the FACULTY
| chat routes in web.php, not here. See the note at the bottom of this file.
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'role:admin', 'account.active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
 
        // ── Shell ────────────────────────────────────────────────────
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
 
        Route::get('/dashboard/tab/{tab}', function (string $tab) {
            return redirect()->route('admin.dashboard', ['tab' => $tab]);
        })->where('tab', 'overview|chats|users|billing')->name('dashboard.tab');
 
        // ── Overview ─────────────────────────────────────────────────
        Route::get('/overview', [AdminDashboardController::class, 'overview'])->name('overview');
        Route::get('/overview/chart-data', [AdminDashboardController::class, 'chartData'])->name('overview.chart-data');
        Route::get('/overview/activity', [AdminDashboardController::class, 'recentActivity'])->name('overview.activity');
 
        // ── Chats (full control) ────────────────────────────────────
        Route::get('/chats', [AdminChatController::class, 'index'])->name('chats');
        Route::get('/chats/list', [AdminChatController::class, 'list'])->name('chats.list');
        Route::get('/chats/faculty-list', [AdminChatController::class, 'facultyList'])->name('chats.faculty-list');
        Route::get('/chats/conversations/{conversation}', [AdminChatController::class, 'show'])->name('chats.show');
        Route::post('/chats/conversations/{conversation}/messages', [AdminChatController::class, 'sendMessage'])->name('chats.messages.store');
        Route::post('/chats/conversations/{conversation}/transfer', [AdminChatController::class, 'transfer'])->name('chats.transfer');
        Route::post('/chats/conversations/{conversation}/take-over', [AdminChatController::class, 'takeOver'])->name('chats.take-over');
        Route::post('/chats/conversations/{conversation}/cut', [AdminChatController::class, 'cut'])->name('chats.cut');
        Route::post('/chats/conversations/{conversation}/reopen', [AdminChatController::class, 'reopen']) ->name('chats.reopen');
        Route::post('/chats/conversations/{conversation}/release', [AdminChatController::class, 'release'])->name('chats.release');
        Route::post('/chats/conversations/{conversation}/read', [AdminChatController::class, 'markRead'])->name('chats.read');
        Route::post('/chats/start-with-customer', [AdminChatController::class, 'startWithCustomer'])->name('chats.start-with-customer');
        Route::post('/chats/start-with-faculty', [AdminChatController::class, 'startWithFaculty'])->name('chats.start-with-faculty');
        Route::post('/chats/faculty/{user}/disable', [AdminChatController::class, 'disableFaculty'])->name('chats.faculty.disable');
        Route::post('/chats/faculty/{user}/enable', [AdminChatController::class, 'enableFaculty'])->name('chats.faculty.enable');
 
        // ── Users (faculty + customers) ─────────────────────────────
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
 
        Route::get('/users/faculty', [AdminUserController::class, 'facultyList'])->name('users.faculty.list');
        Route::post('/users/faculty', [AdminUserController::class, 'storeFaculty'])->name('users.faculty.store');
        Route::patch('/users/faculty/{user}', [AdminUserController::class, 'updateFaculty'])->name('users.faculty.update');
        Route::delete('/users/faculty/{user}', [AdminUserController::class, 'destroyFaculty'])->name('users.faculty.destroy');
        Route::post('/users/faculty/{user}/reset-password', [AdminUserController::class, 'resetFacultyPassword'])->name('users.faculty.reset-password');
 
        Route::get('/users/customers', [AdminUserController::class, 'customerList'])->name('users.customers.list');
        Route::get('/users/customers/{user}', [AdminUserController::class, 'showCustomer'])->name('users.customers.show');
        Route::patch('/users/customers/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.customers.toggle-active');
 
        // ── Billing ──────────────────────────────────────────────────
        Route::get('/billing', [AdminBillingController::class, 'index'])->name('billing');
        Route::get('/billing/list', [AdminBillingController::class, 'list'])->name('billing.list');
        Route::get('/billing/invoice/{product}', [AdminBillingController::class, 'show'])->name('billing.invoice');
        Route::get('/billing/card/{product}', [AdminBillingController::class, 'card'])->name('billing.card');
        Route::delete('/chats/conversations/{conversation}', [AdminChatController::class, 'destroy'])->name('chats.destroy');
    });
 
/*
|--------------------------------------------------------------------------
| Add this ONE line to the existing faculty chat route group in web.php
| so a faculty member locked out by the admin is actually blocked:
|
|     Route::middleware(['auth', 'role:faculty', 'account.active', 'chat.enabled'])
|         ->prefix('faculty/chat') ...
|
| And register the alias in bootstrap/app.php (Laravel 11+):
|
|     $middleware->alias(['chat.enabled' => \App\Http\Middleware\EnsureChatEnabled::class]);
|
| ...or in app/Http/Kernel.php $middlewareAliases (Laravel 10 and below):
|
|     'chat.enabled' => \App\Http\Middleware\EnsureChatEnabled::class,
|--------------------------------------------------------------------------
*/
 





/*
|--------------------------------------------------------------------------
| Health check (Fly.io)
|--------------------------------------------------------------------------
| Returns 200 only when Laravel can actually reach its critical dependencies.
| A machine that boots but cannot reach Postgres or Redis must NOT be reported
| healthy, or Fly will route live traffic into a broken instance.
*/
Route::get('/up', function () {
    $checks = [];
    $ok = true;

    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $checks['database'] = 'ok';
    } catch (\Throwable $e) {
        $checks['database'] = 'fail';
        $ok = false;
    }

    try {
        \Illuminate\Support\Facades\Cache::store('redis')->put('health:ping', 1, 10);
        $checks['redis'] = \Illuminate\Support\Facades\Cache::store('redis')->get('health:ping') == 1 ? 'ok' : 'fail';
        $ok = $ok && $checks['redis'] === 'ok';
    } catch (\Throwable $e) {
        $checks['redis'] = 'fail';
        $ok = false;
    }

    // Deliberately does not leak exception messages - this endpoint is public.
    return response()->json([
        'status' => $ok ? 'ok' : 'degraded',
        'checks' => $checks,
    ], $ok ? 200 : 503);
})->name('health');
