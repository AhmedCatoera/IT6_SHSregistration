<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    protected $primaryKey = 'registration_id';

    protected $fillable = [
        'student_id', 'school_year_id', 'grade_level', 'track', 'strand',
        'student_type', 'status', 'is_active', 'carried_from_school_year_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'grade_level' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class, 'school_year_id', 'school_year_id');
    }

    public function carriedFromSchoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class, 'carried_from_school_year_id', 'school_year_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'registration_id', 'registration_id');
    }

    public function getRouteKeyName(): string
    {
        return 'registration_id';
    }
}
