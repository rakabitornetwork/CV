<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordRequest;
use App\Http\Requests\Admin\ProfileRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the profile and account settings form.
     */
    public function edit(): View
    {
        return view('admin.profile.edit', ['profile' => Profile::current()]);
    }

    /**
     * Update the main profile.
     */
    public function update(ProfileRequest $request): RedirectResponse
    {
        $profile = Profile::current();
        $data = $request->safe()->except(['logo', 'avatar', 'hero_image', 'cv_file', 'remove_logo', 'remove_avatar', 'remove_hero_image']);

        foreach (['logo' => 'brand', 'avatar' => 'avatars', 'hero_image' => 'hero'] as $field => $directory) {
            if ($request->boolean('remove_'.$field) && ! $request->hasFile($field)) {
                $this->deleteUpload($profile->{$field});
                $data[$field] = null;
            } else {
                $data[$field] = $this->replaceUpload($request->file($field), $directory, $profile->{$field});
            }
        }

        $data['cv_file'] = $this->replaceUpload($request->file('cv_file'), 'cv', $profile->cv_file);

        $profile->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Remove the uploaded CV PDF.
     */
    public function destroyCv(): RedirectResponse
    {
        $profile = Profile::current();
        $this->deleteUpload($profile->cv_file);
        $profile->update(['cv_file' => null]);

        return back()->with('success', 'File CV berhasil dihapus.');
    }

    /**
     * Update the admin account password.
     */
    public function updatePassword(PasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->validated('password')]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
