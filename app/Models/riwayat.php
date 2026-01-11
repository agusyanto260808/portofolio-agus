<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;  
use Illuminate\Support\Facades\App;

class riwayat extends Model
{
    use HasFactory;
    protected $table = 'riwayat';
    protected $fillable = [
        'judul',
        'tipe',
        'tanggal_mulai',
        'tanggal_akhir',
        'info1',
        'info2',
        'info3',
        'isi',
    ];

    protected $appends = ['tanggal_mulai_indo', 'tanggal_akhir_indo'];  
    public function getTanggalMulaiIndoAttribute()
    {
        return \Carbon\Carbon::parse($this->attributes['tanggal_mulai'])->locale('id')->isoFormat('D MMMM Y');
    }
    public function getTanggalAkhirIndoAttribute()
    {
        if ($this->attributes['tanggal_akhir']) {
            return \Carbon\Carbon::parse($this->attributes['tanggal_akhir'])->locale('id')->isoFormat('D MMMM Y');
        } else {
            return 'Present';
        }
    }

}
