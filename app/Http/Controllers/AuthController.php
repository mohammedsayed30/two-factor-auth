<?php
// namespace App\Http\Controllers;

// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;

// class AuthController extends Controller
// {
//     public function showRegister()
//     {
//         return view('auth.register');
//     }

//     public function register(Request $request)
//     {
//         $request->validate([
//             'name' => 'required',
//             'email' => 'required|email|unique:users',
//             'password' => 'required|min:6|confirmed',
//         ]);

//         User::create([
//             'name' => $request->name,
//             'email' => $request->email,
//             'password' => Hash::make($request->password),
//         ]);

//         return redirect('/login')->with('success', 'Account created');
//     }

//     public function showLogin()
//     {
//         return view('auth.login');
//     }

//     public function login(Request $request)
//     {
//         if (! Auth::attempt($request->only('email', 'password'))) {
//             return back()->withErrors(['email' => 'Invalid credentials']);
//         }

//         $user = Auth::user();

//         if ($user->google2fa_enabled) {
//             session(['2fa:user:id' => $user->id]);
//             Auth::logout();
//             return redirect('/2fa');
//         }

//         return redirect('/dashboard');
//     }

//     public function logout()
//     {
//         Auth::logout();
//         return redirect('/login');
//     }
// }
