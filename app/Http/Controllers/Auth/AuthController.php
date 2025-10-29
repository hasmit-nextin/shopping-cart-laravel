<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('Authenticate.Register');
    }


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $otp = rand(100000, 999999);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'otp'      => $otp,
            'otp_sent_at' => now(),
            'is_active' => false,
        ]);


        Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));

        return response()->json([
            'status' => 200,
            'msg' => 'Registered successfully. Check your email for OTP',
            'user_id' => $user->id
        ]);
    }
    public function showOtpPage($user_id)
    {
        return view('Authenticate.VerifyOtp', compact('user_id'));
    }

    public function verifyOtp(Request $request)
    {
        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['status' => 404, 'msg' => 'User not found']);
        }

        $inputOtp = trim($request->otp);

        if ((string)$user->otp !== $inputOtp) {
            return response()->json(['status' => 401, 'msg' => 'Invalid OTP']);
        }

        if ($user->otp_sent_at && $user->otp_sent_at->diffInMinutes(now()) > 10) {
            return response()->json(['status' => 403, 'msg' => 'OTP expired']);
        }


        $user->is_active = true;
        $user->otp = null;
        $user->otp_sent_at = null;
        $user->save();


        Auth::login($user);

        return response()->json(['status' => 200, 'msg' => 'OTP verified. Account activated!']);
    }



    public function showLogin()
    {
        return view('Authenticate.Login');
    }


    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => 401, 'msg' => 'Invalid credentials']);
        }

        if (!$user->is_active) {
            return response()->json(['status' => 403, 'msg' => 'Please verify your account first']);
        }

        Auth::login($user);
        $request->session()->regenerate();


        if ($user->role === 'admin') {
            return response()->json([
                'status' => 200,
                'msg' => 'Login successful',
                'redirect' => route('Admin.Dashboard')
            ]);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Login successful',
            'redirect' => route('dashboard')
        ]);
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/Login');
    }


    public function showForgotPassword()
    {
        return view('Authenticate.ForgotPassword');
    }


    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->otp_sent_at = now();
        $user->save();

        Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));

        return response()->json([
            'status' => 200,
            'msg' => 'OTP sent to your email',
            'user_id' => $user->id
        ]);
    }



    public function showResetPasswordPage($user_id)
    {
        return view('Authenticate.ResetPassword', compact('user_id'));
    }


    public function resetPassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'otp' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['status' => 404, 'msg' => 'User not found']);
        }

        if ((string)$user->otp !== trim($request->otp)) {
            return response()->json(['status' => 401, 'msg' => 'Invalid OTP']);
        }

        if ($user->otp_sent_at && $user->otp_sent_at->diffInMinutes(now()) > 10) {
            return response()->json(['status' => 403, 'msg' => 'OTP expired']);
        }


        $user->password = Hash::make($request->password);
        $user->otp = null;
        $user->otp_sent_at = null;
        $user->save();

        return response()->json([
            'status' => 200,
            'msg' => 'Password reset successful. You can now log in.'
        ]);
    }
}
