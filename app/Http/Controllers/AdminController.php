<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class AdminController extends Controller
{
    // Show registration form
    public function admin_register()
    {
        return view('admin_register');
    }

    // Step 1: Handle registration request & send OTP
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'department' => 'required',
            'admin_id' => 'required|unique:admins',
            'college_key' => 'required',
            'college_code' => 'required',
            'mobile' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required|confirmed|min:6',
        ]);

        $otp = rand(100000, 999999);

        // Store registration data + OTP in session
        Session::put('pending_admin', [
            'name' => $request->name,
            'department' => $request->department,
            'admin_id' => $request->admin_id,
            'college_key' => $request->college_key,
            'college_code' => $request->college_code,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Session::put('register_otp', $otp);
        Session::put('register_otp_expires', now()->addMinute());

        try {
            Mail::to($request->email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['register_error' => 'Failed to send OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.register.otp.form')->with('success', 'OTP sent to your email for verification.');
    }

    // Step 2: Show OTP form
    public function showRegisterOtpForm()
    {
        return view('register_otp_verify');
    }

    // Step 3: Verify OTP & save admin
    public function verifyRegisterOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $otp = Session::get('register_otp');
        $expiresAt = Session::get('register_otp_expires');
        $pendingAdmin = Session::get('pending_admin');

        if (!$otp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp_error' => 'OTP expired. Please register again.']);
        }

        if ($request->otp == $otp && $pendingAdmin) {
            // Save admin in DB
            Admin::create($pendingAdmin);

            // Clear session
            Session::forget(['register_otp', 'register_otp_expires', 'pending_admin']);

            return redirect()->route('admin_login')->with('success', 'Admin registered successfully! You can now login.');
        }

        return back()->withErrors(['otp_error' => 'Invalid OTP.']);
    }
}
