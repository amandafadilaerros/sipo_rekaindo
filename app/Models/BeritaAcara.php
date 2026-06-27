<?php

namespace App\Models;

use App\Http\Resources\UndanganResource;
use App\Http\Controllers\CetakPDFController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class BeritaAcara extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita_acara';

    protected $primaryKey = 'id_berita_acara';

    public $timestamps = true;

    protected $fillable = [
        'judul',
        'tujuan',
        'tujuan_string',
        'isi_berita_acara',
        'tgl_dibuat',
        'waktu_mulai',
        'waktu_selesai',
        'tgl_disahkan',
        'status',
        'nomor_berita_acara',
        'nama_bertandatangan',
        'kode',
        'kode_bagian',
        'seri_surat',
        'pembuat',
        'catatan',
        'feedback',
        'lampiran',
    ];

    protected $casts = [
        'tgl_dibuat' => 'datetime',
        'tgl_disahkan' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function kirimDocument()
    {
        return $this->hasMany(
            Kirim_Document::class,
            'id_document',
            'id_berita_acara'
        )->where('jenis_document', 'berita_acara');
    }

    public function arsip()
    {
        return $this->morphMany(Arsip::class, 'document');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'pembuat');
    }
}
