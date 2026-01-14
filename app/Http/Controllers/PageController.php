<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function dashboard() { return view('pages.dashboard'); }
    public function suhu() { return view('pages.suhu'); }
    public function cahaya() { return view('pages.cahaya'); }
    public function kelembapan() { return view('pages.kelembapan'); }
    public function pompa() { return view('pages.pompa'); }
}
