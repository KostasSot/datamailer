<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Mail\Step1DataMail;
use App\Mail\Step2DataMail;

class MultiStepController extends Controller
{
    // ----------------------------------------------------------------
    // TODO: Update this to your actual email address
    // ----------------------------------------------------------------
    private $recipientEmail = 'ksotir98@gmail.com';

    /**
     * Display the form.
     * It checks the session to decide if we should show Step 1 or Step 2.
     */
    public function showForm()
    {
        // If we have 'string1' in the session, we assume Step 1 is done -> Show Step 2.
        // Otherwise -> Show Step 1.
        $currentStep = Session::has('form_data.string1') ? 2 : 1;

        return view('multistep-form', ['currentStep' => $currentStep]);
    }

    /**
     * Handle Step 1 Submission:
     * 1. Validate the two strings.
     * 2. Store them in the Session.
     * 3. Send the FIRST email.
     * 4. Redirect to show Step 2.
     */
    public function postStep1(Request $request)
    {
        $validatedData = $request->validate([
            'string1' => 'required|string|max:255',
            'string2' => 'required|string|max:255',
        ]);

        // Save to session so we can access it in Step 2
        Session::put('form_data', $validatedData);

        // Send Email 1 (Strings)
        // REMOVED TRY-CATCH: If this fails, we want to see the error on screen!
        Mail::to($this->recipientEmail)->send(new Step1DataMail($validatedData));

        return redirect()->route('multistep.form')
            ->with('success', 'Step 1 saved and Email 1 sent! Please proceed to Step 2.');
    }

    /**
     * Handle Step 2 Submission:
     * 1. Check if Step 1 data exists.
     * 2. Validate the integer.
     * 3. Send the SECOND email (including data from Step 1).
     * 4. Clear the session (reset).
     */
    public function postStep2(Request $request)
    {
        $sessionData = Session::get('form_data');

        // Security check: ensure they didn't skip Step 1
        if (!$sessionData) {
            return redirect()->route('multistep.form')->withErrors('Session expired or Step 1 missing.');
        }

        $validatedData = $request->validate([
            'integerValue' => 'required|integer',
        ]);

        // Combine Step 1 data with Step 2 data for the final email context
        $finalData = array_merge($sessionData, $validatedData);

        // Send Email 2 (Integer + Strings)
        // REMOVED TRY-CATCH: If this fails, we want to see the error on screen!
        Mail::to($this->recipientEmail)->send(new Step2DataMail($finalData));

        // Clear session to restart the process for the next user
        Session::forget('form_data');

        return redirect()->route('multistep.form')
            ->with('status', 'Process Complete! Email 2 has been sent.');
    }
}
