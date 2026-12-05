<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Biodata extends Model
{
    public const PRODI = [
        'TI' => 'D3 Teknik Informatika',
        'SI' => 'D3 Sistem Informasi',
        'MI' => 'D3 Manajemen Informatika',
    ];

    protected $fillable = [
        'user_id', 'nim', 'nama_lengkap', 'program_studi',
        'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'alamat', 'foto',
    ];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function getProdiLabelAttribute(): string
    {
        return self::PRODI[$this->program_studi] ?? $this->program_studi;
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->nama_lengkap))->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
