<?php

namespace App\Http\Controllers\BackEnd;

use Inertia\Inertia;
use App\Models\Country;
use App\Models\University;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UniversitySaveRequest;

class UniversityController extends Controller
{
    //university list
    public function universityList()
    {

        $universities = University::with('country.countryDetail')->orderBy('rank', 'asc')->get();
        return Inertia::render('BackEnd/University/UniversityListPage', ['universities' => $universities]);
    }

    //university save page
    public function universitySavePage(Request $request)
    {

        $univeristy = University::find($request->university_id);
        $countries = Country::all();
        return Inertia::render('BackEnd/University/UniversitySavePage', ['university' => $univeristy,'countries'=>$countries]);
    }

  // Save University
public function universitySave(UniversitySaveRequest $request)
{
    $data = [
        'country_id' => $request->country_id,
        'name' => $request->name,
        'title' => $request->title,
        'rank' => $request->rank,
        'university_link' => $request->university_link
    ];

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();

        // Move image to public/university folder
        $image->move(public_path('university'), $imageName);

        $data['image'] = $imageName;
    }

    University::create($data);

    return redirect()->back()->with([
        'status' => true,
        'message' => 'University Saved Successfully'
    ]);
}

// Update University
public function universityUpdate(UniversitySaveRequest $request, $id)
{
    $university = University::findOrFail($id);

    $data = [
        'country_id' => $request->country_id,
        'name' => $request->name,
        'title' => $request->title,
        'rank' => $request->rank,
        'university_link' => $request->university_link
    ];

    if ($request->hasFile('image')) {

        // Delete old image using unlink
        if ($university->image && file_exists(public_path('university/' . $university->image))) {
            unlink(public_path('university/' . $university->image));
        }

        // Move new image to public folder
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('university'), $imageName);

        $data['image'] = $imageName;
    }

    $university->update($data);

    return redirect()->back()->with([
        'status' => true,
        'message' => 'University Updated Successfully'
    ]);
}

// Delete University
public function universityDelete($university_id)
{
    $university = University::findOrFail($university_id);

    // Delete image using unlink
    if ($university->image && file_exists(public_path('university/' . $university->image))) {
        unlink(public_path('university/' . $university->image));
    }

    $university->delete();

    return redirect()->back()->with([
        'status' => true,
        'message' => 'University Deleted Successfully'
    ]);
}

}
