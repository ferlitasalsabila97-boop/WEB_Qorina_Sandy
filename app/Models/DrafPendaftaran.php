<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrafPendaftaran extends Model
{
    protected $table = 'draf_pendaftaran';

    protected $primaryKey = 'id_draf';

    protected $fillable = ['id_user', 'langkah', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array', 'langkah' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
