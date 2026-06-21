<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\Profile;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function edit(): View
    {
        $profile = Profile::query()->firstOrNew([
            'user_id' => auth()->id(),
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrNew(['user_id' => $request->user()->id]);
        $data = $request->validated();

        $data['profile_photo'] = $this->uploads->replace(
            $request->file('profile_photo'),
            $profile->profile_photo,
            'profiles'
        );

        $data['cover_image'] = $this->uploads->replace(
            $request->file('cover_image'),
            $profile->cover_image,
            'profiles'
        );

        $profile->fill($data);
        $profile->user_id = $request->user()->id;
        $profile->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
