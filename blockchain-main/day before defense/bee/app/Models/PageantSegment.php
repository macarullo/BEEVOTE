<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageantSegment extends Model
{
    protected $table = 'pageant_segments';

    protected $fillable = [
        'election_id',
        'name',
        'weight',
        'sort_order',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function criteria()
    {
        return $this->hasMany(PageantCriteria::class, 'segment_id')->orderBy('id', 'asc');
    }
}
