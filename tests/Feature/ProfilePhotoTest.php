<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('profile photo url falls back to initials when no photo is set', function () {
    $user = User::factory()->create([
        'name' => 'John Doe',
        'profile_photo_path' => null,
    ]);

    expect($user->profile_photo_url)->toContain('ui-avatars.com');
    expect($user->profile_photo_url)->toContain('John+Doe');
    expect($user->profile_photo_url)->toContain('DCD1C3');
});

test('profile photo can be uploaded and path is saved', function () {
    $disk = config('filesystems.default');
    Storage::fake($disk);

    $user = User::factory()->create();

    $file = UploadedFile::fake()->image('avatar.jpg');

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Updated Name',
        'email' => $user->email,
        'profile_photo' => $file,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->profile_photo_path)->not->toBeNull();
    Storage::disk($disk)->assertExists($user->profile_photo_path);
    
    // Check custom URL resolution
    expect($user->profile_photo_url)->toContain(Storage::disk($disk)->url($user->profile_photo_path));
});

test('invalid file types are rejected for profile photo', function () {
    $user = User::factory()->create();

    $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'profile_photo' => $file,
    ]);

    $response->assertSessionHasErrors('profile_photo');
    $user->refresh();
    expect($user->profile_photo_path)->toBeNull();
});

test('old profile photo is deleted when a new one is uploaded', function () {
    $disk = config('filesystems.default');
    Storage::fake($disk);

    $user = User::factory()->create();

    $oldFile = UploadedFile::fake()->image('old_avatar.jpg');
    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Name',
        'email' => $user->email,
        'profile_photo' => $oldFile,
    ]);

    $user->refresh();
    $oldPath = $user->profile_photo_path;
    Storage::disk($disk)->assertExists($oldPath);

    $newFile = UploadedFile::fake()->image('new_avatar.png');
    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Name',
        'email' => $user->email,
        'profile_photo' => $newFile,
    ]);

    $user->refresh();
    $newPath = $user->profile_photo_path;

    expect($oldPath)->not->toBe($newPath);
    Storage::disk($disk)->assertMissing($oldPath);
    Storage::disk($disk)->assertExists($newPath);
});
