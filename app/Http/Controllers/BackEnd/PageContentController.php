<?php

namespace App\Http\Controllers\BackEnd;


use App\Models\Page;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\PageContentSaveRequest;
use App\Models\PageName;

class PageContentController extends Controller
{
    //page content list
    public function pageContentList()
    {
        $pageContents = Page::with('pageName')->get();
        return Inertia::render('BackEnd/Content/PageContentListPage', ['pageContents' => $pageContents]);
    }

    //page content save page
    public function pageContentSavePage(Request $request)
    {
        $pageContent = Page::find($request->page_content_id);
        $pageList = PageName::all();
        return Inertia::render('BackEnd/Content/PageContentSavePage', ['pageContent' => $pageContent, 'pageList' => $pageList]);
    }

    // page content save
    public function pageContentSave(PageContentSaveRequest $request)
    {
        $data = [
            'page_name_id' => $request->page_name_id,
            'page_name' => $request->page_name,
            'title' => $request->title,
            'description' => $request->description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ];

        // Image handle
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // ইমেজ public/pageContent ফোল্ডারে যাবে
            $image->move(public_path('pageContent'), $imageName);

            $data['image'] = $imageName;
        }

        Page::create($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Page Content Created Successfully',
        ]);
    }

    // page content update
    public function pageContentUpdate(PageContentSaveRequest $request, $id)
    {
        $page = Page::findOrFail($id);

        $data = [
            'page_name_id' => $request->page_name_id,
            'page_name' => $request->page_name,
            'title' => $request->title,
            'description' => $request->description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ];

        // Image handle with old image delete
        if ($request->hasFile('image')) {
            // পুরোনো ইমেজ ডিলিট করা
            if ($page->image && file_exists(public_path('pageContent/' . $page->image))) {
                unlink(public_path('pageContent/' . $page->image));
            }

            // নতুন ইমেজ সেভ করা
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('pageContent'), $imageName);

            $data['image'] = $imageName;
        }

        // Update the page content
        $page->update($data);

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Page Content Updated Successfully',
        ]);
    }

    // delete page content
    public function pageContentDelete($id)
    {
        $page = Page::findOrFail($id);

      
        if ($page->image && file_exists(public_path('pageContent/' . $page->image))) {
            unlink(public_path('pageContent/' . $page->image));
        }

        $page->delete();

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Page Content Deleted Successfully',
        ]);
    }


}
