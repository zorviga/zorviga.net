<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionRecord extends Model
{
    protected $fillable = [
        'record_code',
        'project_id',
        'inspector_id',
        'reviewer_id',
        'inspected_at',
        'outcome',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(InspectionProject::class, 'project_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(ImageEvidence::class, 'inspection_record_id');
    }

    public function defects(): HasMany
    {
        return $this->hasMany(DefectFinding::class, 'inspection_record_id');
    }
}
