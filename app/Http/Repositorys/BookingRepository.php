<?php
namespace App\Http\Repositorys;

use App\Http\Interfaces\BookingInterface;
use App\Models\Booking;
use App\Models\Tool;

class BookingRepository implements BookingInterface{

public function checkAvailability($toolId, $startDate, $endDate, $bookingId = null)
{
    $query = Booking::where('tool_id', $toolId)
        ->whereIn('status', ['confirmed', 'pending']);

    // السطر السحري: لو فيه ID حجز، استثنيه من البحث
    if ($bookingId) {
        $query->where('id', '!=', $bookingId);
    }
     $isbooked=$query->where(function ($q) use ($startDate, $endDate) {
        $q->whereBetween('start_date', [$startDate, $endDate])
          ->orWhereBetween('end_date', [$startDate, $endDate])
          ->orWhere(function ($sub) use ($startDate, $endDate) {
              $sub->where('start_date', '<=', $startDate)
                  ->where('end_date', '>=', $endDate);
          });
    })->exists();
    return $isbooked;
}
    public function store(array $data)
    {
        $booking=Booking::create($data);
        return $booking;
    }
    public function gettoolprice($toolId)
    {
        $tool=Tool::find($toolId);
        return $tool ? $tool->price : 0;
    }
    public function getNearbyTools($lat, $lng, $radius = 10)
{
    return Tool::nearby($lat, $lng, $radius)->with('images')->get();
}
}
