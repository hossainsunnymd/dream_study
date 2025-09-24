<?php

namespace App\Http\Controllers\BackEnd;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ServiceCategorySaveRequest;

class ServiceCategoryController extends Controller
{
    //service category list
    public function ServiceCategoryList()
    {
        $serviceCategories = ServiceCategory::orderBy('rank', 'asc')->get();
        return Inertia::render('BackEnd/ServiceCategory/ServiceCategoryListPage', ['serviceCategories' => $serviceCategories]);
    }

    //service category save page
    public function serviceCategorySavePage(Request $request)
    {
        $serviceCategory = ServiceCategory::find($request->service_category_id);
        return Inertia::render('BackEnd/ServiceCategory/ServiceCategorySavePage', ['serviceCategory' => $serviceCategory]);
    }

    // Save Service Category
    public function saveServiceCategory(ServiceCategorySaveRequest $request)
    {
        $data = [
            'service_name' => $request->service_name,
            'service_title' => $request->service_title,
            'rank' => $request->rank
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Move image to public/serviceCategory
            $image->move(public_path('serviceCategory'), $imageName);

            $data['image'] = $imageName;
        }

        ServiceCategory::create($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Category Saved Successfully',
        ]);
    }

    // Update Service Category
    public function updateServiceCategory(ServiceCategorySaveRequest $request, $id)
    {
        $serviceCategory = ServiceCategory::findOrFail($id);

        $data = [
            'service_name' => $request->service_name,
            'service_title' => $request->service_title,
            'rank' => $request->rank
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Move new image to public folder
            $image->move(public_path('serviceCategory'), $imageName);
            $data['image'] = $imageName;

            // Delete old image using unlink
            if ($serviceCategory->image && file_exists(public_path('serviceCategory/' . $serviceCategory->image))) {
                unlink(public_path('serviceCategory/' . $serviceCategory->image));
            }
        }

        $serviceCategory->update($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Category Updated Successfully'
        ]);
    }

    // Delete Service Category
    public function deleteServiceCategory($id)
    {
        $serviceCategory = ServiceCategory::findOrFail($id);

        // Delete image using unlink
        if ($serviceCategory->image && file_exists(public_path('serviceCategory/' . $serviceCategory->image))) {
            unlink(public_path('serviceCategory/' . $serviceCategory->image));
        }

        $serviceCategory->delete();

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Service Category Deleted Successfully'
        ]);
    }

}
