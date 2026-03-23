<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use NotificationChannels\WebPush\HasPushSubscriptions;

class User extends Authenticatable
{
    use Notifiable, HasPushSubscriptions;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = true;

    protected $fillable = [
        'nis', 
        'username',
        'email',
        'password',
        'role',
        'foto',
    ];

    protected $hidden = ['password'];

    // Relasi ke Guru (1 user bisa punya 1 profile guru)
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id', 'id_user');
    }

    // Relasi ke Siswa (1 user bisa punya 1 profile siswa)
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'nis', 'nis');
    }
}