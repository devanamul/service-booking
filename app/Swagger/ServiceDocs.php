<?php
namespace App\Swagger;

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


 * @OA\Get(
 *     path="/api/services",
 *     summary="Get all services",
 *     tags={"Services"},
 *     security={{"sanctum": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="List of services",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Service"))
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     )
 * )


 * @OA\Post(
 *     path="/api/services",
 *     summary="Create a new service",
 *     description="This endpoint allows you to create a new service.",
 *     tags={"Services"},
 *     security={{"sanctum": {}}},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             type="object",
 *             required={"name", "status", "price"},
 *             @OA\Property(property="name", type="string", example="Haircut"),
 *             @OA\Property(property="description", type="string", example="Professional haircut service"),
 *             @OA\Property(property="price", type="number", format="float", example=25.50),
 *             @OA\Property(property="status", type="string", example="active")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Service created successfully",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Service created successfully."),
 *             @OA\Property(
 *                 property="data",
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="name", type="string", example="Haircut"),
 *                 @OA\Property(property="description", type="string", example="Professional haircut service"),
 *                 @OA\Property(property="price", type="number", format="float", example=25.50),
 *                 @OA\Property(property="status", type="string", example="active"),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-18T12:34:56.000000Z"),
 *                 @OA\Property(property="updated_at", type="string", format="date-time", example="2025-08-18T12:34:56.000000Z")
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=400,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="The given data was invalid."),
 *             @OA\Property(property="errors", type="object")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=500,
 *         description="Service not created",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Sorry, service not created.")
 *         )
 *     )
 * )


 * @OA\Put(
 *     path="/api/services/{service}",
 *     summary="Update an existing service",
 *     description="This endpoint allows you to update a service by its ID.",
 *     tags={"Services"},
 *     security={{"sanctum": {}}},
 *
 *     @OA\Parameter(
 *         name="service",
 *         in="path",
 *         required=true,
 *         description="ID of the service to update",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             type="object",
 *             required={"name", "price", "status"},
 *             @OA\Property(property="name", type="string", maxLength=255, example="Haircut Deluxe"),
 *             @OA\Property(property="description", type="string", nullable=true, example="Updated haircut with styling"),
 *             @OA\Property(property="price", type="number", format="float", minimum=0, example=35.00),
 *             @OA\Property(property="status", type="string", enum={"active","inactive"}, example="active")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Service updated successfully",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Service updated successfully."),
 *             @OA\Property(
 *                 property="data",
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="name", type="string", example="Haircut Deluxe"),
 *                 @OA\Property(property="description", type="string", example="Updated haircut with styling"),
 *                 @OA\Property(property="price", type="number", format="float", example=35.00),
 *                 @OA\Property(property="status", type="string", example="active"),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-18T12:34:56.000000Z"),
 *                 @OA\Property(property="updated_at", type="string", format="date-time", example="2025-08-19T10:20:30.000000Z")
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=400,
 *         description="Validation error"
 *     ),
 *
 *     @OA\Response(
 *         response=500,
 *         description="Service updated unsuccessfully",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Service updated unsuccessfully.")
 *         )
 *     )
 * )


 * @OA\Delete(
 *     path="/api/services/{service}",
 *     summary="Delete a service",
 *     description="This endpoint deletes a service by its ID.",
 *     tags={"Services"},
 *     security={{"sanctum": {}}},
 *
 *     @OA\Parameter(
 *         name="service",
 *         in="path",
 *         required=true,
 *         description="ID of the service to delete",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Service deleted successfully",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Service deleted successfully.")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=404,
 *         description="Service not found",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Service not found.")
 *         )
 *     )
 * )
 */

class ServiceDocs {}
