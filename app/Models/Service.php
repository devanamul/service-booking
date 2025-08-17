<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * @OA\Schema(
 *     schema="Service",
 *     type="object",
 *     title="Service",
 *     description="Service model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="AC Repair"),
 *     @OA\Property(property="description", type="string", example="We provide AC maintenance and repair."),
 *     @OA\Property(property="price", type="number", format="float", example=1500.50),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-17T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-08-17T10:00:00Z")
 * )
 */
class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
