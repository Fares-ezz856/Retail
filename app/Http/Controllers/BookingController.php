<?php
namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Repositorys\BookingRepository;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Tool;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    use ApiResponse, AuthorizesRequests, ValidatesRequests;
    private $bookingRepository;
    public function __construct(BookingRepository $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function index()
    {
        $bookings = Booking::all();
        return $this->success('Bookings retrieved successfully', 200, $bookings);
    }
    public function store(BookingRequest $request)
    {
        $validated               = $request->validated();
        $validated['start_date'] = Carbon::parse($validated['start_date']);
        $validated['end_date']   = Carbon::parse($validated['end_date']);
        try {
            return DB::transaction(function () use ($validated) {
                $tool     = Tool::where('id', $validated['tool_id'])->lockForUpdate()->first();
                $isBooked = $this->bookingRepository->checkAvailability($validated['tool_id'], $validated['start_date'], $validated['end_date']);
                $sameuser = Tool::where('user_id', auth('api')->id())->where('id', $validated['tool_id'])->exists();
                if ($isBooked) {
                    return $this->error('Tool is already booked for the selected dates', 400);
                }
                if ($sameuser) {
                    return $this->error('You cannot book your own tool', 400);
                }
                $days                        = $validated['start_date']->diffInDays($validated['end_date']);
                $validated['total_price']    = $days * $this->bookingRepository->gettoolprice($validated['tool_id']);
                $validated['status']         = 'pending';
                $validated['payment_status'] = 'unpaid';
                $validated['user_id']        = auth('api')->id();
                $booking                     = $this->bookingRepository->store($validated);
                return $this->success('Booking created successfully', 201, $booking);
            });

        } catch (\Exception $e) {
            return $this->error('An error occurred while creating the booking', 500);
        }

    }
    public function show($id)
    {
        $booking = Booking::find($id);
        if (! $booking) {
            return $this->error('Booking not found', 404);
        }
        return $this->success('Booking retrieved successfully', 200, $booking);
    }
    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (! $booking) {
            return $this->error('Booking not found', 404);
        }
        $validated = $request->validate([
            'start_date'     => 'sometimes|date',
            'end_date'       => 'sometimes|date|after:start_date',
            'total_price'    => 'sometimes|numeric|min:0',
            'status'         => 'sometimes|in:pending,confirmed,cancelled,completed',
            'payment_status' => 'sometimes|in:paid,unpaid',
        ]);
        if ($booking->tool->user_id !== auth('api')->id()) {
            return $this->error('Unauthorized', 403);
        }
        if ($request->has('start_date') || $request->has('end_date')) {
            $start    = $request->has('start_date') ? Carbon::parse($request->start_date) : $booking->start_date;
            $end      = $request->has('end_date') ? Carbon::parse($request->end_date) : $booking->end_date;
            $isBooked = $this->bookingRepository->checkAvailability($booking->tool_id, $start, $end, $booking->id);
            if ($isBooked) {
                return $this->error('Tool is already booked for the selected dates', 400);
            }
        }
        if ($request->has('start_date') || $request->has('end_date')) {
            $days                     = $start->diffInDays($end);
            $validated['total_price'] = $days * $this->bookingRepository->gettoolprice($booking->tool_id);
        }
        $booking->update($validated);
        return $this->success('Booking updated successfully', 200, new BookingResource($booking));
    }
    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (! $booking) {
            return $this->error('Booking not found', 404);
        }
        $booking = $booking::whereIn('status', ['pending', 'confirmed'])->where('end_date', '>', now())->exists();
        if ($booking) {
            return $this->error('Booking cannot be deleted as it is active', 400);
        }
        if (auth('api')->user()->cannot('delete', $booking)) {
            return $this->error('You Can not delete this booking', 403);
        }
        $booking->delete();
        return $this->success('Booking deleted successfully', 200);
    }
    public function userBookings()
    {
        $bookings = Booking::with('tool')->where('user_id', auth('api')->id())->get();
        return $this->success('User bookings retrieved successfully', 200, BookingResource::collection($bookings));
    }

    public function updatestatus(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (! $booking) {
            return $this->error('Booking not found', 404);
        }
        $request->validate([
            'status' => 'in:pending,confirmed,cancelled,completed',
        ]);
        if (auth('api')->user()->cannot('updatestatus', $booking)) {
            return $this->error('Unauthorized', 403);
        }
        $booking->update([
            'status' => $request->status,
        ]);
        return $this->success('Booking status updated successfully', 200, $booking);
    }
    public function searchByLocation(Request $request)
    {
        $request->validate([
            'lat'    => 'required|numeric',
            'lng'    => 'required|numeric',
            'radius' => 'nullable|numeric',
        ]);

        $lat   = $request->lat;
        $lng   = $request->lng;
        $tools = $this->bookingRepository->getNearbyTools($lat, $lng);

        return $this->success('Tools Near From You ', 200, $tools);
    }
}
