<?php

namespace App\Http\Controllers\Api\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->get();

        return response()->json([
            'success' => true,
            'message' => 'Bookings retrieved successfully',
            'data'    => $bookings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    /**
     * @param BookingRequest $request
     * @return JsonResponse
     */
    public function store(BookingRequest $request)
    {
        $booking = Booking::create([
            'user_id'      => Auth::id(),
            'service_id'   => $request->service_id,
            'booking_date' => $request->booking_date,
            'status'       => $request->status ?? 'pending',
        ]);

        if(!$booking){
            return response()->json([
                'success' => false,
                'message' => 'Sorry, something went wrong'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data'    => $booking,
        ], 201);
    }


    /**
     * @return JsonResponse
     */
    public function allBookings()
    {
        $bookings = Booking::with(['user', 'service'])->get();

        return response()->json([
            'success' => true,
            'message' => 'All bookings retrieved successfully',
            'data'    => $bookings,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
