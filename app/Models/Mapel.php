<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    // app/Models/Mapel.php
protected $table = 'mapel';
protected $fillable = ['nama_mapel', 'guru_id'];

// Relasi: Satu mapel diajar oleh satu guru (user)
public function guru()
{
    return $this->belongsTo(User::class, 'guru_id');
}

// Relasi: Satu mapel memiliki banyak data nilai
public function nilai()
{
    return $this->hasMany(Nilai::class);
}
}
