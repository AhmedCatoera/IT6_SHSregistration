<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $primaryKey = 'document_id';

    protected $fillable = [
        'registration_id', 'document_type_id', 'file_path', 'version_no',
    ];

    protected function casts(): array
    {
        return [
            'version_no' => 'integer',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_id', 'registration_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id', 'document_type_id');
    }

    public function validations(): HasMany
    {
        return $this->hasMany(DocumentValidation::class, 'document_id', 'document_id');
    }

    public function latestValidation(): ?DocumentValidation
    {
        return $this->validations()->orderByDesc('validation_id')->first();
    }

    public function getRouteKeyName(): string
    {
        return 'document_id';
    }
}
