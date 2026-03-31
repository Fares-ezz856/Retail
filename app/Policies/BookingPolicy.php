<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function update(User $user, $booking){
        return $user->id==$booking->user_id;
    }
    public function delete(User $user, $booking){
        return $user->id==$booking->user_id;
    }
    public function updatestatus(User $user,Booking $booking){
        return $user->id==$booking->tool->user_id;
    }
}
