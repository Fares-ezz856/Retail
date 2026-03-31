<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


#[Guarded([])]
class Tool extends Model
{
    use HasFactory;
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function bookings()
{
    return $this->hasMany(Booking::class,'tool_id');
}

public function reviews(){
    return $this->hasMany(Review::class);
}
public function images(){
    return $this->hasMany(ToolImage::class);
}
public function scopeNearby($query, $lat, $lng, $distance = 10)
{

    return $query->select('*')
        ->selectRaw(
            "(6371 * acos(cos(radians(?)) * cos(radians(location_lat))
            * cos(radians(location_lng) - radians(?))
            + sin(radians(?)) * sin(radians(location_lat)))) AS distance",
            [$lat, $lng, $lat]
        )
        ->having('distance', '<=', $distance)
        ->orderBy('distance');
}
protected $casts = [
    'title' => 'array',
];
}
