<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImageEvidence extends Model
{
    protected $table = 'image_evidences';

    protected $fillable = [
        'inspection_record_id',
        'title',
        'file_path',
        'category',
        'captured_at',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'datetime',
        ];
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(InspectionRecord::class, 'inspection_record_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
