<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auht;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function CallbackGoogle()
    {
        try {
            $google_user = Socialite::driver('google')->user();

            $user = User::where('google_id', $google_user->getId())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $google_user->getName(),
                    'email' => $google_user->getEmail(),
                    'google_id' => $google_user->getId(),
                    'password' => bcrypt('google-login')
                ]);
            }

        Auth::login($user);
        return redirect()->intended('dashboard');
        } catch (Throwable $th) {
            dd('Something went wrong!' . $th->getMessage());
        }
    }
}
