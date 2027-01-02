<?php

namespace App\Website\Http\Controllers\Auth;

use App\Website\Http\Controllers\Controller;
use App\Website\Models\Member;
use App\Website\Services\NimbusSmsService;
use App\Website\Support\OtpCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ForgotPasswordController extends Controller
{
    protected $smsService;

    public function __construct(NimbusSmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Show forgot password page
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send OTP
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile_number' => [
                'required',
                'digits:10',
                'regex:/^[6-9][0-9]{9}$/',
            ],
        ], [
            'mobile_number.required' => 'Please enter your mobile number.',
            'mobile_number.digits' => 'Mobile number must be 10 digits.',
            'mobile_number.regex' => 'Please enter a valid mobile number.',
        ]);

        $mobile = $request->mobile_number;

        /*
        |--------------------------------------------------------------------------
        | Check member
        |--------------------------------------------------------------------------
        */

        $member = Member::where(
            'mobile_number',
            $mobile
        )->first();

        if (! $member) {

            return response()->json([
                'message' => 'No account found with this mobile number.',
            ], 422);
        }

        // A new code always cancels an earlier verification.
        Session::forget(['forgot_password_mobile', 'forgot_password_otp_verified']);

        $otp = OtpCodes::issue('password', $mobile);

        $smsResponse =
            $this->smsService->sendOtp(
                $mobile,
                $otp
            );
        // dd($smsResponse);

        if (! $smsResponse['success']) {

            return response()->json([
                'message' => 'Unable to send OTP. Please try again.',
            ], 500);
        }

        return response()->json([

            'success' => true,

            'message' => 'OTP sent successfully.',

        ]);
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4',
        ]);

        Session::put('forgot_password_mobile', OtpCodes::verify('password', $request->otp));
        Session::put(
            'forgot_password_otp_verified',
            true
        );

        return response()->json([

            'success' => true,

            'message' => 'OTP verified successfully.',

        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],

        ], [

            'password.required' => 'Please enter a new password.',

            'password.min' => 'Password must be at least 8 characters.',

            'password.confirmed' => 'Passwords do not match.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Make sure OTP was verified
        |--------------------------------------------------------------------------
        */

        if (
            Session::get(
                'forgot_password_otp_verified'
            ) !== true
        ) {

            return response()->json([
                'message' => 'Please verify the OTP first.',
            ], 403);
        }

        $mobile =
            Session::get('forgot_password_mobile');

        if (! $mobile) {

            return response()->json([
                'message' => 'Password reset session expired.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Find member
        |--------------------------------------------------------------------------
        */

        $member = Member::where(
            'mobile_number',
            $mobile
        )->first();

        if (! $member) {

            return response()->json([
                'message' => 'Account not found.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Update password
        |--------------------------------------------------------------------------
        */

        $member->password = $request->password;

        $member->save();

        /*
        |--------------------------------------------------------------------------
        | Clear reset session
        |--------------------------------------------------------------------------
        */

        Session::forget([
            'forgot_password_mobile',
            'forgot_password_otp_verified',
        ]);

        return response()->json([

            'success' => true,

            'message' => 'Password reset successfully.',

            'redirect' => route('login-form'),

        ]);
    }
}
