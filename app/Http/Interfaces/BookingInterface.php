<?php
namespace App\Http\Interfaces;
interface BookingInterface {
    // public function index();
    public function checkAvailability($toolId, $startDate, $endDate, $bookingId = null);
    public function store(array $data);
    public function gettoolprice($toolId);
    public function getNearbyTools($lat, $lng, $radius = 10);
}
