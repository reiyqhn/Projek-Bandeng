<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\Dikirim;

class KaryawanController extends Controller
{
    public function beranda()
    {
        $totalTugas  = Dikirim::count();
        $dalamProses = Dikirim::whereIn('status_pengiriman', ['Diproses', 'Di Perjalanan', 'Sedang Dikirim', 'Dikirim'])->count();
        $selesai     = Dikirim::whereIn('status_pengiriman', ['Terkirim', 'Selesai'])->count();

        $pengiriman = Dikirim::with(['transaksi.customer'])
            ->orderByRaw("CASE WHEN status_pengiriman IN ('Terkirim', 'Selesai') THEN 1 ELSE 0 END ASC")
            ->orderByDesc('no_pengiriman')
            ->take(5)
            ->get();

        $daftarWilayah = Dikirim::daftarWilayah();

        return view('karyawan.beranda', compact('totalTugas', 'dalamProses', 'selesai', 'pengiriman', 'daftarWilayah'));
    }

    public function konfirmasi(Request $request)
    {
        $query = Dikirim::with(['transaksi.customer'])
            ->whereIn('status_pengiriman', ['Diproses', 'Di Perjalanan', 'Sedang Dikirim', 'Dikirim']);

        if ($request->filled('nomor')) {
            $query->where('no_pengiriman', 'like', '%' . $request->nomor . '%');
        }

        if ($request->filled('wilayah') && $request->wilayah !== 'Semua Wilayah') {
            $this->terapkanFilterWilayah($query, $request->wilayah);
        }

        $pengiriman = $query->orderByDesc('no_pengiriman')->get();
        $daftarWilayah = Dikirim::daftarWilayah();

        return view('karyawan.konfirmasi', compact('pengiriman', 'daftarWilayah'));
    }

    public function ubahStatus(Request $request, $no_pengiriman)
    {
        $request->validate([
            'status_pengiriman' => 'required|in:Diproses,Di Perjalanan',
        ]);

        $paket = Dikirim::where('no_pengiriman', $no_pengiriman)->firstOrFail();
        $paket->status_pengiriman = $request->status_pengiriman;
        $paket->save();

        return redirect()->back()->with(
            'success',
            'Status paket #' . $no_pengiriman . ' berhasil diperbarui menjadi ' . $request->status_pengiriman . '.'
        );
    }

    public function uploadBukti(Request $request, $no_pengiriman)
    {
        $request->validate([
            'bukti_pengiriman' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $paket = Dikirim::where('no_pengiriman', $no_pengiriman)->firstOrFail();

        if ($paket->bukti_pengiriman && Storage::disk('public')->exists($paket->bukti_pengiriman)) {
            Storage::disk('public')->delete($paket->bukti_pengiriman);
        }

        $path = $request->file('bukti_pengiriman')->store('bukti-pengiriman', 'public');

        $paket->bukti_pengiriman = $path;
        $paket->save();

        return redirect()->back()->with(
            'success',
            'Bukti pengiriman untuk paket #' . $no_pengiriman . ' berhasil disimpan! Silakan klik Selesai Dikirim untuk menyelesaikan paket.'
        );
    }

    public function prosesSelesai($no_pengiriman)
    {
        $paket = Dikirim::where('no_pengiriman', $no_pengiriman)->firstOrFail();

        if (empty($paket->bukti_pengiriman)) {
            return redirect()->back()->with(
                'error',
                'Paket #' . $no_pengiriman . ' belum memiliki bukti pengiriman! Upload bukti terlebih dahulu sebelum konfirmasi selesai.'
            );
        }

        $paket->status_pengiriman = 'Terkirim';
        $paket->save();

        return redirect()->back()->with('success', 'Paket ' . $no_pengiriman . ' berhasil dikonfirmasi selesai!');
    }

    public function semuaSelesai()
    {
        $tanpaBukti = Dikirim::whereIn('status_pengiriman', ['Diproses', 'Di Perjalanan', 'Sedang Dikirim', 'Dikirim'])
            ->where(function ($q) {
                $q->whereNull('bukti_pengiriman')->orWhere('bukti_pengiriman', '');
            })
            ->count();

        if ($tanpaBukti > 0) {
            return redirect()->back()->with(
                'error',
                'Masih ada ' . $tanpaBukti . ' paket yang belum diupload bukti pengirimannya.'
            );
        }

        Dikirim::whereIn('status_pengiriman', ['Diproses', 'Di Perjalanan', 'Sedang Dikirim', 'Dikirim'])
            ->update(['status_pengiriman' => 'Terkirim']);

        return redirect()->back()->with('success', 'Semua paket berhasil dikonfirmasi selesai!');
    }

    public function dataPengiriman(Request $request)
    {
        $query = Dikirim::with(['transaksi.customer']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_pengiriman', 'like', '%' . $search . '%')
                  ->orWhere('alamat_pengiriman', 'like', '%' . $search . '%');

                if (Schema::hasColumn('dikirim', 'wilayah')) {
                    $q->orWhere('wilayah', 'like', '%' . $search . '%');
                }
            });
        }

        if ($request->filled('wilayah') && $request->wilayah != 'Semua Wilayah') {
            $this->terapkanFilterWilayah($query, $request->wilayah);
        }

        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status_pengiriman', $request->status);
        }

        $kolomTanggal = $this->deteksiKolomTanggalDikirim();
        $tanggalTersedia = collect();

        if ($kolomTanggal) {
            $tanggalTersedia = Dikirim::selectRaw("DATE(`{$kolomTanggal}`) as tgl")
                ->whereNotNull($kolomTanggal)
                ->distinct()
                ->orderBy('tgl', 'desc')
                ->pluck('tgl');

            if ($request->filled('tanggal')) {
                $query->whereDate($kolomTanggal, $request->tanggal);
            }
        }

        $pengiriman = $query->orderByDesc('no_pengiriman')->paginate(10)->withQueryString();
        $daftarWilayah = Dikirim::daftarWilayah();

        $totalManifes  = Dikirim::count();
        $totalDiproses = Dikirim::where('status_pengiriman', 'Diproses')->count();
        $totalDikirim  = Dikirim::whereIn('status_pengiriman', ['Di Perjalanan', 'Sedang Dikirim', 'Dikirim'])->count();
        $totalSelesai  = Dikirim::whereIn('status_pengiriman', ['Terkirim', 'Selesai'])->count();

        return view('karyawan.data', compact(
            'pengiriman',
            'daftarWilayah',
            'totalManifes',
            'totalDiproses',
            'totalDikirim',
            'totalSelesai',
            'tanggalTersedia'
        ));
    }

    public function riwayat(Request $request)
    {
        $query = Dikirim::with(['transaksi.customer'])
            ->whereIn('status_pengiriman', ['Terkirim', 'Selesai']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_pengiriman', 'like', '%' . $search . '%')
                  ->orWhere('alamat_pengiriman', 'like', '%' . $search . '%');

                if (Schema::hasColumn('dikirim', 'wilayah')) {
                    $q->orWhere('wilayah', 'like', '%' . $search . '%');
                }
            });
        }

        if ($request->filled('wilayah') && $request->wilayah != 'Semua Wilayah') {
            $this->terapkanFilterWilayah($query, $request->wilayah);
        }

        $kolomTanggal = $this->deteksiKolomTanggalDikirim();
        $bulanDipilih = $request->input('bulan');

        if ($request->filled('bulan')) {
            $parts = explode('-', $bulanDipilih);
            if (count($parts) === 2) {
                $tahun = (int) $parts[0];
                $bulan = (int) $parts[1];

                if ($kolomTanggal) {
                    $query->whereYear($kolomTanggal, $tahun)
                          ->whereMonth($kolomTanggal, $bulan);
                } elseif (Schema::hasTable('transaksi_penjualan') && Schema::hasColumn('transaksi_penjualan', 'tanggal_penjualan')) {
                    $query->whereHas('transaksi', function ($q) use ($tahun, $bulan) {
                        $q->whereYear('tanggal_penjualan', $tahun)
                          ->whereMonth('tanggal_penjualan', $bulan);
                    });
                }
            }
        }

        $riwayat = $query->orderByDesc('no_pengiriman')->paginate(10)->withQueryString();
        $daftarWilayah = Dikirim::daftarWilayah();

        $totalSelesai = Dikirim::whereIn('status_pengiriman', ['Terkirim', 'Selesai'])->count();

        $queryBulan = Dikirim::whereIn('status_pengiriman', ['Terkirim', 'Selesai']);
        if ($request->filled('bulan')) {
            $parts = explode('-', $bulanDipilih);
            if (count($parts) === 2) {
                $tahun = (int) $parts[0];
                $bulan = (int) $parts[1];

                if ($kolomTanggal) {
                    $queryBulan->whereYear($kolomTanggal, $tahun)
                               ->whereMonth($kolomTanggal, $bulan);
                } elseif (Schema::hasTable('transaksi_penjualan') && Schema::hasColumn('transaksi_penjualan', 'tanggal_penjualan')) {
                    $queryBulan->whereHas('transaksi', function ($q) use ($tahun, $bulan) {
                        $q->whereYear('tanggal_penjualan', $tahun)
                          ->whereMonth('tanggal_penjualan', $bulan);
                    });
                }
            }
        } elseif ($kolomTanggal) {
            $queryBulan->whereYear($kolomTanggal, now()->year)
                       ->whereMonth($kolomTanggal, now()->month);
        } elseif (Schema::hasTable('transaksi_penjualan') && Schema::hasColumn('transaksi_penjualan', 'tanggal_penjualan')) {
            $queryBulan->whereHas('transaksi', function ($q) {
                $q->whereYear('tanggal_penjualan', now()->year)
                  ->whereMonth('tanggal_penjualan', now()->month);
            });
        }
        $penyelesaianBulanIni = $queryBulan->count();

        return view('karyawan.riwayat', compact(
            'riwayat',
            'daftarWilayah',
            'totalSelesai',
            'penyelesaianBulanIni',
            'bulanDipilih'
        ));
    }

    public function storePengiriman(Request $request)
    {
        $validated = $request->validate([
            'no_pengiriman'     => 'required|string|max:50|unique:dikirim,no_pengiriman',
            'alamat_pengiriman' => 'required|string|max:255',
            'wilayah'           => 'nullable|string|max:120',
            'status_pengiriman' => 'required|string|max:50',
            'no_faktur'         => 'nullable|string|max:50',
            'id_karyawan'       => 'nullable|string|max:50',
        ]);

        $idKaryawan = $validated['id_karyawan']
            ?? session('id_karyawan')
            ?? (auth()->user()->id_karyawan ?? null)
            ?? Dikirim::whereNotNull('id_karyawan')->value('id_karyawan')
            ?? 'KR002';

        $fakturTerpakai = Dikirim::whereNotNull('no_faktur')->pluck('no_faktur');

        $noFaktur = (!empty($validated['no_faktur']) && $validated['no_faktur'] !== '-')
            ? $validated['no_faktur']
            : (DB::table('transaksi_penjualan')
                ->whereNotIn('no_faktur', $fakturTerpakai)
                ->value('no_faktur')
                    ?? DB::table('transaksi_penjualan')->inRandomOrder()->value('no_faktur')
                    ?? Dikirim::whereNotNull('no_faktur')->value('no_faktur')
                    ?? 'TRX-001');

        $wilayah = $this->deteksiWilayahDariAlamat(
            $validated['alamat_pengiriman'],
            $validated['wilayah'] ?? null
        );

        $dataCreate = [
            'no_pengiriman'     => $validated['no_pengiriman'],
            'alamat_pengiriman' => $validated['alamat_pengiriman'],
            'status_pengiriman' => $validated['status_pengiriman'],
            'id_karyawan'       => $idKaryawan,
            'no_faktur'         => $noFaktur,
        ];

        if (Schema::hasColumn('dikirim', 'wilayah')) {
            $dataCreate['wilayah'] = $wilayah;
        }

        Dikirim::create($dataCreate);

        return redirect()
            ->route('karyawan.data')
            ->with('success', 'Data pengiriman ' . $validated['no_pengiriman'] . ' berhasil ditambahkan.');
    }

    public function exportExcel(Request $request)
    {
        $query = Dikirim::with(['transaksi.customer']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_pengiriman', 'like', '%' . $search . '%')
                  ->orWhere('alamat_pengiriman', 'like', '%' . $search . '%');

                if (Schema::hasColumn('dikirim', 'wilayah')) {
                    $q->orWhere('wilayah', 'like', '%' . $search . '%');
                }
            });
        }

        if ($request->filled('wilayah') && $request->wilayah != 'Semua Wilayah') {
            $this->terapkanFilterWilayah($query, $request->wilayah);
        }

        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status_pengiriman', $request->status);
        }

        $kolomTanggal = $this->deteksiKolomTanggalDikirim();
        if ($kolomTanggal && $request->filled('tanggal')) {
            $query->whereDate($kolomTanggal, $request->tanggal);
        }

        $rows = $query->orderByDesc('no_pengiriman')->get();
        $filename = 'data-pengiriman-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No. Resi / Pengiriman', 'Penerima', 'Tujuan / Alamat', 'Wilayah', 'Status']);

            foreach ($rows as $item) {
                $penerima = $item->transaksi->customer->nama_customer
                    ?? $item->transaksi->customer->nama
                    ?? '-';

                $wilayahRaw = !empty($item->wilayah)
                    ? $item->wilayah
                    : $this->deteksiWilayahDariAlamat($item->alamat_pengiriman);

                $wilayah = trim((string) preg_replace('/\s*\(Rp\s*[\d\.,]+\)/i', '', $wilayahRaw));

                fputcsv($file, [
                    $item->no_pengiriman,
                    $penerima,
                    $item->alamat_pengiriman ?? '-',
                    $wilayah,
                    $item->status_pengiriman ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->forget(['id_karyawan', 'nama_karyawan', 'role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }

    private function terapkanFilterWilayah($query, string $wilayahInput): void
    {
        $wilayahBersih = trim((string) preg_replace('/\s*\(Rp\s*[\d\.,]+\)/i', '', $wilayahInput));
        $hasWilayahCol = Schema::hasColumn('dikirim', 'wilayah');

        $petaWilayah = [
            'temanggung / parakan / bulu'            => ['temanggung', 'parakan', 'bulu'],
            'kedu / kranggan / tlogomulyo'           => ['kedu', 'kranggan', 'tlogomulyo'],
            'ngadirejo / selopampang / pringsurat' => ['ngadirejo', 'selopampang', 'pringsurat'],
            'candiroto / kaloran / jumo'           => ['candiroto', 'kaloran', 'jumo'],
            'tretep / bejen / gemawang / wonoboyo' => ['tretep', 'bejen', 'gemawang', 'wonoboyo'],
        ];

        $keyLower = strtolower($wilayahBersih);

        $query->where(function ($q) use ($hasWilayahCol, $wilayahBersih, $keyLower, $petaWilayah) {
            if ($hasWilayahCol) {
                $q->where('wilayah', 'like', '%' . $wilayahBersih . '%');
            }

            $methodAwal = $hasWilayahCol ? 'orWhere' : 'where';

            if ($keyLower === 'luar kab. temanggung via j&t') {
                $semuaLokal = array_merge(...array_values($petaWilayah));
                $q->{$methodAwal}(function ($sub) use ($semuaLokal) {
                    $sub->whereNotNull('alamat_pengiriman')
                        ->where('alamat_pengiriman', '!=', '')
                        ->where('alamat_pengiriman', '!=', '-');
                    foreach ($semuaLokal as $kw) {
                        $sub->where('alamat_pengiriman', 'not like', '%' . $kw . '%');
                    }
                });
            } elseif (isset($petaWilayah[$keyLower])) {
                $keywords = $petaWilayah[$keyLower];
                $q->{$methodAwal}(function ($sub) use ($keywords) {
                    foreach ($keywords as $i => $kw) {
                        if ($i === 0) {
                            $sub->where('alamat_pengiriman', 'like', '%' . $kw . '%');
                        } else {
                            $sub->orWhere('alamat_pengiriman', 'like', '%' . $kw . '%');
                        }
                    }
                });
            } else {
                $q->{$methodAwal}('alamat_pengiriman', 'like', '%' . $wilayahBersih . '%');
            }
        });
    }

    private function deteksiWilayahDariAlamat(?string $alamat, ?string $wilayahInput = null): string
    {
        if (!empty($wilayahInput) && $wilayahInput !== 'Pilih Kecamatan / Wilayah Pengiriman') {
            return trim((string) preg_replace('/\s*\(Rp\s*[\d\.,]+\)/i', '', $wilayahInput));
        }

        $teks = strtolower($alamat ?? '');

        $mapping = [
            'Temanggung / Parakan / Bulu'            => ['temanggung', 'parakan', 'bulu'],
            'Kedu / Kranggan / Tlogomulyo'           => ['kedu', 'kranggan', 'tlogomulyo'],
            'Ngadirejo / Selopampang / Pringsurat' => ['ngadirejo', 'selopampang', 'pringsurat'],
            'Candiroto / Kaloran / Jumo'           => ['candiroto', 'kaloran', 'jumo'],
            'Tretep / Bejen / Gemawang / Wonoboyo' => ['tretep', 'bejen', 'gemawang', 'wonoboyo'],
        ];

        foreach ($mapping as $labelWilayah => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($teks, $keyword)) {
                    return $labelWilayah;
                }
            }
        }

        if ($teks !== '' && $teks !== '-') {
            return 'Luar Kab. Temanggung via J&T';
        }

        return '-';
    }

    private function deteksiKolomTanggalDikirim(): ?string
    {
        $kandidat = [
            'tanggal_pengiriman',
            'tgl_pengiriman',
            'tanggal_kirim',
            'tgl_kirim',
            'tanggal',
            'created_at',
        ];

        foreach ($kandidat as $kolom) {
            if (Schema::hasColumn('dikirim', $kolom)) {
                return $kolom;
            }
        }

        return null;
    }
}