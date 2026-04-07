<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'nis',
        'kelas',
    ];

    public function inputAspirasi(): HasMany
    {
        return $this->hasMany(InputAspirasi::class, 'nis', 'nis');
    }
}
