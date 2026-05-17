<?php

use App\Models\User;
use App\Models\Internship;
use App\Models\Application;
use App\Models\Convention;

// --- GUEST ACCESS ---

test('guests cannot view or draft conventions', function () {
    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'accepted'
    ]);

    $response = $this->get(route('conventions.create', $application));
    $response->assertRedirect('/login');
});

// --- STUDENT DRAFTING & ACCESS ---

test('students can draft a convention if their application is accepted', function () {
    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'accepted'
    ]);

    $response = $this->actingAs($student)->get(route('conventions.create', $application));
    $response->assertStatus(200);
    $response->assertSee('ENCG Casablanca');
});

test('students cannot draft a convention if application is not accepted', function () {
    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'pending'
    ]);

    $response = $this->actingAs($student)->get(route('conventions.create', $application));
    $response->assertRedirect(route('dashboard'));
});

test('students can successfully save and sign a convention draft', function () {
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
        'university_representative' => 'Dean of Studies',
        'academic_tutor_name' => 'Prof. Tariq',
        'academic_tutor_email' => 'tariq@1337.ma',
        'start_date' => now()->addDays(5)->format('Y-m-d'),
        'end_date' => now()->addMonths(3)->format('Y-m-d'),
        'stipend_amount' => 5000,
    ]);

    $this->assertDatabaseHas('conventions', [
        'application_id' => $application->id,
        'university_name' => '1337 Coding School',
        'stipend_amount' => 5000,
    ]);

    $convention = Convention::where('application_id', $application->id)->first();
    $response->assertRedirect(route('conventions.show', $convention));
    expect($convention->student_signed_at)->not->toBeNull();
});

// --- COMPANY SIGNATURE & MULTI-PARTY CONTROL ---

test('companies can view and sign agreements for their applications', function () {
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

    // Host company recruiter signs
    $response = $this->actingAs($company)->post(route('conventions.sign', [$convention, 'company']));
    $response->assertRedirect();
    
    $convention->refresh();
    expect($convention->company_signed_at)->not->toBeNull();
});

test('unauthorized users cannot view or sign other agreements', function () {
    $student = User::factory()->create(['role' => 'student']);
    $companyA = User::factory()->create(['role' => 'company']);
    $companyB = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $companyA->id]);
    $application = Application::create([
        'user_id' => $student->id,
        'internship_id' => $internship->id,
        'resume_path' => 'resumes/dummy.pdf',
        'status' => 'accepted'
    ]);
    $convention = Convention::create([
        'application_id' => $application->id,
        'university_name' => 'UM6P',
        'university_representative' => 'Dean',
        'academic_tutor_name' => 'Prof. Omar',
        'academic_tutor_email' => 'omar@um6p.ma',
        'start_date' => now()->format('Y-m-d'),
        'end_date' => now()->addMonths(4)->format('Y-m-d'),
        'student_signed_at' => now(),
    ]);

    // Unauthorized company B tries to sign
    $response = $this->actingAs($companyB)->post(route('conventions.sign', [$convention, 'company']));
    $response->assertStatus(403);

    // Unauthorized company B tries to view
    $response = $this->actingAs($companyB)->get(route('conventions.show', $convention));
    $response->assertStatus(403);
});
