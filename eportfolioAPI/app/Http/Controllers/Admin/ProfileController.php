<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    use HandlesMongoFallback;

    public function show(Request $request)
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return redirect()->route('admin.login');
        }

        if ($redirect = $this->denyWhenMongoDown('admin.profile')) {
            return $redirect;
        }

        $photoField = collect(['avatar', 'photo', 'image', 'profile_photo', 'profile_image', 'avatar_path'])
            ->first(fn ($field) => $request->hasFile($field));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getAuthIdentifier())],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ];

        foreach (['avatar', 'photo', 'image', 'profile_photo', 'profile_image', 'avatar_path'] as $field) {
            $rules[$field] = ['nullable', 'image', 'max:2048'];
        }

        $validated = $request->validate($rules);

        if ($photoField && $request->hasFile($photoField)) {
            $oldPhoto = $user->avatar ?? $user->photo ?? $user->image ?? $user->profile_photo ?? $user->profile_image ?? $user->avatar_path;
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
            $path = $request->file($photoField)->store('avatars', 'public');
            $user->avatar = $path;
            $user->photo = $path;
            $user->image = $path;
            $user->profile_photo = $path;
            $user->profile_image = $path;
            $user->avatar_path = $path;
        }

        if (! empty($validated['password'])) {
            if (empty($validated['current_password']) || ! Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'The provided password is incorrect.',
                ]);
            }

            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('admin.profile')
            ->with('success', 'Profile updated successfully.');
    }
}
