<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentValidation extends Model
{
    protected $primaryKey = 'validation_id';

    protected $fillable = [
        'document_id', 'validated_by', 'status', 'remarks',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'document_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'validated_by', 'employee_id');
    }
}
