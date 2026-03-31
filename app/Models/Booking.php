<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Booking extends Model
{
    use HasFactory;
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function tool()
{
    return $this->belongsTo(Tool::class,'tool_id');
}
public function reviews(){
    return $this->hasMany(Review::class);
}
protected $casts = [
    'start_date' => 'date:Y-m-d',
    'end_date'   => 'date:Y-m-d',
    'updated_at' => 'datetime:Y-m-d H:i:s',
    'created_at' => 'datetime:Y-m-d H:i:s',
];
}
