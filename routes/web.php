<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MultiStepController;
use Illuminate\Support\Facades\Session;

// 1. Redirect the homepage to the form (Optional)
Route::get('/', function () {
    return redirect()->route('multistep.form');
});

// 2. Display the Form (Controller determines if it's Step 1 or Step 2)
Route::get('/multistep-form', [MultiStepController::class, 'showForm'])
    ->name('multistep.form');

// 3. Handle Step 1 Submission (Validates strings, sends Email 1)
Route::post('/multistep-form/step1', [MultiStepController::class, 'postStep1'])
    ->name('multistep.step1.post');

// 4. Handle Step 2 Submission (Validates integer, sends Email 2)
Route::post('/multistep-form/step2', [MultiStepController::class, 'postStep2'])
    ->name('multistep.step2.post');

// 5. Reset the Form (Clears session data manually)
Route::get('/multistep-form/reset', function() {
    Session::forget('form_data');
    return redirect()->route('multistep.form');
})->name('multistep.reset');

Route::get('/debug-mail', function () {
    try {
        // We use your email from previous context (ksotir98@gmail.com)
        Mail::raw('This is a test email to verify SMTP settings.', function ($message) {
            $message->to('ksotir98@gmail.com')
                    ->subject('SMTP Debug Test');
        });
        return 'Success! Email was sent. Check your inbox (and spam folder).';
    } catch (\Exception $e) {
        // This will display the specific error preventing the email from sending
        return 'Error: ' . $e->getMessage();
    }
});
