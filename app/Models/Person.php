<?php

namespace App\Models;

use Database\Factories\PersonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    /** @use HasFactory<PersonFactory> */
    use HasFactory;

    protected $table = 'persons';

    protected $primaryKey = 'person_id';

    protected $fillable = [
        'first_name', 'middle_name', 'last_name', 'suffix', 'birthdate',
        'gender', 'contact_number', 'email', 'address', 'status',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
        ];
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'person_id', 'person_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'person_id', 'person_id');
    }

    public function guardian(): HasOne
    {
        return $this->hasOne(Guardian::class, 'person_id', 'person_id');
    }

    public function account(): HasOne
    {
        return $this->hasOne(Account::class, 'person_id', 'person_id');
    }

    protected static function newFactory(): PersonFactory
    {
        return PersonFactory::new();
    }
}
