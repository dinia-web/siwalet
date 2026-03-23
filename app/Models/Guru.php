<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    public $timestamps = true;

    protected $fillable = [
        'nama',
        'nip',
        'roles',
        'user_id'
    ];

    protected $casts = [
        'roles' => 'array'
    ];

    // Relasi ke user (foreign key user_id)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    // Helper cek role
    public function hasRole($role)
    {
        return in_array($role, $this->roles ?? []);
    }
}