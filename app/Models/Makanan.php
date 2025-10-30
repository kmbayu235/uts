<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Makanan extends Model {
    use HasFactory;

    protected $fillable = ['nama', 'harga', 'kategori_id', 'supplier_id'];

    public function kategori() {
        return $this->belongsTo(Kategori::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }
}
