<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'profile_photo_path',
    'role',
    'password',
    'phone',
    'city',
    'education',
    'skills',
    'github_url',
    'linkedin_url',
    'has_onboarded',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public function internships()
    {
        return $this->hasMany(Internship::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Compute profile completion percentage dynamically.
     */
    public function getProfileCompletionPercentageAttribute(): int
    {
        $fields = [
            'phone' => 15,
            'city' => 15,
            'education' => 20,
            'skills' => 20,
            'github_url' => 15,
            'linkedin_url' => 15,
        ];
        
        $score = 0;
        foreach ($fields as $field => $weight) {
            if (!empty($this->{$field})) {
                $score += $weight;
            }
        }
        return min(100, $score);
    }

    /**
     * Retrieve list of missing profile fields.
     */
    public function getMissingProfileFieldsAttribute(): array
    {
        $fields = [
            'phone' => 'Phone Number',
            'city' => 'Current City / Hub',
            'education' => 'Education & Degree',
            'skills' => 'Key Skills & Technologies',
            'github_url' => 'GitHub Link',
            'linkedin_url' => 'LinkedIn Link',
        ];

        $missing = [];
        foreach ($fields as $field => $label) {
            if (empty($this->{$field})) {
                $missing[] = $label;
            }
        }
        return $missing;
    }

    /**
     * Retrieve the user's profile photo URL or automatic theme fallback.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo_path) {
            return \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($this->profile_photo_path);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=DCD1C3&background=4F5743';
    }

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'has_onboarded' => 'boolean',
        ];
    }
    
}
