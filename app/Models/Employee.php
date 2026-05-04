<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    protected $fillable = ['person_id', 'position', 'date_hired'];

    protected function casts(): array
    {
        return [
            'date_hired' => 'date',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id', 'person_id');
    }

    public function documentValidations(): HasMany
    {
        return $this->hasMany(DocumentValidation::class, 'validated_by', 'employee_id');
    }
}
