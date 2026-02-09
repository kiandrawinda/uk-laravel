<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengampu extends Model
{
    use HasFactory;

    protected $fillable = ['mapel_id','guru_id'];

    // relasi
    public function mapel() {
        return $this->belongsTo(Mapel::class);
    }

    public function guru() {
        return $this->belongsTo(User::class,'guru_id');
    }
}
