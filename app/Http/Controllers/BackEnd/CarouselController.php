<?php

namespace App\Http\Controllers\BackEnd;

use Inertia\Inertia;
use App\Models\Carousel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\CarouselSaveRequest;

class CarouselController extends Controller
{
    //carousel list
    public function carouselList(Request $request)
    {
        $carousels = Carousel::orderBy('rank', 'asc')->get();
        return Inertia::render('BackEnd/Carousel/CarouselListPage', ['carousels' => $carousels]);
    }

    //carousel save page
    public function carouselSavePage(Request $request)
    {
        $carousel = Carousel::find($request->carousel_id);
        return Inertia::render('BackEnd/Carousel/CarouselSavePage', ['carousel' => $carousel]);
    }

    // Save Carousel
    public function carouselSave(CarouselSaveRequest $request)
    {
        $data = [
            'rank' => $request->rank,
            'title' => $request->title,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Move image to public/carousel folder
            $image->move(public_path('carousel'), $imageName);

            $data['image'] = $imageName;
        }

        Carousel::create($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Carousel Saved Successfully'
        ]);
    }

    // Update Carousel
    public function carouselUpdate(CarouselSaveRequest $request, $carousel_id)
    {
        $carousel = Carousel::findOrFail($carousel_id);

        $data = [
            'rank' => $request->rank,
            'title' => $request->title,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {

            // Delete old image using unlink
            if ($carousel->image && file_exists(public_path('carousel/' . $carousel->image))) {
                unlink(public_path('carousel/' . $carousel->image));
            }

            // Move new image to public folder
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('carousel'), $imageName);

            $data['image'] = $imageName;
        }

        $carousel->update($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Carousel Updated Successfully'
        ]);
    }

    // Delete Carousel
    public function carouselDelete($carousel_id)
    {
        $carousel = Carousel::findOrFail($carousel_id);

        // Delete image using unlink
        if ($carousel->image && file_exists(public_path('carousel/' . $carousel->image))) {
            unlink(public_path('carousel/' . $carousel->image));
        }

        $carousel->delete();

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Carousel Deleted Successfully'
        ]);
    }

}
