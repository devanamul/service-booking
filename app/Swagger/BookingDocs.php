<?php
namespace App\Swagger;

/**
 * @OA\Schema(
 *     schema="Booking",
 *     type="object",
 *     title="Booking",
 *     description="Booking model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="user_id", type="integer", example=10),
 *     @OA\Property(property="service_id", type="integer", example=5),
 *     @OA\Property(property="booking_date", type="string", format="date", example="2025-08-20"),
 *     @OA\Property(property="status", type="string", enum={"pending", "confirmed", "cancelled"}, example="pending"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )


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

class BookingDocs {}
