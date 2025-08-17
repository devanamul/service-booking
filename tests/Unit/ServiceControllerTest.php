<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\Service\ServiceController;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;
use Illuminate\Validation\ValidationException;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** ---------------- Positive Tests ---------------- */

    public function test_it_can_list_active_services()
    {
        Service::factory()->count(3)->create(['status' => 'active']);
        Service::factory()->count(2)->create(['status' => 'inactive']);

        $controller = new ServiceController();
        $response = $controller->index();

        $this->assertTrue($response->getData()->success);
        $this->assertCount(3, $response->getData()->data);
    }

    public function test_it_can_create_service()
    {
        $request = Mockery::mock(ServiceRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'name' => 'Test Service',
            'description' => 'Service description',
            'status' => 'active',
            'price' => 100,
        ]);

        $controller = new ServiceController();
        $response = $controller->store($request);

        $this->assertTrue($response->getData()->success);
        $this->assertDatabaseHas('services', ['name' => 'Test Service']);
    }


    public function test_it_can_update_service()
    {
        $service = Service::factory()->create([
            'name' => 'Old Name',
            'status' => 'active'
        ]);

        $request = Mockery::mock(ServiceRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'name' => 'Updated Name',
            'status' => 'active'
        ]);

        $controller = new ServiceController();
        $response = $controller->update($request, $service);

        $this->assertTrue($response->getData()->success);
        $this->assertEquals('Updated Name', $service->fresh()->name);
    }

    public function test_it_can_delete_service()
    {
        $service = Service::factory()->create();

        $controller = new ServiceController();
        $response = $controller->destroy($service);

        $this->assertTrue($response->getData()->success);
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    /** ---------------- Negative Tests ---------------- */

    public function test_service_creation_fails_with_invalid_data()
    {
        $request = Mockery::mock(ServiceRequest::class);
        $request->shouldReceive('validated')
            ->once()
            ->andThrow(ValidationException::withMessages([
                'name' => ['The name field is required.'],
            ]));

        $controller = new ServiceController();

        $this->expectException(ValidationException::class);
        $controller->store($request);
    }

    public function test_service_update_fails_with_invalid_data()
    {
        $service = Service::factory()->create([
            'name' => 'Old Name',
            'price' => 50,
            'status' => 'active'
        ]);

        $request = Mockery::mock(ServiceRequest::class);
        $request->shouldReceive('validated')
            ->once()
            ->andThrow(ValidationException::withMessages([
                'name' => ['The name field is required.'],
            ]));

        $controller = new ServiceController();

        $this->expectException(ValidationException::class);
        $controller->update($request, $service);
    }


}
