<?php

use App\Models\User;
use App\Models\Internship;

// --- GUEST ACCESS ---

test('guests cannot view internships list', function () {
    $response = $this->get('/internships');
    $response->assertRedirect('/login');
});

test('guests cannot view internship details', function () {
    $internship = Internship::factory()->create([
        'user_id' => User::factory()->create(['role' => 'company'])->id
    ]);

    $response = $this->get("/internships/{$internship->id}");
    $response->assertRedirect('/login');
});

// --- STUDENT ACCESS ---

test('students can view internships list and details', function () {
    $student = User::factory()->create(['role' => 'student']);
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);

    $response = $this->actingAs($student)->get('/internships');
    $response->assertStatus(200);
    $response->assertSee($internship->title);

    $response = $this->actingAs($student)->get("/internships/{$internship->id}");
    $response->assertStatus(200);
    $response->assertSee($internship->description);
});

test('students cannot access internship creation page or store postings', function () {
    $student = User::factory()->create(['role' => 'student']);

    $response = $this->actingAs($student)->get('/internships/create');
    $response->assertStatus(403);

    $response = $this->actingAs($student)->post('/internships', [
        'title' => 'Student Post Hack',
        'company_name' => 'Hack Corp',
        'location' => 'Casablanca',
        'description' => 'Should fail',
    ]);
    $response->assertStatus(403);
});

// --- COMPANY ACCESS & CRUD ---

test('companies can access creation page and post internships', function () {
    $company = User::factory()->create(['role' => 'company']);

    $response = $this->actingAs($company)->get('/internships/create');
    $response->assertStatus(200);

    $response = $this->actingAs($company)->post('/internships', [
        'title' => 'Software Engineer Intern',
        'company_name' => 'Google Morocco',
        'location' => 'Rabat',
        'description' => 'Exciting full-time internship for ambitious engineers.',
        'salary' => 5000,
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertDatabaseHas('internships', [
        'title' => 'Software Engineer Intern',
        'company_name' => 'Google Morocco',
        'location' => 'Rabat',
        'user_id' => $company->id,
    ]);
});

test('companies can edit and update their own internships', function () {
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create([
        'user_id' => $company->id,
        'title' => 'Original Title',
    ]);

    $response = $this->actingAs($company)->get("/internships/{$internship->id}/edit");
    $response->assertStatus(200);

    $response = $this->actingAs($company)->put("/internships/{$internship->id}", [
        'title' => 'Updated Title',
        'company_name' => $internship->company_name,
        'location' => $internship->location,
        'description' => 'Updated Description',
        'salary' => 6000,
    ]);

    $response->assertRedirect(route('internships.show', $internship));
    $this->assertDatabaseHas('internships', [
        'id' => $internship->id,
        'title' => 'Updated Title',
        'description' => 'Updated Description',
    ]);
});

test('companies cannot edit or update other companies internships', function () {
    $companyA = User::factory()->create(['role' => 'company']);
    $companyB = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $companyA->id]);

    // Try edit page
    $response = $this->actingAs($companyB)->get("/internships/{$internship->id}/edit");
    $response->assertStatus(403);

    // Try update action
    $response = $this->actingAs($companyB)->put("/internships/{$internship->id}", [
        'title' => 'Malicious Update',
        'company_name' => 'Bad Corp',
        'location' => 'Somewhere',
        'description' => 'Hack description',
    ]);
    $response->assertStatus(403);
});

test('companies can delete their own internships', function () {
    $company = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $company->id]);

    $response = $this->actingAs($company)->delete("/internships/{$internship->id}");
    $response->assertRedirect('/dashboard');
    $this->assertModelMissing($internship);
});

test('companies cannot delete other companies internships', function () {
    $companyA = User::factory()->create(['role' => 'company']);
    $companyB = User::factory()->create(['role' => 'company']);
    $internship = Internship::factory()->create(['user_id' => $companyA->id]);

    $response = $this->actingAs($companyB)->delete("/internships/{$internship->id}");
    $response->assertStatus(403);
    $this->assertModelExists($internship);
});
