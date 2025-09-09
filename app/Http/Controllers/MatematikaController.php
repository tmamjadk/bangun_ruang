<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatematikaController extends Controller
{

    public function kubus()
    {
        return view('kubus');
    }
    public function storeKubus(Request $request)
    {
        $sisi = $request->sisi;

        $luas = $sisi * $sisi * $sisi * 6;
        $volume = $sisi * $sisi;
        return view('kubus', compact('luas', 'volume'));
    }
    public function balok()
    {
        return view('balok');
    }
    public function storeBalok(Request $request)
    {
        $angka1 = $request->panjang;
        $angka2 = $request->lebar;
        $angka3 = $request->tinggi;

        $luas = 2 * ($angka1 * $angka2 * $angka3);
        $volume = $angka1 * $angka2 * $angka3;
        return view('balok', compact('luas', 'volume'));
        // return view('balok', compact('volume'));
    }
    public function tabung()
    {
        return view('tabung');
    }
    public function storeTabung(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;

        $volume = 3.14 * $angka1 * ($angka1 * $angka2);
        $luas = 2 * 3.14 * $angka2 * ($angka1 * $angka2);
        return view('tabung', compact('volume', 'luas'));
    }

    public function Limas()
    {
        return view('limas');
    }
    public function storeLimas(Request $request)
    {
        $angka1 = $request->sisi;
        $angka2 = $request->tinggi;

        $luas = 2 * ($angka1 * $angka2);
        $volume = 2 * ($angka1 * $angka2);
        $jumlah = 2 * ($angka1 * $angka2);
        return view('limas', compact('luas', 'volume'));
    }
    public function Bola()
    {
        return view('bola');
    }
    public function storeBola(Request $request)
    {
        $angka1 = $request->angka1;

        $volume = (4 / 3) * 3.14 * $angka1 * $angka1 * $angka1;
        $luas   = 4 * 3.14 * $angka1 * $angka1;
        return view('bola', compact('volume', 'luas'));
    }
}
