<?php

use App\Http\Controllers\EndUserOnboardingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\SetupController;
use App\Http\Controllers\Admin\LegalUsersController;
use App\Http\Controllers\Admin\EndUserEsignController;
use App\Http\Controllers\Admin\LeegalityWebhookController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentTransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EnduserNoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IntentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Admin\SystemActivityController;
use App\Http\Controllers\LiveChatController;



use App\Http\Controllers\Admin\AlertController; // ✅ correct placement

Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile/request-otp', [ProfileController::class, 'requestOtp'])->name('profile.requestOtp');
    Route::post('profile/confirm-otp', [ProfileController::class, 'confirmOtp'])->name('profile.confirmOtp');
     Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/messages/{receiverId}', [ChatController::class, 'fetchMessages']);
    Route::post('/chat/send', [ChatController::class, 'sendMessage']);
    Route::get('/live-chat', [LiveChatController::class, 'index'])->name('live.chat');


});


Route::get('/test-intent', [IntentController::class, 'testIntent']);




// Redirect root to login

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        switch ($user->role) {
            case 'superadmin':
            case 'reseller':
            case 'staff':
            case 'legal':
            case 'account':
            case 'support':
                return redirect()->route('admin.dashboard.stats');
            case 'enduser':
                return redirect()->route('enduser.dashboard');
            default:
                Auth::logout();
                abort(403, 'Unauthorized');
        }
    }

    return redirect()->route('login');
});



Route::get('/admin/export/endusers', [AdminController::class, 'export'])
     ->name('admin.export.endusers')
     ->middleware(['auth', 'role:superadmin']);


// Auth routes from Breeze
require __DIR__ . '/auth.php';


    
    Route::prefix('admin/enduser')->middleware(['auth'])->group(function () {
    Route::get('/mynotes', [EnduserNoteController::class, 'index'])->name('admin.enduser.mynotes');
    Route::get('/mynotes/create', [EnduserNoteController::class, 'create'])->name('admin.enduser.notes.create');
    Route::post('/mynotes', [EnduserNoteController::class, 'store'])->name('admin.enduser.notes.store');
});



Route::middleware('auth')->group(function () {
    Route::get('/payment', [PaymentController::class, 'show'])->name('payment.page');
    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.createOrder');
    Route::post('/payment/verify', [PaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/razorpay/checkout', [PaymentController::class, 'checkout'])->name('razorpay.checkout');
    Route::post('/razorpay/verify', [PaymentController::class, 'verify'])->name('razorpay.verify');

      Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets/store', [TicketController::class, 'store'])->name('tickets.store');
    // routes/web.php
Route::resource('tickets', App\Http\Controllers\TicketController::class);




});

Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->group(function () {
    Route::get('endusers/{id}/login-as', [App\Http\Controllers\AdminController::class, 'loginAsUser'])
        ->name('admin.endusers.loginAs');
        
    Route::post('endusers/{id}/shift-user', [AdminController::class, 'shiftUser'])
    ->name('admin.shiftUser');
    
     Route::get('system-activity', [App\Http\Controllers\AdminController::class, 'systemActivity'])
        ->name('admin.system.activity');
        Route::get('login-activity', [SystemActivityController::class, 'index'])->name('system.activity');


});

Route::get('admin/return', function () {
    $impersonatorId = session('impersonator_id');
    
    if (!$impersonatorId) {
        abort(403, 'Unauthorized access.');
    }

    $admin = \App\Models\User::findOrFail($impersonatorId);

    // Log back in as superadmin
    auth()->login($admin);

    // Remove session key
    session()->forget('impersonator_id');

    return redirect()->route('admin.dashboard')
        ->with('success', 'Returned to Superadmin account.');
})->name('admin.return');




// ----------------------
// Payment Routes
// ----------------------
Route::get('/payment', [PaymentController::class, 'show'])->name('payment.page');
Route::post('/payment/success', [PaymentController::class, 'success'])->name('payment.success');


// ----------------------
// Enduser Onboarding
// ----------------------
Route::prefix('onboarding')
    ->middleware(['auth', 'role:enduser'])
    ->group(function () {
        Route::get('step/{step}', [EndUserOnboardingController::class, 'step'])
            ->name('onboarding.step');

        Route::post('step/{step}', [EndUserOnboardingController::class, 'saveStep'])
            ->name('onboarding.saveStep');
    });

// Reupload documents
Route::post('/enduser/reupload/{id}', [EndUserOnboardingController::class, 'reupload'])
    ->name('enduser.reupload');
    

    Route::get('/services', [EndUserOnboardingController::class, 'services'])->name('enduser.services');
Route::get('/user/accept/{user}', [EndUserOnboardingController::class,'accept'])
     ->name('user.accept');




   Route::prefix('setup')
    ->middleware(['auth', 'role:superadmin'])
    ->name('admin.setup.')
    ->group(function () {
        Route::get('api-manager', [SetupController::class, 'apiManager'])
            ->name('api-manager');
        Route::post('api-manager', [SetupController::class, 'storeApi'])
            ->name('api-manager.store');
        Route::get('api-manager/{id}/edit', [SetupController::class, 'editApi'])
            ->name('api-manager.edit');
        Route::put('api-manager/{id}', [SetupController::class, 'updateApi'])
            ->name('api-manager.update');

        Route::delete('api-manager/{id}', [SetupController::class, 'destroyApi'])
            ->name('api-manager.destroy');



        Route::get('scheme-manager', [SetupController::class, 'schemeManager'])
            ->name('scheme-manager');
        Route::post('scheme-manager', [SetupController::class, 'storeScheme'])
            ->name('scheme-manager.store');
        Route::get('scheme-manager/{id}/edit', [SetupController::class, 'editScheme'])
            ->name('scheme-manager.edit');
        Route::put('scheme-manager/{id}', [SetupController::class, 'updateScheme'])
            ->name('scheme-manager.update');
        Route::delete('scheme-manager/{id}', [SetupController::class, 'destroyScheme'])
            ->name('scheme-manager.destroy');


        Route::get('setup/scheme-manager/{scheme}/commissions', [SetupController::class,'viewSchemeCommissions'])->name('scheme.commissions');
        Route::post('setup/scheme-manager/{scheme}/commissions', [SetupController::class,'storeSchemeCommission'])->name('scheme.commissions.store');


    });
    

// ----------------------
// Enduser Dashboard
// ----------------------
Route::get('/enduser/dashboard', [EndUserOnboardingController::class, 'index'])
    ->middleware(['auth', 'role:enduser'])
    ->name('enduser.dashboard');

// Admin triggers sign request for a specific user
Route::post('admin/esign/start/{user}', [EndUserEsignController::class, 'startForUser'])
    ->name('admin.esign.start')
    ->middleware(['auth','role:superadmin,legal']);

// Enduser triggers their own signing
Route::post('enduser/esign/start', [EndUserEsignController::class, 'start'])
    ->name('enduser.esign.start')
    ->middleware(['auth','role:enduser']);

// Redirect landing (after signing UX)
Route::get('leegality/redirect', [EndUserEsignController::class, 'redirect'])
    ->name('leegality.redirect');

// Webhook (server-to-server)
Route::post('/leegality/webhook', [App\Http\Controllers\Admin\LeegalityWebhookController::class, 'handle'])->name('leegality.webhook');


// ----------------------
// Admin / Superadmin / Reseller Routes
// ----------------------
Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {




        // ----------------------
        // Routes for Superadmin ONLY
        // ----------------------
        Route::middleware('role:superadmin')->group(function () {
            Route::post('endusers/{id}/assign-kyc', [AdminController::class, 'assignKycExec'])
     ->name('assignKycExec');
            
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');

    Route::get('user/{id}/permissions', [PermissionController::class, 'getUserPermissions']);
    Route::post('assign-permissions', [PermissionController::class, 'assignPermissions'])->name('assignpermissions');

    Route::get('login/activity', [SystemActivityController::class, 'index'])->name('login.activity');

    Route::resource('alerts', AlertController::class);
    Route::post('alerts/{alert}/toggle-status', [AlertController::class, 'toggleStatus'])->name('alerts.toggleStatus');


        // routes/web.php
Route::patch('endusers/{user}/kyc-status', [AdminController::class, 'updateKycStatus'])
     ->name('endusers.updateKycStatus');

            

              // Onboarding actions
           Route::post('endusers/{id}/send-payment-otp', [AdminController::class, 'sendPaymentOtp'])->name('sendPaymentOtp');
Route::post('endusers/{id}/confirm-payment', [AdminController::class, 'confirmPayment'])->name('confirmPayment');

              
              Route::post('endusers/{id}/assign-rm', [AdminController::class, 'assignRm']) ->name('assignRm');

           Route::patch('staff/{id}', [AdminController::class, 'updateStaff'])->name('staff.update');


                 Route::patch('/staff/{id}/designation', [StaffController::class, 'updateDesignation'])->name('staff.designation.update');


            Route::post('approve-with-services', [AdminController::class, 'approveWithServices'])
                ->name('approve.with.services');

            Route::get('user-services/{user}', [AdminController::class, 'userServices'])
                ->name('user.services');

            Route::resource('services', \App\Http\Controllers\Admin\ServicesController::class);

            Route::get('approve/{id}', [AdminController::class, 'approve'])
                ->name('approve');
            Route::get('reject/{id}', [AdminController::class, 'reject'])
                ->name('reject');
            Route::get('request-docs/{id}', [AdminController::class, 'requestMoreDocs'])
                ->name('request-docs');

            // Resellers
            Route::get('resellers', [AdminController::class, 'resellers'])
                ->name('resellers.index');
            Route::delete('resellers/{id}', [AdminController::class, 'deleteReseller'])
                ->name('resellers.delete');

            // Staff
            Route::get('staff', [AdminController::class, 'staff'])
                ->name('staff.index');
            Route::delete('staff/{id}', [AdminController::class, 'deleteStaff'])
                ->name('staff.delete');

                // permissions 
            Route::get('staff/{id}/permissions', [AdminController::class, 'editStaffPermissions'])
    ->name('staff.permissions');
Route::post('staff/{id}/permissions', [AdminController::class, 'updateStaffPermissions'])
    ->name('staff.permissions.update');


// Delete user with OTP
Route::post('/user/{id}/send-delete-otp', [AdminController::class, 'sendDeleteOtp'])
    ->name('sendDeleteOtp');
Route::post('/user/{id}/delete-confirm', [AdminController::class, 'confirmDeleteUser'])
    ->name('confirmDeleteUser');
        });




        Route::middleware('role:superadmin,account')->group(function () {


Route::patch('/transactions/{transaction}/approve', [PaymentTransactionController::class, 'approve'])->name('transactions.approve');
Route::patch('/transactions/{transaction}/reject', [PaymentTransactionController::class, 'reject'])->name('transactions.reject');

        Route::get('/admin/service-payment', [PaymentTransactionController::class, 'index'])->name('service.payment');

});
        Route::middleware('role:superadmin,support')->group(function () {

  Route::get('/support/tickets', [AdminController::class, 'supportTickets'])->name('support.tickets');
    Route::post('/support/tickets/{id}/reply', [AdminController::class, 'replyTicket'])->name('support.reply');
    Route::get('/support/tickets/{id}', [AdminController::class, 'viewTicket'])
    ->name('support.view');

});

        // ----------------------
        // Routes for Superadmin + Reseller
        // ----------------------
Route::middleware('superResellerOrStaff85')->group(function () {
    
    
    
    Route::get('providers/{id}/circles', [\App\Http\Controllers\Admin\ServicesController::class, 'getCircles']);
    
                Route::get('services/{id}/subservices', [\App\Http\Controllers\Admin\ServicesController::class, 'getSubservices']);
                 Route::get('subservices/{id}/providers', [\App\Http\Controllers\Admin\ServicesController::class, 'getProviders']);
    Route::get('resellers/{id}/edit', [AdminController::class, 'editReseller'])
        ->name('resellers.edit');
     Route::get('endusers/{id}/edit', [AdminController::class, 'edit'])->name('endusers.edit');
     Route::put('endusers/{id}', [AdminController::class, 'updateenduser'])->name('endusers.update');



    Route::put('resellers/{id}', [AdminController::class, 'updateReseller'])
        ->name('resellers.update');

    // User Registration
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->name('register.store');
});

        // ----------------------
        // Routes for Reseller ONLY
        // ----------------------

        // ----------------------
        // Routes for Superadmin, Reseller, Staff
        // ----------------------
        Route::middleware('role:superadmin,reseller,staff,legal,account,support')->group(function () {
            // Dashboard & Stats
             Route::get('enduser/notes', [AdminController::class, 'endusernotes'])
        ->name('enduser.notes');
        
             Route::post('endusers/{id}/add-note', [AdminController::class, 'storeNote'])->name('addNote');
    Route::get('endusers/{id}/notes', [AdminController::class, 'getNotes'])->name('getNotes');
            Route::get('stats', [AdminController::class, 'stats'])
                ->name('dashboard.stats');
            Route::get('dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');
            Route::get('endusers/{id}', [AdminController::class, 'show'])
        ->name('endusers.show');


            // Enduser responses
            Route::get('enduser/{id}/responses', [AdminController::class, 'viewEnduserResponses'])
                ->name('enduser.responses');

            // Document verification
            Route::post('endusers/{enduser}/documents/{doc}/verify', [AdminController::class, 'verifyDocument'])
                ->name('documents.verify');

            // AJAX Suggestions
            Route::get('suggest', [AdminController::class, 'suggest'])
                ->name('suggest');
        
            Route::post('endusers/{id}/forward-legal', [AdminController::class, 'forwardToLegal'])
    ->name('forwardToLegal');


            // AJAX Table update
            Route::get('table', [AdminController::class, 'table'])
                ->name('table');

            // Download verified documents
            Route::get('enduser/{id}/download-docs', [AdminController::class, 'downloadVerifiedDocuments'])
                ->name('enduser.downloadDocs');

             Route::get('legal/users', [\App\Http\Controllers\Admin\LegalUsersController::class, 'index'])
        ->name('legal.endusers');

        Route::get('legal/users/{id}', [\App\Http\Controllers\Admin\LegalUsersController::class, 'show'])
    ->name('legal.users.show');

    Route::post('legal/users/{id}/decision', [\App\Http\Controllers\Admin\LegalUsersController::class, 'decision'])
    ->name('legal.users.decision');


        });
    });

// ----------------------
// Optional: catch-all for unauthorized access
// ----------------------
Route::fallback(function () {
    abort(403, 'Unauthorized access.');
});
