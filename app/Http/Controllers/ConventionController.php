<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Convention;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ConventionController extends Controller
{
    /**
     * Show form to draft new agreement.
     */
    public function create(Application $application)
    {
        // 1. Authorize: Only the student owner can draft it
        if (auth()->id() !== $application->user_id) {
            abort(403, 'Unauthorized access.');
        }

        // 2. Authorize status: Must be accepted
        if ($application->status !== 'accepted') {
            return redirect()->route('dashboard')->with('error', 'You can only draft an internship agreement after an application has been accepted.');
        }

        // 3. Prevent duplicate drafts
        if ($application->convention) {
            return redirect()->route('conventions.show', $application->convention);
        }

        return view('conventions.create', compact('application'));
    }

    /**
     * Store drafted agreement and auto-sign for candidate.
     */
    public function store(Request $request, Application $application)
    {
        // 1. Authorize
        if (auth()->id() !== $application->user_id) {
            abort(403, 'Unauthorized access.');
        }

        if ($application->status !== 'accepted') {
            abort(400, 'Invalid status.');
        }

        // 2. Validate
        $request->validate([
            'university_name' => 'required|string|max:255',
            'university_representative' => 'required|string|max:255',
            'academic_tutor_name' => 'required|string|max:255',
            'academic_tutor_email' => 'required|email|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'insurance_policy_number' => 'nullable|string|max:255',
            'stipend_amount' => 'nullable|integer|min:0',
        ]);

        // 3. Create convention and auto-sign for the drafting student
        $convention = Convention::create([
            'application_id' => $application->id,
            'university_name' => $request->university_name,
            'university_representative' => $request->university_representative,
            'academic_tutor_name' => $request->academic_tutor_name,
            'academic_tutor_email' => $request->academic_tutor_email,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'insurance_policy_number' => $request->insurance_policy_number,
            'stipend_amount' => $request->stipend_amount ?? $application->internship->salary,
            'student_signed_at' => now(),
        ]);

        // 4. Notify host company recruiter that a convention has been drafted
        $companyUser = $application->internship->user;
        $companyUser->notify(new \App\Notifications\ConventionDrafted($convention));

        return redirect()->route('conventions.show', $convention)->with('success', 'Internship agreement drafted and signed successfully!');
    }

    /**
     * View premium tri-party agreement document details.
     */
    public function show(Convention $convention)
    {
        $application = $convention->application;

        // Authorize: student owner, company recruiter, or university simulation
        $isStudent = auth()->id() === $application->user_id;
        $isCompany = auth()->id() === $application->internship->user_id;

        if (!$isStudent && !$isCompany) {
            abort(403, 'Unauthorized view access.');
        }

        return view('conventions.show', compact('convention', 'application'));
    }

    /**
     * Handle simulated digital signature from company or university.
     */
    public function sign(Request $request, Convention $convention, $party)
    {
        $application = $convention->application;

        if ($party === 'company') {
            // Authorize company recruiter
            if (auth()->id() !== $application->internship->user_id) {
                abort(403, 'Only the host organization can authorize this signature.');
            }
            $convention->update(['company_signed_at' => now()]);

            // Notify student candidate
            $application->user->notify(new \App\Notifications\ConventionSigned($convention, 'company', $application->internship->company_name));

            $msg = 'Company authorized signature and stamped successfully!';
        } elseif ($party === 'university') {
            // Allow mock administrative signature click for user demonstration
            $convention->update(['university_signed_at' => now()]);

            // Notify student candidate
            $application->user->notify(new \App\Notifications\ConventionSigned($convention, 'university', $convention->university_representative));
            // Notify company recruiter
            $application->internship->user->notify(new \App\Notifications\ConventionSigned($convention, 'university', $convention->university_representative));

            $msg = 'University Academic Director approved and sealed the convention successfully!';
        } else {
            abort(400, 'Invalid signing entity.');
        }

        return redirect()->back()->with('success', $msg);
    }
}
