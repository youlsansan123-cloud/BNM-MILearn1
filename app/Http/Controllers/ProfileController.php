<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [
            'user' => auth()->user(),
            'specialitesReference' => User::SPECIALITES_REFERENCE,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'specialite_selection' => 'nullable|string|in:ACTUARIAT,MIAGE,MECANIQUE,MATHEMATIQUES,INFORMATIQUE,AUTRE',
            'specialite_autre' => 'required_if:specialite_selection,AUTRE|nullable|string|max:255',
        ]);

        $specialite = null;
        if ($validated['specialite_selection']) {
            $specialite = $validated['specialite_selection'] === 'AUTRE'
                ? $validated['specialite_autre']
                : $validated['specialite_selection'];
        }

        $user->update([
            'specialite' => $specialite,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Votre profil a ete mis a jour avec succes.');
    }
}
