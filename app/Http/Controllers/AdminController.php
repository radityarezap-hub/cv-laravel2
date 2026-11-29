<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('admin.username')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $admin = DB::table('admin')->where('username', $credentials['username'])->first();
        $storedPassword = $admin === null ? '' : (string) $admin->password;
        $passwordMatches = $admin !== null && (
            password_verify($credentials['password'], $storedPassword)
            || hash_equals($storedPassword, $credentials['password'])
        );

        if (! $passwordMatches) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('admin.username', $admin->username);

        return redirect()->route('admin.dashboard');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'skills' => Skill::query()->orderByDesc('id')->get(),
            'messages' => ContactMessage::query()->orderByDesc('id')->get(),
        ]);
    }

    public function messages(): View
    {
        return view('admin.messages', [
            'messages' => ContactMessage::query()->orderByDesc('id')->get(),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
