<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $projects = [
            [
                'judul' => 'Jaka Berek Visual Novel Game',
                'kategori' => 'Game Development',
                'tahun' => 2026,
                'deskripsi' => "Interactive visual novel game developed using Ren'Py engine with custom UI screens, Python logic, and branching narrative paths.",
            ],
            [
                'judul' => 'Kreatica',
                'kategori' => 'Animation',
                'tahun' => 2026,
                'deskripsi' => 'Animation of the Kratica app as a financial record-keeping tool for artisans.',
            ],
            [
                'judul' => 'DTMK Recycle Art Exhibition',
                'kategori' => 'Visual Event Layout',
                'tahun' => 2026,
                'deskripsi' => 'Exhibition concept planning, flowcharts, and promotional layout design for PENS recycled art showcase.',
            ],
            [
                'judul' => '2D Game Asset',
                'kategori' => 'Illustration',
                'tahun' => 2025,
                'deskripsi' => '2D game assets, ranging from character sheets, environments, and weapons to other elements.',
            ],
        ];

        usort($projects, fn (array $first, array $second): int => $second['tahun'] <=> $first['tahun']);

        $category = $request->query('kategori');
        $category = is_string($category) ? trim($category) : '';
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $name = $request->query('nama');
        $name = is_string($name) && trim($name) !== '' ? trim($name) : 'Raditya Reza Pratama';

        $filteredProjects = array_values(array_filter($projects, function (array $project) use ($category, $search): bool {
            $matchesCategory = $category === '' || strcasecmp($project['kategori'], $category) === 0;
            $matchesSearch = $search === ''
                || stripos($project['judul'], $search) !== false
                || stripos($project['deskripsi'], $search) !== false;

            return $matchesCategory && $matchesSearch;
        }));

        $education = [
            [
                'tahun' => '2025 - Present',
                'institusi' => 'Politeknik Elektronika Negeri Surabaya (PENS)',
                'jurusan' => 'Bachelor of Applied Science in Multimedia Engineering Technology',
                'deskripsi' => 'Focusing on multimedia programming, visual identity, UI/UX design, and creative communication.',
            ],
            [
                'tahun' => '2022 - 2025',
                'institusi' => 'MAN 1 Mojokerto',
                'jurusan' => 'Natural Sciences Major',
                'deskripsi' => 'Developed analytical thinking skills and actively participated in student leadership organizations.',
            ],
        ];

        $experience = [
            [
                'tahun' => '2026',
                'posisi' => 'Medfo BSO TRM',
                'organisasi' => 'Media & Information',
                'deskripsi' => 'Responsible for creating visual assets, publication designs, and social media content for the organization.',
            ],
            [
                'tahun' => '2026',
                'posisi' => 'Vice Coordinator of Logistics Division',
                'organisasi' => 'Community Service Hima MMB',
                'deskripsi' => 'Coordinated logistics planning and allocation, as well as operational technical requirements for the event.',
            ],
            [
                'tahun' => '2026',
                'posisi' => 'Medfo TRM GOES TO SCHOOL (TGTS)',
                'organisasi' => 'Media & Publication Team',
                'deskripsi' => 'Designed visual promotional concepts and documentation for campus outreach programs to schools.',
            ],
            [
                'tahun' => '2023 - 2024',
                'posisi' => 'Extracurricular President',
                'organisasi' => 'MAN 1 Mojokerto',
                'deskripsi' => 'Led extracurricular work programs, facilitated member talent development, and managed team operations.',
            ],
        ];

        return view('portfolio.index', [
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
            return redirect()->to(route('home').'#contact')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        ContactMessage::query()->create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'pesan' => "Subjek: {$data['subjek']}\n\nPesan:\n{$data['pesan']}",
        ]);

        return redirect()->to(route('home').'#contact')
            ->with('success', 'Terima kasih, '.$data['nama'].'! Pesan Anda telah tersimpan.');
    }
}
