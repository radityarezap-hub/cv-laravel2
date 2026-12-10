<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PortfolioContent;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('email')) {
            return $this->redirectForCurrentRole($request);
        }

        return view('admin.login');
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('email')) {
            return $this->redirectForCurrentRole($request);
        }

        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'ends_with:@gmail.com', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.ends_with' => 'Gunakan alamat email @gmail.com.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $account = User::query()->where('email', $credentials['email'])->first();

        if ($account === null || ! Hash::check($credentials['password'], $account->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('email', $account->email);
        $request->session()->forget('role');

        return redirect()->route('role.select');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'ends_with:@gmail.com', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.ends_with' => 'Gunakan alamat email @gmail.com.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $account = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $request->session()->regenerate();
        $request->session()->put('email', $account->email);
        $request->session()->forget('role');

        return redirect()->route('role.select')
            ->with('success', 'Akun berhasil dibuat. Silakan pilih peran.');
    }

    public function showRoleSelection(Request $request): View
    {
        return view('auth.choose-role', [
            'account' => $request->attributes->get('account'),
        ]);
    }

    public function chooseRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,user'],
        ], [
            'role.required' => 'Silakan pilih peran.',
            'role.in' => 'Peran yang dipilih tidak valid.',
        ]);

        $request->session()->put('role', $validated['role']);

        return $validated['role'] === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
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

    public function editContent(): View
    {
        return view('admin.content.edit', [
            'profile' => PortfolioContent::getContent('profile'),
            'education' => PortfolioContent::getContent('education'),
            'experience' => PortfolioContent::getContent('experience'),
            'projects' => PortfolioContent::getContent('projects'),
        ]);
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'profile' => ['required', 'array'],
            'profile.name' => ['required', 'string', 'max:255'],
            'profile.headline' => ['required', 'string', 'max:255'],
            'profile.description' => ['required', 'string', 'max:5000'],
            'profile.status' => ['required', 'string', 'max:255'],
            'profile.email' => ['required', 'email', 'max:255'],
            'profile.phone' => ['required', 'string', 'max:255'],
            'profile.location' => ['required', 'string', 'max:255'],
            'education' => ['required', 'array', 'min:1'],
            'education.*.tahun' => ['required', 'string', 'max:100'],
            'education.*.institusi' => ['required', 'string', 'max:255'],
            'education.*.jurusan' => ['required', 'string', 'max:255'],
            'education.*.deskripsi' => ['required', 'string', 'max:2000'],
            'experience' => ['required', 'array', 'min:1'],
            'experience.*.tahun' => ['required', 'string', 'max:100'],
            'experience.*.posisi' => ['required', 'string', 'max:255'],
            'experience.*.organisasi' => ['required', 'string', 'max:255'],
            'experience.*.deskripsi' => ['required', 'string', 'max:2000'],
            'projects' => ['required', 'array', 'min:1'],
            'projects.*.judul' => ['required', 'string', 'max:255'],
            'projects.*.kategori' => ['required', 'string', 'max:255'],
            'projects.*.tahun' => ['required', 'integer', 'between:1900,2100'],
            'projects.*.deskripsi' => ['required', 'string', 'max:2000'],
        ]);

        foreach (['profile', 'education', 'experience', 'projects'] as $key) {
            PortfolioContent::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key]],
            );
        }

        return redirect()->route('admin.content.edit')
            ->with('success', 'Isi dashboard user berhasil diperbarui.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectForCurrentRole(Request $request): RedirectResponse
    {
        return match ($request->session()->get('role')) {
            'admin' => redirect()->route('admin.dashboard'),
            'user' => redirect()->route('dashboard'),
            default => redirect()->route('role.select'),
        };
    }
}
