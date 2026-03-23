<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Dispen;
use App\Models\Perizinan;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index()
{
    $user = Auth::user();
    $today = Carbon::today();

    if ($user->role == 'admin') {
        // statistik umum
        $jumlah_dispen = Dispen::count();
        $dispen_hari_ini = Dispen::whereDate('created_at', $today)->count();
        $jumlah_perizinan = Perizinan::count();
        $izin_hari_ini = Perizinan::whereDate('created_at', $today)->count();
        $jumlah_siswa = Siswa::count();
        $jumlah_guru = Guru::count();
        $recent_dispen = Dispen::latest()->limit(5)->get();

        // chart
        $bulan = [];
        $dataDispen = [];
        $dataSakit = [];
        $dataIzin = [];
        $dataTerlambat = [];

        for ($i = 0; $i < 12; $i++) {
            $month = Carbon::now()->subMonths(11 - $i)->month;
            $bulan[] = Carbon::now()->subMonths(11 - $i)->format('M');
            $dataDispen[] = Dispen::whereMonth('created_at', $month)->count();
            $dataSakit[] = Perizinan::whereMonth('created_at', $month)
                                    ->where('jenis','sakit')->count();
            $dataIzin[] = Perizinan::whereMonth('created_at', $month)
                                    ->where('jenis','izin')->count();
            $dataTerlambat[] = Perizinan::whereMonth('created_at', $month)
                                    ->where('jenis','terlambat')->count();
        }

        return view('admin.dashboard', compact(
            'user','jumlah_dispen','dispen_hari_ini',
            'jumlah_perizinan','izin_hari_ini',
            'jumlah_siswa','jumlah_guru','recent_dispen',
            'bulan','dataDispen','dataSakit','dataIzin','dataTerlambat'
        ));
    } 
    elseif ($user->role == 'guru') {
        $roles = optional($user->guru)->roles ?? [];
        $guruUserId = optional($user->guru)->id;

        $jumlah_dispen = Dispen::where('id_guru', $guruUserId)->count();
        $jumlah_terbaru = Dispen::where('id_guru', $guruUserId)
                                 ->whereDate('created_at', $today)
                                 ->count();

        // Pilih view sesuai role
        if (in_array('pengajar', $roles) && !in_array('walikelas', $roles)) {
            return view('dashboard.guru', compact('user','jumlah_dispen','jumlah_terbaru'));
        } elseif (in_array('walikelas', $roles)) {
            // chart bulanan
            $bulan = $dataDispen = $dataSakit = $dataIzin = [];
            for ($i=0;$i<12;$i++){
                $month = Carbon::now()->subMonths(11 - $i)->month;
                $bulan[] = Carbon::now()->subMonths(11 - $i)->format('M');
                $dataDispen[] = Dispen::where('id_guru',$guruUserId)->whereMonth('created_at',$month)->count();
                $dataSakit[] = Perizinan::whereMonth('created_at',$month)->where('jenis','sakit')->count();
                $dataIzin[] = Perizinan::whereMonth('created_at',$month)->where('jenis','izin')->count();
            }
            $jumlah_perizinan = Perizinan::count();
            $izin_hari_ini = Perizinan::whereDate('created_at',$today)->count();

            return view('dashboard.walikelas', compact(
                'user','jumlah_dispen','jumlah_terbaru',
                'jumlah_perizinan','izin_hari_ini',
                'bulan','dataDispen','dataSakit','dataIzin'
            ));
        } else {
            return view('dashboard.guru', [
                'user'=>$user,
                'jumlah_dispen'=>0,
                'jumlah_terbaru'=>0
            ]);
        }
    }
    elseif ($user->role == 'siswa') {
        return redirect('/siswa/dashboard');
    }
    else {
        abort(403);
    }
}

    public function dashboardSiswa()
    {
        $user = Auth::user();

        // proteksi jika bukan siswa
        if ($user->role != 'siswa') {
            abort(403);
        }

        $jumlah_dispen = Dispen::whereHas('detail', function ($q) use ($user) {
            $q->where('nis', $user->nis);
        })->count();

        $jumlah_izin = Perizinan::where('nis', $user->nis)->count();

        $riwayat = Dispen::whereHas('detail', function ($q) use ($user) {
            $q->where('nis', $user->nis);
        })
        ->latest()
        ->limit(5)
        ->get();

        return view('siswa.dashboard', compact(
            'jumlah_dispen',
            'jumlah_izin',
            'riwayat'
        ));
    }
}