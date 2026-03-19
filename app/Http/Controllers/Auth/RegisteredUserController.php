<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required','string','max:255'],
            'email'        => ['required','email:rfc','max:255','unique:' . User::class],
            'phone'        => ['required','string','max:15','unique:' . User::class],
            'password'     => ['required','confirmed', Rules\Password::defaults()],
            'company_code' => ['required','string','exists:organisations,company_code'],
        ], ['company_code.exists' => 'This company code does not exist.']);

        // 🔹 Manual DNS check for email domain
        $domain = substr(strrchr($validated['email'], "@"), 1);
        if (!checkdnsrr($domain, "MX")) {
            return back()->withErrors(['email'=>'This email domain is invalid.'])->withInput();
        }

        $organisation = Organisation::where('company_code', $validated['company_code'])->first();

        if (!$organisation) {
            return back()->withErrors(['company_code'=>'This company code does not exist.'])->withInput();
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        DB::table('email_otps')->updateOrInsert(
            ['email'=>$validated['email']],
            [
                'otp'=>$otp,
                'attempts'=>0,
                'expires_at'=>now()->addMinutes(5),
                'created_at'=>now(),
                'updated_at'=>now()
            ]
        );

        session(['register_data'=>$validated]);

        // Send OTP email
        Mail::raw("Your OTP is: $otp. Valid for 5 minutes.", function($message) use ($validated){
            $message->to($validated['email'])->subject('Registration OTP');
        });

        return redirect()->route('verify.otp')->with('success','OTP sent to your email.');
    }

    public function showOtpForm(): View
    {
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email'=>'required|email',
            'otp'=>'required'
        ]);

        $record = DB::table('email_otps')->where('email',$request->email)->first();

        if (!$record || $record->expires_at < now()) {
            return back()->withErrors(['otp'=>'OTP expired. Please resend OTP.']);
        }

        if ($record->attempts >=3) {
            return back()->withErrors(['otp'=>'Maximum attempts exceeded. Resend OTP.']);
        }

        if ($record->otp != $request->otp) {
            DB::table('email_otps')->where('email',$request->email)->increment('attempts');
            return back()->withErrors(['otp'=>'Incorrect OTP.']);
        }

        $data = session('register_data');
        if (!$data) {
            return redirect()->route('register')->withErrors(['email'=>'Session expired. Please register again.']);
        }

        $organisation = Organisation::where('company_code',$data['company_code'])->first();

        User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'phone'=>$data['phone'],
            'company_id'=>$organisation->id,
            'company_code'=>$organisation->company_code,
            'password'=>Hash::make($data['password']),
            'role'=>'employee',
            'status'=>'pending'
        ]);

        DB::table('email_otps')->where('email',$request->email)->delete();
        session()->forget('register_data');

        return redirect()->route('login')->with('status','Registration successful. Please wait for admin approval.');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $data = session('register_data');
        if(!$data) return redirect()->route('register')->withErrors(['email'=>'Session expired. Please register again.']);

        $otp = rand(100000,999999);

        DB::table('email_otps')->updateOrInsert(
            ['email'=>$data['email']],
            [
                'otp'=>$otp,
                'attempts'=>0,
                'expires_at'=>now()->addMinutes(5),
                'created_at'=>now(),
                'updated_at'=>now()
            ]
        );

        Mail::raw("Your new OTP is: $otp. Valid for 5 minutes.", function($message) use($data){
            $message->to($data['email'])->subject('Registration OTP');
        });

        return back()->with('success','OTP resent to your email.');
    }
}