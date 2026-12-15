<?php

namespace App\Models;

use App\Enums\CourseCode;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const PROGRAMS = [
        'CS230 - Bachelor of Computer Science (Hons.)',
        'CS266 - Bachelor of Information Technology (Hons.) Information Systems Engineering',
        'CS251 - Bachelor of Computer Science (Hons.) Netcentric Computing',
        'CS253 - Bachelor of Computer Science (Hons.) Multimedia Computing',
        'CS255 - Bachelor of Computer Science (Hons.) Data Communication and Networking',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'staff_or_student_id',
        'program',
        'course_stage',
        'email_notifications_enabled',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'course_stage' => CourseCode::class,
            'email_notifications_enabled' => 'boolean',
        ];
    }

    public function isStudent(): bool
    {
        return $this->role === Role::Student;
    }

    public function isSupervisor(): bool
    {
        return $this->role === Role::Supervisor;
    }

    public function isCoordinator(): bool
    {
        return $this->role === Role::Coordinator;
    }

    public function supervisorProfile()
    {
        return $this->hasOne(SupervisorProfile::class);
    }

    public function studentProject()
    {
        return $this->hasOne(Project::class, 'student_id');
    }

    public function supervisedProjects()
    {
        return $this->hasMany(Project::class, 'supervisor_id');
    }

    public function supervisorRequestsReceived()
    {
        return $this->hasMany(SupervisorRequest::class, 'supervisor_id');
    }

    public function supervisorRequestsSent()
    {
        return $this->hasMany(SupervisorRequest::class, 'student_id');
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->appNotifications()->where('is_read', false)->count();
    }

    /**
     * URL of the user's uploaded profile photo, or null when they still use
     * the initial-letter fallback avatar.
     */
    public function profilePhotoUrl(): ?string
    {
        return $this->profile_photo_path
            ? asset('storage/' . $this->profile_photo_path)
            : null;
    }

    /**
     * Deterministic pastel colour for the initial-letter fallback avatar.
     */
    public function avatarHue(): int
    {
        return (int) (fmod(abs(crc32($this->name)) / 100000, 360));
    }

    public function consultationSlots()
    {
        return $this->hasMany(ConsultationSlot::class, 'supervisor_id');
    }
}
