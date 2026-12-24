<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionProject extends Model
{
    protected $fillable = [
        'project_code',
        'name',
        'facility_id',
        'product_id',
        'production_line',
        'batch_number',
        'criteria',
        'status',
        'owner_id',
    ];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(InspectionRecord::class, 'project_id');
    }
}
