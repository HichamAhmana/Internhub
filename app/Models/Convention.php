<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convention extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'university_name',
        'university_representative',
        'academic_tutor_name',
        'academic_tutor_email',
        'start_date',
        'end_date',
        'insurance_policy_number',
        'stipend_amount',
        'student_signed_at',
        'company_signed_at',
        'university_signed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'student_signed_at' => 'datetime',
        'company_signed_at' => 'datetime',
        'university_signed_at' => 'datetime',
    ];

    /**
     * Get the application associated with the convention.
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Helper to get the student who belongs to the application.
     */
    public function student()
    {
        return $this->application->belongsTo(User::class, 'user_id');
    }

    /**
     * Determine signing status helper text.
     */
    public function getSigningStatusAttribute()
    {
        if ($this->student_signed_at && $this->company_signed_at && $this->university_signed_at) {
            return 'Fully Signed';
        }
        
        $pending = [];
        if (!$this->student_signed_at) $pending[] = 'Student';
        if (!$this->company_signed_at) $pending[] = 'Company';
        if (!$this->university_signed_at) $pending[] = 'University';
        
        return 'Pending: ' . implode(', ', $pending);
    }
}
