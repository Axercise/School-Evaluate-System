<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject_code', 'subject_name'])]
class Subject extends Model
{
    public function studentSubjects(): HasMany
    {
        return $this->hasMany(StudentSubject::class, 'subject_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'subject_id');
    }
}
