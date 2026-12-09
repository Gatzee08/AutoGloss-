<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Support\Facades\Config;

class Week13Controller extends Controller
{
    /**
     * Halaman Interaktif Materi Week 13: CORS & API Integration
     * Menampilkan konfigurasi CORS aktif, Fetch API & JWT playground,
     * serta live CRUD Program API (GET, POST, PUT, DELETE, FormData).
     */
    public function index()
    {
        $corsConfig = Config::get('cors');
        $totalPrograms = Program::count();

        return view('week13-integration', compact('corsConfig', 'totalPrograms'));
    }
}
