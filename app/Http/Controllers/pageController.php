<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portofolio; 

class PageController extends Controller
{
    function index() {

        $hero = [
            'title' => "Selamat datang di website kami",
            'subtitle' => "Halaman ini adalah halaman utama Website Perusahaan"
        ];

        $about = [
            'intro' => "Kami adalah platform yang berkomitmen untuk memberikan solusi digital...",
            'visi' => [
                "Menjadi profesional yang terus berkembang.",
                "Menjadi pribadi yang unggul dan berkomitmen terhadap kualitas."
            ],
            'value' => [
                "Integritas",
                "Profesionalisme",
                "Komitmen terhadap Kualitas",
                "Kemauan untuk Terus Belajar",
                "Kerja Sama dan Komunikasi"
            ]
        ];

        $services = Service::allDummy();
        $portofolio = Portofolio::allDummy();

        return view('index', compact('hero', 'about', 'services', 'portofolio'));
    }
     
  function project_show($slug) {

    $project = collect(Portofolio::allDummy())
                ->firstWhere('slug', $slug);

    abort_if(!$project, 404);

    return view('project_show', compact('project'));
}
    function login() {
        return view('login');
    }

    function data() {
        return view('data');
    }
}