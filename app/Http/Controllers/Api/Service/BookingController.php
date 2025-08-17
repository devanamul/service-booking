<?php

namespace App\Http\Controllers\Api\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/bookings",
     *     summary="Get bookings for logged-in user",
     *     tags={"Bookings"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of bookings",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Bookings retrieved successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Booking")
     *             )
     *         )
     *     )
     * )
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
     * Store a newly created resource in storage.
     */
    /**
     * @OA\Post(
     *     path="/api/bookings",
     *     summary="Create a new booking",
     *     tags={"Bookings"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"service_id","booking_date"},
     *             @OA\Property(property="service_id", type="integer", example=5),
     *             @OA\Property(property="booking_date", type="string", format="date", example="2025-08-20"),
     *             @OA\Property(property="status", type="string", example="pending")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Booking created",
     *         @OA\JsonContent(ref="#/components/schemas/Booking")
     *     ),
     *     @OA\Response(response=400, description="Validation error"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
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
     * @OA\Get(
     *     path="/api/admin/bookings",
     *     summary="Get all bookings (Admin only)",
     *     tags={"Bookings"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of all bookings",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="All bookings retrieved successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Booking")
     *             )
     *         )
     *     )
     * )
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
