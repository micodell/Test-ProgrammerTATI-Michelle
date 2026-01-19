<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FunctionsController extends Controller
{
    public function index()
    {
        return view('kinerja');
    }

    public function cekKinerja(Request $request)
    {
        $hasil_kerja = strtolower($request->input('hasil_kerja'));
        $perilaku = strtolower($request->input('perilaku'));
        $predikat = "Input tidak valid";

        // $matrix[$perilaku][$hasil_kerja]
        $matrix = [
            'dibawah ekspektasi' => [
                'dibawah ekspektasi' => 'Sangat Kurang',
                'sesuai ekspektasi' => 'Kurang/misconduct',
                'diatas ekspektasi' => 'Kurang/misconduct'
            ],
            'sesuai ekspektasi' => [
                'dibawah ekspektasi' => 'Butuh perbaikan',
                'sesuai ekspektasi' => 'Baik',
                'diatas ekspektasi' => 'Baik'
            ],
            'diatas ekspektasi' => [
                'dibawah ekspektasi' => 'Butuh perbaikan',
                'sesuai ekspektasi' => 'Baik',
                'diatas ekspektasi' => 'Sangat Baik'
            ]
        ];

        if (isset($matrix[$perilaku][$hasil_kerja])) {
            $predikat = $matrix[$perilaku][$hasil_kerja];
        }

        return back()->with('hasil_predikat', [$predikat, $perilaku, $hasil_kerja]);
    }

    public function tools(Request $request)
    {
        $result = null;
        $n = $request->input('n');

        if ($n) {
            $result = $this->helloworld($n);
        }

        return view('tools', compact('result', 'n'));
    }

    public function helloworld($n)
    {
        $output = [];
        for ($i = 1; $i <= $n; $i++) {
            $str = "";
            if ($i % 4 == 0) $str .= "hello";
            if ($i % 5 == 0) $str .= "world";
            $output[] = $str ?: $i;
        }
        return implode(" ", $output);
    }
}
