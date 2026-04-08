<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id','applicant_name','email','phone','reason','status'
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function votes()
    {
        return $this->hasMany(AdoptionVote::class, 'adoption_request_id');
    }

    public function approvedVotesCount(): int
    {
        return $this->votes()->where('decision','approve')->count();
    }

    public function deniedVotesCount(): int
    {
        return $this->votes()->where('decision','deny')->count();
    }
}
