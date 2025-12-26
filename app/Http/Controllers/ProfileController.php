<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();
        // Support both `name` (single field used by the tests) and the
        // localized `nom`/`prenom` fields used by the app.
        if ($request->has('name')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            ]);

            // The User model has a virtual `name` mutator that fills `prenom`/`nom`.
            $user->name = $request->input('name');
            // If the email is changed, clear the verified timestamp
            if ($user->email !== $request->input('email')) {
                $user->email_verified_at = null;
            }
            $user->email = $request->input('email');
        } else {
            $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            ]);

            $user->nom = $request->input('nom');
            $user->prenom = $request->input('prenom');
            if ($user->email !== $request->input('email')) {
                $user->email_verified_at = null;
            }
            $user->email = $request->input('email');
        }
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->input('password'), $user->password)) {
            // Put the error into the `userDeletion` error bag so tests match.
            return redirect()->route('profile.show')->withErrors(['password' => 'Incorrect password.'], 'userDeletion');
        }

        Auth::logout();
        $user->delete();

        return redirect('/')->with('success', 'Account deleted successfully.');
    }
}
