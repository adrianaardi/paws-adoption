<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdoptionVote extends Model
{
    protected $fillable = ['adoption_request_id','user_id','decision'];

    public function request()
    {
        return $this->belongsTo(AdoptionRequest::class, 'adoption_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
