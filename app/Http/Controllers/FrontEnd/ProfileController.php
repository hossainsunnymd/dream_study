<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UserSaveRequest;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
  public function updateProfile(UserSaveRequest $request, $id)
{
    $user = User::findOrFail($id);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();

        // Delete old image using unlink
        if ($user->profile_image && file_exists(public_path('profile/' . $user->profile_image))) {
            unlink(public_path('profileImage/' . $user->profile_image));
        }

        // Move new image to public/profile folder
        $file->move(public_path('profileImage'), $filename);

        // Save filename in database
        $user->profile_image = $filename;
    }

    $user->name = $request->name;
    $user->phone = $request->phone;
    $user->abroad_mobile = $request->abroad_phone;
    $user->save();

    return redirect()->back()->with([
        'status' => true,
        'message' => 'Profile updated successfully'
    ]);
}

}
