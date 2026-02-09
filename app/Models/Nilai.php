<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $fillable = ['mapel_id','siswa_id','guru_id','nilai'];

    public function siswa() {
        return $this->belongsTo(User::class,'siswa_id');
    }

    public function mapel() {
        return $this->belongsTo(Mapel::class,'mapel_id');
    }
}
