<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    // =========================
    // 📌 Student Profile
    // =========================
    public function profile()
    {
        $student = Student::find(Session::get('student_id'));

        $member = \App\Models\Member::whereRaw('LOWER(email) = ?', [strtolower($student->email)])->first();

        $team = null;
        $members = [];

        if ($member) {
            $team = $member->team()->with('members')->first();
            $members = $team->members;
        }

        return view('std_profile', compact('student', 'team', 'members'));
    }

    // =========================
    // 📌 Registration
    // =========================
    public function registerForm()
    {
        return view('student_register'); 
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:students,email',
            'password'   => 'required|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        Session::put('student_register_data', [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);
        Session::put('student_otp', $otp);
        Session::put('student_otp_expires_at', now()->addMinute());

        try {
            Mail::to($request->email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['otp_error' => 'Failed to send OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('student.otp.form')->with('success', 'OTP sent to your email.');
    }

    public function showOtpForm()
    {
        return view('student_otp_verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $otp = Session::get('student_otp');
        $expiresAt = Session::get('student_otp_expires_at');

        if (!$otp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp_error' => 'OTP expired. Please register again.']);
        }

        if ($request->otp == $otp) {
            $studentData = Session::get('student_register_data');
            $student = Student::create($studentData);

            Session::forget(['student_otp', 'student_otp_expires_at', 'student_register_data']);

            Session::put('student_id', $student->id);
            Session::put('student_name', $student->first_name);

            return redirect()->route('student.profile')->with('success', 'Registration successful!');
        }

        return back()->withErrors(['otp_error' => 'Invalid OTP.']);
    }

    // =========================
    // 📌 Login
    // =========================
    public function loginForm()
    {
        return view('student_login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $student = Student::where('email', $request->email)->first();

        if ($student && Hash::check($request->password, $student->password)) {
            session(['student_id' => $student->id, 'student_name' => $student->first_name]);

            return redirect()->route('student.profile')->with('success', 'Welcome back, ' . $student->first_name . '!');
        }

        return back()->withErrors(['email' => 'Invalid email or password']);
    }

    public function logout()
    {
        Session::forget(['student_id', 'student_name']);
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    // =========================
    // 📌 Forgot Password + OTP Reset
    // =========================
    public function forgotPasswordForm()
    {
        return view('student_forgot_password');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $student = Student::where('email', $request->email)->first();
        if (!$student) {
            return back()->withErrors(['email' => 'Email not registered']);
        }

        $otp = rand(100000, 999999);

        Session::put('reset_email', $request->email);
        Session::put('reset_otp', $otp);
        Session::put('reset_otp_expires_at', now()->addMinute());

        try {
            Mail::to($request->email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['otp_error' => 'Failed to send OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('student.reset.verifyOtpForm')->with('success', 'OTP sent to your email');
    }

    public function resetOtpForm()
    {
        return view('student_reset_otp');
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        $otp = Session::get('reset_otp');
        $expiresAt = Session::get('reset_otp_expires_at');

        if (!$otp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp_error' => 'OTP expired.']);
        }

        if ($request->otp == $otp) {
            Session::put('reset_verified', true);
            return redirect()->route('student.reset.passwordForm');
        }

        return back()->withErrors(['otp_error' => 'Invalid OTP.']);
    }

    public function resetPasswordForm()
    {
        if (!Session::get('reset_verified')) {
            return redirect()->route('student.forgotPassword');
        }
        return view('student_reset_password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = Session::get('reset_email');
        $student = Student::where('email', $email)->first();

        if ($student) {
            $student->password = Hash::make($request->password);
            $student->save();
        }

        Session::forget(['reset_email', 'reset_otp', 'reset_otp_expires_at', 'reset_verified']);

        return redirect()->route('student_login')->with('success', 'Password reset successful! Please login.');
    }
}
