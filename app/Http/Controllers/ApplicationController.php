<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    /**
     * Store a newly created application in storage.
     */
    public function store(Request $request, $internshipId)
    {
        // 1. Authorize role: Only students can apply
        if (auth()->user()->role !== 'student') {
            return redirect()->back()->with('error', 'Only student candidates can submit applications.');
        }

        $internship = Internship::findOrFail($internshipId);

        // 2. Prevent duplicate applications
        $existing = Application::where('user_id', auth()->id())
            ->where('internship_id', $internship->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already submitted an application for this opportunity.');
        }

        // 3. Validate request
        $request->validate([
            'cover_letter' => 'nullable|string|max:5000',
            'resume' => 'required|file|mimes:pdf|max:10240', // PDF up to 10MB
        ]);

        // 4. Store the CV securely
        $disk = config('filesystems.default');
        $path = $request->file('resume')->store('resumes', $disk);

        // 5. Create application
        Application::create([
            'user_id' => auth()->id(),
            'internship_id' => $internship->id,
            'cover_letter' => $request->cover_letter,
            'resume_path' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Your application has been successfully submitted to ' . $internship->company_name . '!');
    }

    /**
     * Update the status of an application (Company only).
     */
    public function update(Request $request, Application $application)
    {
        // 1. Authorize: Only the owner company can modify status
        if (auth()->user()->role !== 'company' || $application->internship->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Validate status
        $request->validate([
            'status' => 'required|string|in:pending,reviewing,accepted,rejected',
        ]);

        // 3. Update status
        $application->update([
            'status' => $request->status,
        ]);

        // 4. Notify student candidate
        $application->user->notify(new \App\Notifications\ApplicationStatusUpdated($application));

        return redirect()->back()->with('success', 'Application status updated successfully and candidate has been notified via email.');
    }

    /**
     * Securely download or view candidate resume.
     */
    public function downloadResume(Application $application)
    {
        // 1. Authorize: Either the student owner or the company recipient can access
        $isStudentOwner = auth()->id() === $application->user_id;
        $isCompanyRecipient = auth()->id() === $application->internship->user_id;

        if (!$isStudentOwner && !$isCompanyRecipient) {
            abort(403, 'Unauthorized access to this document.');
        }

        // 2. Verify file exists
        $disk = config('filesystems.default');
        if (!Storage::disk($disk)->exists($application->resume_path)) {
            abort(404, 'The requested document does not exist.');
        }

        // 3. Return secure file response
        return Storage::disk($disk)->download($application->resume_path);
    }
}
