<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageantScore extends Model
{
    use HasFactory;

    protected $table = 'pageant_scores';

    protected $fillable = [
        'election_id',
        'candidate_id',
        'judge_id',
        'criteria_id',
        'score',
        'is_locked',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function judge()
    {
        return $this->belongsTo(User::class, 'judge_id');
    }

    public function criteria()
    {
        return $this->belongsTo(PageantCriteria::class, 'criteria_id');
    }
}
