<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolYear extends Model
{
    protected $primaryKey = 'school_year_id';

    protected $fillable = [
        'year_start', 'year_end', 'registration_start', 'registration_end', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'year_start' => 'integer',
            'year_end' => 'integer',
            'registration_start' => 'datetime',
            'registration_end' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'school_year_id', 'school_year_id');
    }

    public function label(): string
    {
        return $this->year_start.'-'.$this->year_end;
    }

    public function getRouteKeyName(): string
    {
        return 'school_year_id';
    }
}
