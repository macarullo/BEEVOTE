<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageantCriteria extends Model
{
    use HasFactory;

    protected $table = 'pageant_criteria';

    protected $fillable = [
        'election_id',
        'segment_id',
        'segment',
        'name',
        'weight',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function segment()
    {
        return $this->belongsTo(PageantSegment::class, 'segment_id');
    }

    public function scores()
    {
        return $this->hasMany(PageantScore::class, 'criteria_id');
    }
}
