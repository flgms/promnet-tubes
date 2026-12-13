<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class AkunController extends Controller
{
  public function formDaftar()
  {
    return view('akun', ['daftar' => true]);
  }
  public function formMasuk()
  {
    return view('akun', ['daftar' => false]);
  }
  public function daftar(Request $req)
  {
    $d = $req->validate(['name' => 'required|string|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8|confirmed']);
    $d['password'] = Hash::make($d['password']);
    Auth::login(User::create($d));
    $req->session()->regenerate();
    return redirect()->intended('/tiket-saya');
  }
  public function masuk(Request $req)
  {
    if (!Auth::attempt($req->validate(['email' => 'required|email', 'password' => 'required'])))
      return back()->withErrors('Email atau password salah.')->withInput();
    $req->session()->regenerate();
    return redirect()->intended('/tiket-saya');
  }
  public function keluar(Request $req)
  {
    Auth::logout();
    $req->session()->invalidate();
    $req->session()->regenerateToken();
    return redirect('/');
  }
}
