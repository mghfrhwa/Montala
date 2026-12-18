<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mandor extends Model
{
    use HasFactory;

    protected $table = 'mandor';
    protected $primaryKey = 'id_mandor';
    public $timestamps = false; // migration cuma punya created_at (useCurrent), tanpa updated_at

    protected $fillable = [
        'id_rph', 'nama_mandor', 'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function rph(): BelongsTo
    {
        return $this->belongsTo(Rph::class, 'id_rph', 'id_rph');
    }

    public function realisasi(): HasMany
    {
        return $this->hasMany(Realisasi::class, 'id_mandor', 'id_mandor');
    }
}