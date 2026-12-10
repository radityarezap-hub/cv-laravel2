<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PortfolioContent;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $profile = PortfolioContent::getContent('profile');
        $education = PortfolioContent::getContent('education');
        $experience = PortfolioContent::getContent('experience');
        $projects = PortfolioContent::getContent('projects');

        usort($projects, fn (array $first, array $second): int => $second['tahun'] <=> $first['tahun']);

        $category = $request->query('kategori');
        $category = is_string($category) ? trim($category) : '';
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $name = $request->query('nama');
        $name = is_string($name) && trim($name) !== '' ? trim($name) : $profile['name'];

        $filteredProjects = array_values(array_filter($projects, function (array $project) use ($category, $search): bool {
            $matchesCategory = $category === '' || strcasecmp($project['kategori'], $category) === 0;
            $matchesSearch = $search === ''
                || stripos($project['judul'], $search) !== false
                || stripos($project['deskripsi'], $search) !== false;

            return $matchesCategory && $matchesSearch;
        }));

        return view('portfolio.index', [
            'profile' => $profile,
            'name' => $name,
            'education' => $education,
            'experience' => $experience,
            'skills' => Skill::query()->orderByDesc('id')->get(),
            'projects' => $filteredProjects,
            'search' => $search,
            'category' => $category,
            'categories' => array_values(array_unique(array_column($projects, 'kategori'))),
        ]);
    }

    public function contact(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subjek' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string', 'max:10000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'pesan.required' => 'Pesan tidak boleh kosong.',
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('dashboard').'#contact')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        ContactMessage::query()->create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'pesan' => "Subjek: {$data['subjek']}\n\nPesan:\n{$data['pesan']}",
        ]);

        return redirect()->to(route('dashboard').'#contact')
            ->with('success', 'Terima kasih, '.$data['nama'].'! Pesan Anda telah tersimpan.');
    }
}
