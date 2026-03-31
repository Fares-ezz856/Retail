<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Review extends Model
{
    public function user(){
        return $this->belongsTo(User::class,'reviewee_id');
    }
    public function tool(){
        return $this->belongsTo(Tool::class);
    }
    public function booking(){
        return $this->belongsTo(Booking::class);
    }
}
