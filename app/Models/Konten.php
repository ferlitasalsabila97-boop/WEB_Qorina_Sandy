<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konten extends Model
{
    protected $table = 'konten';

    protected $primaryKey = 'id_konten';

    protected $fillable = ['slug', 'judul', 'isi', 'gambar', 'updated_by'];

    public static function ambil(string $slug, string $default = ''): string
    {
        return static::where('slug', $slug)->value('isi') ?? $default;
    }

    public static function nilai(string $slug, ?string $kolom = 'isi')
    {
        return static::where('slug', $slug)->value($kolom);
    }
}
