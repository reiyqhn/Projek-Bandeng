<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dikirim extends Model
{
    protected $table = 'dikirim';
    protected $primaryKey = 'no_pengiriman';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'no_pengiriman',
        'no_faktur',
        'id_karyawan',
        'alamat_pengiriman',
        'wilayah',
        'bukti_pengiriman',
        'status_pengiriman',
    ];

    public static function tarifOngkirWilayah(): array
    {
        return [
            'Temanggung / Parakan / Bulu'            => 7000,
            'Kedu / Kranggan / Tlogomulyo'           => 10000,
            'Ngadirejo / Selopampang / Pringsurat' => 15000,
            'Candiroto / Kaloran / Jumo'           => 18000,
            'Tretep / Bejen / Gemawang / Wonoboyo' => 25000,
            'Luar Kab. Temanggung via J&T'         => 35000,
        ];
    }

    public static function daftarWilayah(): array
    {
        return array_keys(static::tarifOngkirWilayah());
    }

    public static function ongkirDariWilayah(?string $wilayah): int
    {
        if (empty($wilayah)) {
            return 0;
        }

        $bersih = trim((string) preg_replace('/\s*\(Rp\s*[\d\.,]+\)/i', '', $wilayah));
        $tarif = static::tarifOngkirWilayah();

        foreach ($tarif as $nama => $nominal) {
            if (strcasecmp($nama, $bersih) === 0) {
                return (int) $nominal;
            }
        }

        return 0;
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaction::class, 'no_faktur', 'no_faktur');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}