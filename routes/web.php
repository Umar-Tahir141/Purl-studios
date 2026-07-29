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
use App\Http\Controllers\Dashboard\BillingController;
use App\Http\Controllers\Dashboard\SamplingController;
use App\Http\Controllers\Dashboard\ProductionQuoteController;
use App\Http\Controllers\Dashboard\ProductionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Dashboard\ChatPanelController;
use App\Http\Controllers\Faculty\ChatPanelController as FacultyChatPanelController;
use App\Http\Controllers\Auth\ForgotPasswordController;


/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/



Route::get('/', function () {
    return view('purlstudios');
})->name('home');
Route::get('/how-works', function () {
    return view('how-works');
})->name('how-works');
Route::get('/capabilities', function () {
    return view('capabilities');
})->name('capabilities');
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');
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
    })->middleware('throttle:6,1')->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Password reset
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('password.send-otp');
    Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('password.verify-otp');
    Route::post('/forgot-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->name('password.resend-otp');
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
    Route::get('/dashboard/billing', [BillingController::class, 'index'])->name('dashboard.billing');
Route::get('/dashboard/sampling', [SamplingController::class, 'index'])->name('dashboard.sampling');
Route::get('/dashboard/production', [ProductionController::class, 'index'])->name('dashboard.production');
Route::get('/dashboard/chat', [ChatPanelController::class, 'index'])->name('dashboard.chat');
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
    })->where('tab', 'products|billing|sampling|production|chat|dashboard')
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

    Route::get('/dashboard/products/new/scratch', function () {
        return redirect()->route('brand.dashboard', [
            'tab'    => 'products',
            'screen' => 'scratch'
        ]);
    })->name('dashboard.products.new.scratch');

    Route::get('/dashboard/tab/{tab}', function (string $tab) {
    return redirect()->route('brand.dashboard', ['tab' => $tab]);
})->where('tab', 'products|billing|sampling|production|chat|dashboard')
  ->name('dashboard.tab.alt');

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
        Route::delete('/conversations/{conversation}', [ChatController::class, 'destroy'])->name('destroy');
        Route::post('/conversations/{conversation}/close', [ChatController::class, 'close'])->name('close');
    });

// FACULTY CHAT PANEL ROUTE (Turbo frame content)
Route::middleware(['auth', 'role:faculty', 'account.active'])
    ->get('/faculty/dashboard/chat', [FacultyChatPanelController::class, 'index'])
    ->name('faculty.dashboard.chat');




