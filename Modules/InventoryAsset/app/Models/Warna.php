<?php

namespace Modules\InventoryAsset\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\InventoryAsset\Database\Factories\WarnaFactory;

class Warna extends Model
{
    use HasFactory;
    protected $table='warna';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'kode_warna',
        'nama_warna',
        'hex',
    ];
    
    // protected static function newFactory(): WarnaFactory
    // {
    //     // return WarnaFactory::new();
    // }
}
