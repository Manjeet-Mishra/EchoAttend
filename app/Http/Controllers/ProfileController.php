<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the profile edit form.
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
    public function update(Request $request)
    {
        $user = auth()->user();

        // ✅ Common fields (Employee can edit)
        $rules = [
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'blood_group' => 'nullable|string|max:3',
            'emergency_contact' => 'nullable|string|max:15',
        ];

        // ✅ If Admin — allow more editable fields
        if ($user->role === 'admin') {
            $rules = array_merge($rules, [
                'employee_code' => 'nullable|string|max:50',
                'department' => 'nullable|string|max:100',
                'designation' => 'nullable|string|max:100',
                'joining_date' => 'nullable|date',
                'employment_type' => 'nullable|string|max:50',
                'status' => 'nullable|string|max:50',
                'role' => 'nullable|string|max:50',
                'basic_salary' => 'nullable|numeric',
                'bank_account' => 'nullable|string|max:30',
                'ifsc_code' => 'nullable|string|max:15',
            ]);
        }

        $validated = $request->validate($rules);

        // ✅ Update allowed fields only
        $user->fill($validated);
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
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
