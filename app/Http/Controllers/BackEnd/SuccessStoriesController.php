<?php

namespace App\Http\Controllers\BackEnd;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\SuccessStories;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SuccessStorySaveRequest;

class SuccessStoriesController extends Controller
{
    //success stories list
    public function successStoriesList()
    {
        $successStories = SuccessStories::all();
        return Inertia::render('BackEnd/SuccessStories/SuccessStoriesListPage', ['successStories' => $successStories]);

    }

    //success stories save page
    public function successStoriesSavePage(Request $request)
    {
        $successStory = SuccessStories::find($request->success_id);
        return Inertia::render('BackEnd/SuccessStories/SuccessStoriesSavePage', ['successStory' => $successStory]);
    }
    // Save Success Story
    public function successStoriesSave(SuccessStorySaveRequest $request)
    {
        $data = [
            'video' => $request->video,
            'rank' => $request->rank
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Move image to public/success folder
            $image->move(public_path('success'), $imageName);

            $data['image'] = $imageName;
        }

        SuccessStories::create($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Success Story Saved Successfully'
        ]);
    }

    // Update Success Story
    public function successStoriesUpdate(SuccessStorySaveRequest $request, $success_id)
    {
        $story = SuccessStories::findOrFail($success_id);

        $data = [
            'video' => $request->video,
            'rank' => $request->rank
        ];

        if ($request->hasFile('image')) {
            // Delete old image using unlink
            if ($story->image && file_exists(public_path('success/' . $story->image))) {
                unlink(public_path('success/' . $story->image));
            }

            // Move new image to public folder
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('success'), $imageName);

            $data['image'] = $imageName;
        }

        $story->update($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Success Story Updated Successfully'
        ]);
    }

    // Delete Success Story
    public function successStoriesDelete($success_id)
    {
        $story = SuccessStories::findOrFail($success_id);

        // Delete image using unlink
        if ($story->image && file_exists(public_path('success/' . $story->image))) {
            unlink(public_path('success/' . $story->image));
        }

        $story->delete();

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Success Story Deleted Successfully'
        ]);
    }

}
