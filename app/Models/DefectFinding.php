<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DefectFinding extends Model
{
    protected $fillable = [
        'inspection_record_id',
        'category',
        'severity',
        'description',
        'review_decision',
        'reviewer_comment',
        'reviewed_by',
    ];

    public function record(): BelongsTo
    {
        return $this->belongsTo(InspectionRecord::class, 'inspection_record_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function correctiveActions(): HasMany
    {
        return $this->hasMany(CorrectiveAction::class, 'defect_finding_id');
    }
}
