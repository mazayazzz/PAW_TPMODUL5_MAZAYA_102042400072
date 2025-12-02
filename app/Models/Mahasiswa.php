<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'fakultas',
        'foto_profil',
    ];

    protected function fotoProfil(): Attribute
    {
        return Attribute::make(
            // saat DB dibaca → jadi URL
            get: fn ($value) =>
                $value
                    ? asset('storage/' . $value)
                    : null,

            // saat insert/update → simpan path saja
            set: fn ($value) =>
                str_replace(asset('storage') . '/', '', $value)
        );
    }
}
