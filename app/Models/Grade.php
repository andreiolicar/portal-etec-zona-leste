<?php

namespace App\Models;

use App\Enums\GradeConcept;
use Database\Factories\GradeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    /** @use HasFactory<GradeFactory> */
    use HasFactory;

    protected $fillable = [
        'student_profile_id',
        'professor_id',
        'bimester',
        'concept',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'bimester' => 'integer',
            'concept' => GradeConcept::class,
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }
}
