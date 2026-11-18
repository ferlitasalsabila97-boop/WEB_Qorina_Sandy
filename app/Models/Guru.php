<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $primaryKey = 'id_guru';

    protected $fillable = ['nama', 'jabatan', 'foto', 'urutan', 'tampil'];

    protected function casts(): array
    {
        return ['tampil' => 'boolean'];
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
