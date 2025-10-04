<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama', 'jabatan', 'gaji', 'alamat', 'tanggal_masuk', 'jobdesk', 'foto'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}