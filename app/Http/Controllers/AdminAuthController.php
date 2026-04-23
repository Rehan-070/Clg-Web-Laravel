<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class AdminAuthController extends Controller
{
    
    // Show login form
    public function loginForm()
    {
        return view('admin_login'); 
    }

    // Handle login (send OTP to email)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $otp = rand(100000, 999999);

        // Store OTP in session (valid for 1 min)
        Session::put('admin_email', $request->email);
        Session::put('admin_otp', $otp);
        Session::put('otp_expires_at', now()->addMinute());

        try {
            // ✅ Send OTP to email
            Mail::to($request->email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['login_error' => 'Failed to send OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.otp.form')->with('success', 'OTP sent to your email.');
    }

    // Show OTP form
    public function showOtpForm()
    {
        return view('otp_verify');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $otp = Session::get('admin_otp');
        $expiresAt = Session::get('otp_expires_at');

        if (!$otp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp_error' => 'OTP expired. Please login again.']);
        }

        if ($request->otp == $otp) {
            // ✅ Login success
            Session::forget(['admin_otp', 'otp_expires_at']);
            Session::put('admin', Session::get('admin_email'));

            return redirect()->route('dashboard.home')->with('success', 'Login successful!');
        }

        return back()->withErrors(['otp_error' => 'Invalid OTP.']);
    }

    // Logout
    public function logout()
    {
        Session::forget('admin');
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
