<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['academic_year', 'semester', 'name', 'is_active', 'evaluation_open'])]
class AcademicTerm extends Model
{
    protected function casts(): array
    {
        return [
            'academic_year' => 'integer',
            'semester' => 'integer',
            'is_active' => 'boolean',
            'evaluation_open' => 'boolean',
        ];
    }

    public static function active(): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->first()
            ?? static::query()->orderByDesc('academic_year')->orderByDesc('semester')->first();
    }

    public function studentSubjects(): HasMany
    {
        return $this->hasMany(StudentSubject::class, 'academic_term_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'academic_term_id');
    }
}
