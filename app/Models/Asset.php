<?php

namespace App\Models;

use App\Enums\KondisiAset;
use Database\Factories\AssetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    /** @use HasFactory<AssetFactory> */
    use HasFactory;

    protected $fillable = [
        'kib_category_id', 'unit_id', 'kode_barang', 'nup', 'nama_barang',
        'tahun_perolehan', 'nilai_perolehan', 'asal_usul', 'kondisi',
        'status', 'atribut',
    ];

    protected function casts(): array
    {
        return [
            'atribut' => 'array',
            'nilai_perolehan' => 'decimal:2',
            'kondisi' => KondisiAset::class,
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function kibCategory(): BelongsTo
    {
        return $this->belongsTo(KibCategory::class);
    }
}