<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    protected $primaryKey = 'document_type_id';

    protected $fillable = [
        'name', 'description', 'allowed_format', 'max_file_size', 'is_required', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'max_file_size' => 'integer',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'document_type_id', 'document_type_id');
    }

    public function getRouteKeyName(): string
    {
        return 'document_type_id';
    }
}
