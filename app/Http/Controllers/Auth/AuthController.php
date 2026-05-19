<?php

namespace App\Http\Controllers\Auth;

// ဒီစာကြောင်းက အရေးကြီးဆုံးပဲ! ဒါမှ အပြင်က Controller ကို လှမ်းမြင်ရမှာ
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login page ကို ပြပေးမယ်
    public function showLogin() {
        return view('login');
    }

    // Register page ကို ပြပေးမယ်
    public function showRegister() {
        return view('register');
    }

    // အကောင့်အသစ် လုပ်ပေးမယ်
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registration complete. Please login!');
    }

    // အကောင့်ထဲ ဝင်မယ်
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard'); // Dashboard ဆီ ပို့ပေးမယ်
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    // အကောင့်ထဲက ထွက်မယ်
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}