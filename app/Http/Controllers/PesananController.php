<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;

class PesananController extends Controller
{
    public function index(Request $request){
        $cari = trim((string) $request->input('cari', ''));
        $query = Produk::query();

        if ($cari !== '') {
            $kataKuncis = preg_split('/\s+/', $cari);

            foreach ($kataKuncis as $kata) {
                if ($kata !== '') {
                    $query->where('nama_bandeng', 'LIKE', '%' . $kata . '%');
                }
            }
        }

        $produks = $query->get();

        return view('pesanan.katalog', compact('produks', 'cari'));
    }

    public function show($id){
        $produk = Produk::where('id_bandeng', $id)->firstOrFail();
        return view('pesanan.detail', compact('produk'));
    }

    public function tambahKeranjang(Request $request){
        $request->validate([
            'produk_id' => 'required',
            'jumlah' => 'required|integer|min:1'
        ]);

        $produk = Produk::where('id_bandeng', $request->produk_id)->firstOrFail();

        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Maaf, stok bandeng tidak mencukupi!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$request->produk_id])) {
            $cart[$request->produk_id]['jumlah'] += $request->jumlah;
            $cart[$request->produk_id]['nama'] = $produk->nama_bandeng;
            $cart[$request->produk_id]['harga'] = $produk->harga;
            $cart[$request->produk_id]['foto'] = $produk->foto;
        } else {
            $cart[$request->produk_id] = [
                '_id' => $produk->id_bandeng,
                'nama' => $produk->nama_bandeng,
                'harga' => $produk->harga,
                'jumlah' => $request->jumlah,
                'foto' => $produk->foto,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('pesanan.index')->with('success', 'Produk berhasil dimasukkan ke keranjang!');
    }

    public function keranjang(){
        $cart = session()->get('cart', []);
        $updated = false;

        foreach ($cart as $id => &$item) {
            $produk = Produk::where('id_bandeng', $item['_id'] ?? $id)->first();
            if ($produk) {
                $item['nama'] = $produk->nama_bandeng;
                $item['harga'] = $produk->harga;
                $item['foto'] = $produk->foto;
                if ($produk->stok <= 0) {
                    unset($cart[$id]);
                } elseif ($item['jumlah'] > $produk->stok) {
                    $item['jumlah'] = $produk->stok;
                }
                $updated = true;
            }
        }
        unset($item);

        if ($updated) {
            session()->put('cart', $cart);
        }

        return view('pesanan.keranjang', compact('cart'));
    }

    public function hapusKeranjang($id){
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('pesanan.keranjang')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(){
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('pesanan.keranjang')->with('error', 'Keranjang belanja masih kosong.');
        }

        $totalHarga = 0;
        foreach ($cart as $id => &$item) {
            $produk = Produk::where('id_bandeng', $item['_id'] ?? $id)->first();
            if ($produk) {
                $item['nama'] = $produk->nama_bandeng;
                $item['harga'] = $produk->harga;
                $item['foto'] = $produk->foto;
                if ($produk->stok <= 0) {
                    unset($cart[$id]);
                    continue;
                } elseif ($item['jumlah'] > $produk->stok) {
                    $item['jumlah'] = $produk->stok;
                }
            }
            $totalHarga += $item['harga'] * $item['jumlah'];
        }
        unset($item);

        session()->put('cart', $cart);

        if (empty($cart)) {
            return redirect()->route('pesanan.keranjang')->with('error', 'Stok produk di keranjang sudah habis.');
        }

        return view('pesanan.checkout', compact('cart', 'totalHarga'));
    }

    public function prosesCheckout(Request $request){
        $isTakeaway = $request->metode_pesanan === 'Takeaway';

        $request->validate([
            'metode_pesanan' => 'required|string',
            'wilayah_pengiriman' => 'nullable|string',
            'alamat' => $isTakeaway ? 'nullable|string' : 'required|string',
            'metode_pembayaran' => 'required|string',
            'ongkir' => 'required|numeric',
            'total_bayar' => 'required|numeric',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('pesanan.keranjang')->with('error', 'Keranjang kosong.');
        }

        $noFaktur = 'TRX-' . date('YmdHis');

        $customerId = Auth::user()->id_customer ?? null;
        $kasir = DB::table('kasir')->first();

        if (!$customerId || !$kasir) {
            return back()->with('error', 'Data Customer yang login atau Kasir belum valid.');
        }

        $ongkir = $isTakeaway ? 0 : $request->ongkir;
        $totalBayar = $request->total_bayar;

        try {
            DB::transaction(function () use ($noFaktur, $request, $cart, $totalBayar, $ongkir, $customerId, $kasir, $isTakeaway) {
                foreach ($cart as $item) {
                    $produkModel = Produk::where('id_bandeng', $item['_id'])->lockForUpdate()->first();

                    if (!$produkModel || $produkModel->stok < $item['jumlah']) {
                        $sisa = $produkModel ? $produkModel->stok : 0;
                        $namaProduk = $produkModel ? ($produkModel->nama_bandeng ?? 'produk') : 'produk';
                        throw new \Exception("Maaf, stok {$namaProduk} tidak mencukupi (tersisa {$sisa}).");
                    }
                }

                if (!$isTakeaway && $request->filled('alamat')) {
                    DB::table('customer')
                        ->where('id_customer', $customerId)
                        ->update(['alamat' => $request->alamat]);
                }

                DB::table('transaksi_penjualan')->insert([
                    'no_faktur' => $noFaktur,
                    'id_customer' => $customerId,
                    'id_kasir' => $kasir->id_kasir,
                    'tanggal_penjualan' => now(),
                    'tgl_cetak_faktur' => null,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status_pembayaran' => 'Belum Lunas',
                    'metode_pemesanan' => $request->metode_pesanan,
                    'ongkir' => $ongkir,
                    'subtotal' => $totalBayar,
                    'kembalian' => 0
                ]);

                foreach ($cart as $item) {
                    DB::table('detail_penjualan')->insert([
                        'no_faktur' => $noFaktur,
                        'id_bandeng' => $item['_id'],
                        'jumlah' => $item['jumlah'],
                        'harga_item' => $item['harga'],
                    ]);

                    $produkModel = Produk::where('id_bandeng', $item['_id'])->lockForUpdate()->first();
                    if ($produkModel) {
                        $produkModel->stok -= $item['jumlah'];
                        $produkModel->save();
                    }
                }
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        if ($request->metode_pembayaran === 'Cash') {
            return redirect()->route('pesanan.konfirmasi', $noFaktur)->with('success', 'Pesanan berhasil dibuat! Silakan siapkan uang tunai saat pengiriman atau pengambilan.');
        }

        return redirect()->route('pesanan.pembayaran', $noFaktur);
    }

    public function pembayaran($noFaktur){
        $pesanan = DB::table('transaksi_penjualan')
            ->where('no_faktur', $noFaktur)
            ->first();

        if (!$pesanan) {
            return redirect()->route('pesanan.index')->with('error', 'Data transaksi tidak ditemukan.');
        }

        if ($pesanan->metode_pembayaran == 'Cash') {
            return redirect()->route('pesanan.konfirmasi', $noFaktur);
        }

        if ($pesanan->status_pembayaran == 'Belum Lunas' && empty($pesanan->bukti_pembayaran)) {
            $waktuPesan = \Carbon\Carbon::parse($pesanan->tanggal_penjualan);
            if ($waktuPesan->addMinutes(10)->isPast()) {
                $this->jalankanExpiredInternal($noFaktur);
                return redirect()->route('pesanan.notifikasi')->with('error', 'Waktu pembayaran telah habis. Pesanan otomatis dibatalkan.');
            }
        }

        return view('pesanan.pembayaran', compact('pesanan'));
    }

    public function setExpired($no_faktur){
        $this->jalankanExpiredInternal($no_faktur);
        return response()->json(['success' => true]);
    }

    public function uploadBukti(Request $request, $noFaktur){
        $request->validate([
            'bukti_bayar' => 'required|image|max:2048'
        ]);

        $file = $request->file('bukti_bayar');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/bukti'), $namaFile);

        DB::table('transaksi_penjualan')
            ->where('no_faktur', $noFaktur)
            ->update([
                'bukti_pembayaran' => $namaFile,
                'status_pembayaran' => 'Belum Lunas'
            ]);

        return redirect()->route('pesanan.konfirmasi', $noFaktur)->with('success', 'Bukti pembayaran berhasil dikirim!');
    }

    public function konfirmasi($id){
        $pesanan = DB::table('transaksi_penjualan')
            ->join('detail_penjualan', 'transaksi_penjualan.no_faktur', '=', 'detail_penjualan.no_faktur')
            ->join('bandeng', 'detail_penjualan.id_bandeng', '=', 'bandeng.id_bandeng')
            ->where('transaksi_penjualan.no_faktur', $id)
            ->first();

        return view('pesanan.konfirmasi', compact('pesanan'));
    }

    public function faktur($noFaktur){
        $customerId = Auth::user()->id_customer ?? null;

        $faktur = DB::table('transaksi_penjualan')
            ->join('customer', 'transaksi_penjualan.id_customer', '=', 'customer.id_customer')
            ->where('transaksi_penjualan.no_faktur', $noFaktur)
            ->where('transaksi_penjualan.id_customer', $customerId)
            ->select(
                'transaksi_penjualan.*',
                'customer.nama as nama_customer',
                'customer.alamat as alamat_customer',
                'customer.no_telp as telp_customer'
            )
            ->first();

        if (!$faktur) {
            return redirect()->route('pesanan.notifikasi')->with('error', 'Faktur tidak ditemukan.');
        }

        $details = DB::table('detail_penjualan')
            ->join('bandeng', 'detail_penjualan.id_bandeng', '=', 'bandeng.id_bandeng')
            ->where('detail_penjualan.no_faktur', $noFaktur)
            ->select('bandeng.nama_bandeng', 'detail_penjualan.jumlah', 'detail_penjualan.harga_item')
            ->get();

        $pengiriman = DB::table('dikirim')
            ->where('no_faktur', $noFaktur)
            ->first();

        return view('pesanan.faktur', compact('faktur', 'details', 'pengiriman'));
    }

    public function riwayatPesanan() {
        $customerId = Auth::user()->id_customer ?? null;

        $riwayatPesanan = DB::table('transaksi_penjualan')
                        ->where('id_customer', $customerId)
                        ->orderBy('tanggal_penjualan', 'desc')
                        ->get();

        foreach ($riwayatPesanan as $trx) {
            $trx->details = DB::table('detail_penjualan')
                            ->join('bandeng', 'detail_penjualan.id_bandeng', '=', 'bandeng.id_bandeng')
                            ->where('detail_penjualan.no_faktur', $trx->no_faktur)
                            ->get();
        }

        return view('pesanan.riwayat', compact('riwayatPesanan'));
    }

    public function notifikasi(){
        $customerId = Auth::user()->id_customer ?? null;

        if (!$customerId) {
            return view('pesanan.notifikasi', ['notifikasi' => []]);
        }

        $transaksis = DB::table('transaksi_penjualan')
            ->where('id_customer', $customerId)
            ->where('status_pembayaran', 'Belum Lunas')
            ->where('metode_pembayaran', '!=', 'Cash')
            ->get();

        foreach ($transaksis as $trx) {
            if (empty($trx->bukti_pembayaran)) {
                $waktuPesan = \Carbon\Carbon::parse($trx->tanggal_penjualan);
                if ($waktuPesan->addMinutes(10)->isPast()) {
                    $this->jalankanExpiredInternal($trx->no_faktur);
                }
            }
        }

        $notifikasi = DB::table('transaksi_penjualan')
            ->leftJoin('dikirim', 'transaksi_penjualan.no_faktur', '=', 'dikirim.no_faktur')
            ->where('transaksi_penjualan.id_customer', $customerId)
            ->select(
                'transaksi_penjualan.*',
                'dikirim.no_pengiriman',
                'dikirim.status_pengiriman',
                'dikirim.bukti_pengiriman'
            )
            ->orderBy('transaksi_penjualan.tanggal_penjualan', 'desc')
            ->get();

        return view('pesanan.notifikasi', compact('notifikasi'));
    }

    private function jalankanExpiredInternal($no_faktur){
        $pesanan = DB::table('transaksi_penjualan')->where('no_faktur', $no_faktur)->first();

        if ($pesanan && $pesanan->status_pembayaran == 'Belum Lunas') {
            DB::transaction(function () use ($pesanan) {
                $details = DB::table('detail_penjualan')->where('no_faktur', $pesanan->no_faktur)->get();
                $cart = session()->get('cart', []);

                foreach ($details as $detail) {
                    $produk = Produk::where('id_bandeng', $detail->id_bandeng)->first();
                    if ($produk) {
                        $produk->stok += $detail->jumlah;
                        $produk->save();
                    }

                    if (isset($cart[$detail->id_bandeng])) {
                        $cart[$detail->id_bandeng]['jumlah'] += $detail->jumlah;
                    } else {
                        $infoBandeng = Produk::where('id_bandeng', $detail->id_bandeng)->first();
                        if ($infoBandeng) {
                            $cart[$detail->id_bandeng] = [
                                '_id' => $infoBandeng->id_bandeng,
                                'nama' => $infoBandeng->nama_bandeng,
                                'harga' => $infoBandeng->harga,
                                'jumlah' => $detail->jumlah,
                                'foto' => $infoBandeng->foto,
                            ];
                        }
                    }
                }

                session()->put('cart', $cart);

                DB::table('transaksi_penjualan')
                    ->where('no_faktur', $pesanan->no_faktur)
                    ->update(['status_pembayaran' => 'Batal']);
            });
        }
    }
}