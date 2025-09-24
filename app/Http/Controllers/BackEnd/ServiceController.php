<?php

namespace App\Http\Controllers\BackEnd;

use Service;
use Inertia\Inertia;
use App\Models\Services;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ServiceSaveRequest;

class ServiceController extends Controller
{
    //service list
    public function serviceList()
    {
        $services = Services::with('serviceCategory')->orderBy('rank', 'asc')->get();
        return Inertia::render('BackEnd/Service/ServiceListPage', ['services' => $services]);
    }

    //service save page
    public function serviceSavePage(Request $request)
    {
        $service_id = $request->service_id;
        $serviceCategory = ServiceCategory::all();
        $service = Services::find($service_id);
        return Inertia::render('BackEnd/Service/ServiceSavePage', ['service' => $service, 'serviceCategory' => $serviceCategory]);
    }

    // Save Service
    public function saveService(ServiceSaveRequest $request)
    {
        $data = [
            'service_category_id' => $request->service_category_id,
            'service_description' => $request->service_description,
            'rank' => $request->rank
        ];

        if ($request->hasFile('service_image')) {
            $image = $request->file('service_image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Move image to public/service folder
            $image->move(public_path('service'), $imageName);

            $data['service_image'] = $imageName;
        }

        Services::create($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Saved Successfully',
        ]);
    }

    // Update Service
    public function updateService(ServiceSaveRequest $request, $id)
    {
        $service = Services::findOrFail($id);

        $data = [
            'service_category_id' => $request->service_category_id,
            'service_description' => $request->service_description,
            'rank' => $request->rank
        ];

        if ($request->hasFile('service_image')) {

            // Delete old image using unlink
            if ($service->service_image && file_exists(public_path('service/' . $service->service_image))) {
                unlink(public_path('service/' . $service->service_image));
            }

            // Move new image to public/service folder
            $image = $request->file('service_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('service'), $imageName);

            $data['service_image'] = $imageName;
        }

        $service->update($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Updated Successfully'
        ]);
    }

    // Delete Service
    public function deleteService($id)
    {
        $service = Services::findOrFail($id);

        // Delete image using unlink
        if ($service->service_image && file_exists(public_path('service/' . $service->service_image))) {
            unlink(public_path('service/' . $service->service_image));
        }

        $service->delete();

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Deleted Successfully'
        ]);
    }


}
