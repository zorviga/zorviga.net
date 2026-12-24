<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorrectiveAction extends Model
{
    protected $fillable = [
        'defect_finding_id',
        'title',
        'responsible_team',
        'due_date',
        'status',
        'resolution_notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function defect(): BelongsTo
    {
        return $this->belongsTo(DefectFinding::class, 'defect_finding_id');
    }
}
