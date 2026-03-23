<?php

namespace App\Models;
use App\Models\Guru; 

use Illuminate\Database\Eloquent\Model;

class Dispen extends Model
{
    protected $table = 'dispen';
    protected $primaryKey = 'id_dispen';

    protected $fillable = [
        'tipe',
        'kelas_kelompok',
        'email',
        'no_hp',
        'id_guru',
        'gurpi',
        'alasan',
        'status',
        'approved_by_admin',
        'approved_by_guru',
        'admin_action',
        'guru_action',
        'rejection_reason'
    ];

    // 🔹 Relasi ke detail siswa
    public function detail()
    {
        return $this->hasMany(DispenDetail::class, 'id_dispen', 'id_dispen');
    }

    // 🔹 Admin yang approve
    public function adminApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_admin', 'id_user');
    }

    // 🔹 Guru yang approve
    public function guruApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_guru', 'id_user');
    }

    // 🔹 Guru piket
    public function guruPiket()
    {
        // Ambil guru yang ID-nya sesuai kolom gurpi, tapi pastikan dia punya role piket
        return $this->belongsTo(Guru::class, 'gurpi', 'id')
                    ->whereJsonContains('roles', 'piket');
    }
    // 🔹 Guru pengajar yang dipilih di form
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id');
        // id_guru = kolom di tabel dispen
        // id = primary key tabel guru
    }
}