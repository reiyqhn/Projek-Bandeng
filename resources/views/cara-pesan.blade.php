@extends('layouts.katalog')
@section('title', 'Cara Pesan - Bandeng Samudra')

@section('styles')
  <style>
    .container {
      max-width: 900px;
      margin: 45px auto;
      padding: 20px;
    }

    .judul {
      text-align: center;
      margin-bottom: 35px;
    }

    h1 {
      font-size: 36px;
      font-weight: 700;
      margin-bottom: 12px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    .judul p {
      color: rgba(148, 163, 184, 0.82);
    }

    .langkah {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 22px;
      margin-bottom: 18px;
      border-radius: 14px;
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }

    .langkah:hover {
      transform: translateY(-3px);
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
    }

    .nomor {
      min-width: 42px;
      height: 42px;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, rgba(255, 152, 0, 0.84), rgba(251, 140, 0, 0.84));
      color: rgba(255, 255, 255, 0.96);
      border-radius: 50%;
      font-size: 18px;
      font-weight: 700;
    }

    .isi h3 {
      color: rgba(255, 255, 255, 0.92);
      font-size: 18px;
      font-weight: 600;
      margin: 0 0 8px;
    }

    .isi p {
      color: rgba(148, 163, 184, 0.82);
      line-height: 1.7;
      margin: 0;
    }

    .tombol {
      display: inline-block;
      margin: 20px 6px 0;
      padding: 12px 22px;
      background: linear-gradient(90deg, rgba(255, 152, 0, 0.84), rgba(251, 140, 0, 0.84));
      color: rgba(255, 255, 255, 0.96);
      text-decoration: none;
      border-radius: 8px;
      font-weight: 700;
      transition: transform 0.25s ease, filter 0.25s ease;
    }

    .tombol:hover {
      filter: brightness(1.06);
      transform: translateY(-2px);
      color: #ffffff;
    }

    .aksi {
      text-align: center;
    }

    footer {
      text-align: center;
      padding: 25px;
      color: rgba(148, 163, 184, 0.78);
      font-size: 13px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      margin-top: 50px;
    }
  </style>
@endsection

@section('content')
  <div class="container">
    <div class="judul">
      <h1>Cara Pemesanan</h1>
      <p>
        Ikuti langkah berikut untuk memesan produk Bandeng Samudra Temanggung.
      </p>
    </div>

    <div class="langkah">
      <div class="nomor">1</div>
      <div class="isi">
        <h3>Pilih Produk Bandeng</h3>
        <p>
          Buka bagian Bandeng atau gunakan kolom pencarian untuk memilih varian produk, lalu klik Lihat Detail untuk mengecek stok dan harga per satuan.
        </p>
      </div>
    </div>

    <div class="langkah">
      <div class="nomor">2</div>
      <div class="isi">
        <h3>Masuk Akun &amp; Tentukan Jumlah</h3>
        <p>
          Login ke akun kamu (atau daftar terlebih dahulu bila belum punya akun), masukkan jumlah pesanan sesuai stok tersedia, dan lengkapi detail pemesanan.
        </p>
      </div>
    </div>

    <div class="langkah">
      <div class="nomor">3</div>
      <div class="isi">
        <h3>Lakukan Pembayaran</h3>
        <p>
          Selesaikan pembayaran sesuai instruksi yang tampil pada pesanan kamu, lalu simpan atau unggah bukti pembayaran bila diminta.
        </p>
      </div>
    </div>

    <div class="langkah">
      <div class="nomor">4</div>
      <div class="isi">
        <h3>Konfirmasi &amp; Pengiriman</h3>
        <p>
          Pesanan akan diproses oleh pihak Bandeng Samudra setelah pembayaran terkonfirmasi. Jika butuh bantuan tambahan, hubungi kontak resmi kami.
        </p>
      </div>
    </div>

    <div class="aksi">
      <a href="{{ url('/#daftar-bandeng') }}" class="tombol">
        Lihat Produk Bandeng
      </a>

      <a href="{{ url('/kontak') }}" class="tombol">
        Hubungi Kami
      </a>
    </div>
  </div>

  <footer>
    &copy; {{ date('Y') }} Bandeng Samudra. Semua hak dilindungi.
  </footer>
@endsection