<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;

class ProfileController extends Controller
{

    public function show(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();
        $articles = $user->articles()->where('is_published', true)->latest()->paginate(10);

        return view('Profile.show', compact('user', 'articles'));
    }
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Récupère les données validées
        $validated = $request->validated();
        
        // Gestion de l'avatar
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $dir = public_path('avatars');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            // Supprime l'ancien avatar si existe
            if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
                @unlink(public_path($user->avatar_path));
            }

            $file = $request->file('avatar');
            $name = time() . '_' . bin2hex(random_bytes(6)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            $validated['avatar_path'] = 'avatars/' . $name;
        }

        // Mise à jour de l'email si changé
        $user->fill($validated);
        
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        
        $user->save();


        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
