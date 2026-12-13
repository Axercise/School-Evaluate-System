<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'prefix',
    'firstname',
    'lastname',
    'class',
    'no',
    'first_pass_id',
    'citizen_id_masked',
    'password',
    'role',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->prefix.$this->firstname.' '.$this->lastname);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'teacher' => 'teacher.dashboard',
            default => 'student.dashboard',
        };
    }

    public static function maskCitizenId(?string $raw): ?string
    {
        if (! $raw) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        if (strlen($digits) === 13) {
            return substr($digits, 0, 1).'-'.substr($digits, 1, 4).'-XXXXX-'.substr($digits, 10, 2).'-'.substr($digits, 12, 1);
        }

        if (strlen($digits) >= 4) {
            return str_repeat('X', max(0, strlen($digits) - 4)).substr($digits, -4);
        }

        return 'XXXX';
    }

    /**
     * @return array<int, string>
     */
    public static function schoolClasses(): array
    {
        return [
            '1/1', '1/2', '1/3', '1/4', '1/5', '1/6', '1/7', '1/8', '1/9', '1/10',
            '2/1', '2/2', '2/3', '2/4', '2/5', '2/6', '2/7', '2/8', '2/9', '2/10',
            '3/1', '3/2', '3/3', '3/4', '3/5', '3/6', '3/7', '3/8', '3/9', '3/10',
            '4/1', '4/2', '4/3', '4/4', '4/5', '4/6', '4/7',
            '5/1', '5/2', '5/3', '5/4', '5/5', '5/6', '5/7',
            '6/1', '6/2', '6/3', '6/4', '6/5', '6/6', '6/7',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function prefixes(): array
    {
        return ['เด็กชาย', 'เด็กหญิง', 'นาย', 'นาง', 'นางสาว'];
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(StudentSubject::class, 'teacher_id');
    }

    public function submittedEvaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'student_id');
    }

    public function receivedEvaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'teacher_id');
    }
}
