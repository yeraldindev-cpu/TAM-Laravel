<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TestAuthController extends Controller
{
    public function quickLogin()
    {
        $user = User::find(1);
        if ($user) {
            Auth::login($user);
            return redirect('/comparador')->with('success', 'Logged in as ' . $user->email);
        }
        return redirect('/login')->with('error', 'User not found');
    }
}
