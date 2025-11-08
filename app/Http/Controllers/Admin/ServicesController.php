<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceProvider;
use App\Models\ServiceCircle;
use App\Models\ServiceSlab;
use Illuminate\Support\Str;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Service::with(['children.providers.circles.slabs'])
                    ->whereNull('parent_id')
                    ->get();

        return view('admin.services.index', compact('services'));
    }
    public function getSubservices($id)
{
    $subservices = Service::where('parent_id', $id)->get(); 
    return response()->json($subservices);
}
    public function getProviders($id)
    {
        $providers = ServiceProvider::where('service_id', $id)->get();

        return response()->json($providers);
    }

    // Get circles for a provider
    public function getCircles($id)
{
    $circles = ServiceCircle::where('service_provider_id', $id)->get();
    return response()->json($circles);
}


    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'main_service.name' => 'required|string|max:255',
            'main_service.description' => 'nullable|string',
            'main_service.monthly_cost' => 'nullable|numeric',
            'subservices' => 'array',
            'subservices.*.name' => 'required|string|max:255',
            'subservices.*.description' => 'nullable|string',
            'subservices.*.monthly_cost' => 'nullable|numeric',
            'subservices.*.providers' => 'array',
            'subservices.*.providers.*.name' => 'required|string|max:255',
            'subservices.*.providers.*.monthly_cost' => 'nullable|numeric',
            'subservices.*.providers.*.circles' => 'array',
            'subservices.*.providers.*.circles.*.name' => 'nullable|string',
            'subservices.*.providers.*.circles.*.monthly_cost' => 'nullable|numeric',
            'subservices.*.providers.*.circles.*.slabs' => 'array',
            'subservices.*.providers.*.circles.*.slabs.*.min' => 'nullable|numeric',
            'subservices.*.providers.*.circles.*.slabs.*.max' => 'nullable|numeric',
            'subservices.*.providers.*.circles.*.slabs.*.type' => 'nullable|string',
            'subservices.*.providers.*.circles.*.slabs.*.value' => 'nullable|numeric',
        ]);

        $main = $data['main_service'];

        // Create main service
        $mainService = Service::create([
            'name' => $main['name'],
            'slug' => Str::slug($main['name']) . '-' . uniqid(),
            'description' => $main['description'] ?? null,
            'monthly_price' => $main['monthly_cost'] ?? null,
            'active' => 1,
            'parent_id' => null,
        ]);

        // Create sub-services
        foreach ($data['subservices'] ?? [] as $sub) {
            $subService = Service::create([
                'name' => $sub['name'],
                'slug' => Str::slug($sub['name']) . '-' . uniqid(),
                'description' => $sub['description'] ?? null,
                'monthly_price' => $sub['monthly_cost'] ?? null,
                'active' => 1,
                'parent_id' => $mainService->id,
            ]);

            // Providers
            foreach ($sub['providers'] ?? [] as $prov) {
                $provider = ServiceProvider::create([
                    'service_id' => $subService->id,
                    'name' => $prov['name'],
                    'monthly_price' => $prov['monthly_cost'] ?? null,
                ]);

                // Circles
                foreach ($prov['circles'] ?? [] as $circle) {
                    $circleModel = ServiceCircle::create([
                        'service_provider_id' => $provider->id,
                        'name' => $circle['name'] ?? null,
                        'monthly_price' => $circle['monthly_cost'] ?? null,
                    ]);

                    // Slabs for circle
                    foreach ($circle['slabs'] ?? [] as $slab) {
                        ServiceSlab::create([
                            'service_circle_id' => $circleModel->id,
                            'min' => $slab['min'] ?? null,
                            'max' => $slab['max'] ?? null,
                            'type' => $slab['type'] ?? 'flat',
                            'value' => $slab['value'] ?? null,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

public function edit(Service $service)
{
    // Load main service's own providers, circles, slabs + its children's providers, circles, slabs
    $service->load([
        'providers.circles.slabs',   // main service providers
        'children.providers.circles.slabs', // children sub-services providers
    ]);

    return view('admin.services.edit', compact('service'));
}

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'monthly_price' => 'nullable|numeric|min:0',
            'active' => 'nullable|boolean',
        ]);

        $service->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . uniqid(),
            'description' => $data['description'] ?? null,
            'monthly_price' => $data['monthly_price'] ?? 0,
            'active' => $request->has('active'),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        // Delete cascade: providers → circles → slabs
        foreach ($service->providers as $provider) {
            foreach ($provider->circles as $circle) {
                $circle->slabs()->delete();
            }
            $provider->circles()->delete();
        }
        $service->providers()->delete();

        // Delete sub-services recursively
        foreach ($service->children as $sub) {
            foreach ($sub->providers as $provider) {
                foreach ($provider->circles as $circle) {
                    $circle->slabs()->delete();
                }
                $provider->circles()->delete();
            }
            $sub->providers()->delete();
            $sub->delete();
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
