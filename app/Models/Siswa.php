<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    //
    protected $table = 'siswa';
    protected $fillable = ['nis', 'user_id', 'nama', 'kelas', 'alamat'];
    
    // Relasi: Satu data siswa dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relasi: Satu siswa memiliki banyak nilai
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}

