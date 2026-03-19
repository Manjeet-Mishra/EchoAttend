<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrganisationRegisteredMail;

class OrganisationController extends Controller
{
    /**
     * Show registration form
     */
    public function create()
    {
        return view('organisation.register');
    }

    /**
     * Store organisation + super admin user
     */
    public function store(Request $request)
    {
        // ✅ Validation
        $data = $request->validate([
            'organisation_name' => 'required|string|max:255',
            'contact_email'     => 'required|email|max:255|unique:users,email|unique:organisations,contact_email',
            'contact_phone'     => 'required|string|max:20|unique:users,phone',
            'password'          => 'required|string|min:10|confirmed',
        ]);

        // ✅ Generate sequential Company Code
        $lastOrg = Organisation::orderBy('id', 'desc')->first();
        if ($lastOrg && preg_match('/(\d+)$/', $lastOrg->company_code, $matches)) {
            $lastNumber = (int) $matches[1];
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $companyCode = 'EchoCodeA' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // ✅ Save Organisation
        $organisation = Organisation::create([
            'organisation_name' => $data['organisation_name'],
            'contact_email'     => $data['contact_email'],
            'contact_phone'     => $data['contact_phone'],
            'referral_code'     => $request->referral_code ?? 'ECHOREF01',
            'company_code'      => $companyCode,
            'password'          => Hash::make($data['password']),
        ]);

        // ✅ Save Super Admin User
        $user = User::create([
            'name'         => $organisation->organisation_name,
            'email'        => $organisation->contact_email,
            'phone'        => $organisation->contact_phone,
            'company_id'   => $organisation->id,
            'company_code' => $companyCode,
            'password'     => Hash::make($request->password),
            'role'         => 'super_admin',
            'status'       => 'active',
        ]);

        // ✅ Send Registration Mail
        Mail::to($organisation->contact_email)->send(
            new OrganisationRegisteredMail($organisation, $companyCode)
        );

        return redirect()->route('login')
            ->with('status', 'Organisation registered successfully! Please check your email for company code.');
    }
}
