<?php

namespace App\Http\Controllers;

use App\Models\Dessert;

class HomeController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        $desserts = Dessert::latest()->take(3)->get();

        return view('home', compact('desserts'));
    }

    // Halaman Menu Dessert
   public function menu()
{
    $desserts = Dessert::latest()->paginate(6);

    return view('menu', compact('desserts'));
}

    // Halaman Tentang Kami
    public function about()
    {
        return view('tentang');
    }

    // Halaman Detail Dessert
    public function show($id)
    {
        $dessert = Dessert::findOrFail($id);

        return view('detail', compact('dessert'));
    }
}