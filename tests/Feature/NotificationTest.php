<?php

use App\Models\User;
use App\Models\Internship;
use App\Models\Application;
use App\Models\Convention;
use App\Notifications\ApplicationStatusUpdated;
use App\Notifications\ConventionDrafted;
use App\Notifications\ConventionSigned;
use Illuminate\Support\Facades\Notification;

test('application status update triggers ApplicationStatusUpdated notification', function () {
    Notification::fake();

    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'pending'
    ]);

    $response = $this->actingAs($company)->patch(route('applications.update', $application), [
        'status' => 'accepted'
    ]);

    $response->assertRedirect();
    
    Notification::assertSentTo(
        $student,
        ApplicationStatusUpdated::class,
        function ($notification, $channels) use ($application) {
            return $channels === ['mail'];
        }
    );
});

test('drafting a convention triggers ConventionDrafted notification to recruiter', function () {
    Notification::fake();

    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'accepted'
    ]);

    $response = $this->actingAs($student)->post(route('conventions.store', $application), [
        'university_name' => '1337 Coding School',
        'university_representative' => 'Director',
        'academic_tutor_name' => 'Prof. Tariq',
        'academic_tutor_email' => 'tariq@1337.ma',
        'start_date' => now()->addDays(5)->format('Y-m-d'),
        'end_date' => now()->addMonths(3)->format('Y-m-d'),
        'stipend_amount' => 5000,
    ]);

    $response->assertRedirect();

    Notification::assertSentTo(
        $company,
        ConventionDrafted::class
    );
});

test('signing a convention triggers ConventionSigned notifications', function () {
    Notification::fake();

    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'accepted'
    ]);
    $convention = Convention::create([
        'application_id' => $application->id,
        'university_name' => 'EHTP Casablanca',
        'university_representative' => 'Director',
        'academic_tutor_name' => 'Dr. Leila',
        'academic_tutor_email' => 'leila@ehtp.ma',
        'start_date' => now()->format('Y-m-d'),
        'end_date' => now()->addMonths(6)->format('Y-m-d'),
        'student_signed_at' => now(),
    ]);

    // 1. Host recruiter signs
    $response = $this->actingAs($company)->post(route('conventions.sign', [$convention, 'company']));
    $response->assertRedirect();

    Notification::assertSentTo(
        $student,
        ConventionSigned::class,
        function ($notification) {
            return true;
        }
    );

    // Reset fake to test the simulated university sign
    Notification::fake();

    // 2. University signs simulation
    $response = $this->actingAs($student)->post(route('conventions.sign', [$convention, 'university']));
    $response->assertRedirect();

    // Notification goes to student
    Notification::assertSentTo($student, ConventionSigned::class);
    // Notification goes to company recruiter
    Notification::assertSentTo($company, ConventionSigned::class);
});
