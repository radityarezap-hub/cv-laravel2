<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function create(): View
    {
        return view('admin.skills.form', ['skill' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_skill' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'integer', 'between:0,100'],
        ]);

        Skill::query()->create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $data = $request->validate([
            'nama_skill' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'integer', 'between:0,100'],
        ]);

        $skill->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Skill berhasil dihapus.');
    }
}
