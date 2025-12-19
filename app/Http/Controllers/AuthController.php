<?php
namespace App\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends BaseController
{

    //--------------- Function Login ----------------\\

    public function getAccessToken(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $credentials = request(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $userStatus = Auth::User()->statut;
            if ($userStatus === 0) {
                return response()->json([
                    'message' => 'This user not active',
                    'status' => 'NotActive',
                ]);
            }

        } else {
            return response()->json([
                'message' => 'Incorrect Login',
                'status' => false,
            ]);
        }

        $user = auth()->user();
        $tokenResult = $user->createToken('Access Token');
        $token = $tokenResult->token;
        $this->setCookie('elitebook_token', $tokenResult->accessToken);
        $settings = Setting::first();
        $expirationDate = Carbon::parse($settings->expiration_date);
        $expired=false;
        if (Carbon::now()->greaterThan($expirationDate)) {
            $expired=true;
        }
        return response()->json([
            'elitebook_token' => $tokenResult->accessToken,
            'username' => Auth::User()->username,
            'status' => true,
            'expired' => $expired,
        ]);
    }

    //--------------- Function Logout ----------------\\

    public function logout()
    {
        if (Auth::check()) {
            $user = Auth::user()->token();
            $user->revoke();
            $this->destroyCookie('elitebook_token');
            return response()->json('success');
        }

    }

}
