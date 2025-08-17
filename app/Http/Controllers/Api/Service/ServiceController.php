<?php

namespace App\Http\Controllers\Api\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{


    /**
     * @return JsonResponse
     */
    public function index()
    {
        $services = Service::where('status', 'active')->get();
        return response()->json([
            'success' => true,
            'data' => $services
        ]);
    }


    /**
     * @param ServiceRequest $request
     * @return JsonResponse
     */
    public function store(ServiceRequest $request)
    {
        $service = Service::create($request->validated());

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, service not created.'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully.',
            'data' => $service
        ]);
    }

    /**
     * @param ServiceRequest $request
     * @param Service $service
     * @return JsonResponse
     */
    public function update(ServiceRequest $request, Service $service)
    {
        if ($service->update($request->validated())) {
            return response()->json([
                'success' => true,
                'message' => 'Service updated successfully.',
                'data' => $service
            ]);
        }
        else return response()->json([
            'success' => false,
            'message' => 'Service updated unsuccessfully.',
        ]);
    }


    /**
     * @param Service $service
     * @return JsonResponse
     */
    public function destroy(Service $service)
    {
        if (!$service->delete()) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, service not deleted.'
            ]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully.'
        ]);
    }
}
