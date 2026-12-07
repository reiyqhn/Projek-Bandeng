@extends('layouts.katalog')
@section('title', 'Lihat Produk Bandeng - ' . ($produk->nama_bandeng ?? 'Bandeng Samudra'))

@section('styles')
  <style>
    .detail-page-wrapper {
      max-width: 1020px;
      margin: 42px auto 70px;
      padding: 0 28px;
    }

    .detail-header {
      margin-bottom: 26px;
    }

    .detail-header h1 {
      font-size: 36px;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 6px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    .detail-card {
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 22px;
      padding: 28px;
      display: grid;
      grid-template-columns: 320px 1fr;
      gap: 34px;
      align-items: center;
      box-shadow: 0 24px 50px rgba(0, 0, 0, 0.28);
      transition: transform 0.28s ease, border-color 0.28s ease, background 0.28s ease;
    }

    .detail-card:hover {
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
    }

    .detail-img-frame {
      width: 100%;
      height: 300px;
      border-radius: 16px;
      overflow: hidden;
      background: rgba(8, 30, 48, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.14);
      transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }

    .detail-img-frame:hover {
      transform: scale(1.02);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.38);
      box-shadow: 0 18px 36px rgba(0, 0, 0, 0.35);
    }

    .detail-img-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      display: block;
      transition: transform 0.35s ease;
    }

    .detail-img-frame:hover img {
      transform: scale(1.06);
    }

    .detail-info h2 {
      font-size: 34px;
      font-weight: 700;
      color: rgba(255, 255, 255, 0.92);
      margin-bottom: 10px;
      line-height: 1.2;
    }

    .badge-premium {
      display: inline-block;
      background: rgba(255, 152, 0, 0.1);
      color: rgba(255, 209, 169, 0.85);
      border-top: 1px solid rgba(255, 152, 0, 0.28);
      border-right: 1px solid rgba(255, 255, 255, 0.16);
      border-bottom: 1px solid rgba(255, 255, 255, 0.16);
      border-left: 1px solid rgba(255, 255, 255, 0.16);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 6px;
      margin-bottom: 16px;
    }

    .detail-desc {
      font-size: 15px;
      color: rgba(148, 163, 184, 0.84);
      line-height: 1.65;
      margin-bottom: 14px;
    }

    .spesifikasi-meta {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      font-size: 13px;
      color: rgba(226, 232, 240, 0.84);
      margin-bottom: 6px;
    }

    .spesifikasi-meta strong {
      color: rgba(255, 209, 169, 0.88);
    }

    .detail-divider {
      border: 0;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      margin: 14px 0 18px;
    }

    .harga-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(148, 163, 184, 0.78);
      margin-bottom: 4px;
    }

    .harga-nilai {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 22px;
      background: linear-gradient(90deg, rgba(56, 189, 248, 0.82) 0%, rgba(125, 211, 252, 0.78) 68%, rgba(248, 250, 252, 0.85) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    .harga-nilai span {
      font-size: 16px;
      font-weight: 500;
      -webkit-text-fill-color: rgba(148, 163, 184, 0.78);
      color: rgba(148, 163, 184, 0.78);
    }

    .btn-pesan-utama {
      display: block;
      width: 100%;
      padding: 14px 24px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(90deg, rgba(255, 152, 0, 0.84), rgba(251, 140, 0, 0.84));
      color: rgba(255, 255, 255, 0.96);
      font-size: 16px;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      cursor: pointer;
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
      transition: transform 0.2s ease, filter 0.2s ease;
    }

    .btn-pesan-utama:hover {
      transform: translateY(-2px);
      filter: brightness(1.06);
      color: #ffffff;
    }

    .kembali-link-wrap {
      text-align: center;
      margin-top: 26px;
    }

    .kembali-link {
      color: rgba(148, 163, 184, 0.82);
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color 0.2s ease;
    }

    .kembali-link:hover {
      color: rgba(255, 209, 169, 0.92);
      text-decoration: underline;
    }

    @media (max-width: 820px) {
      .detail-card {
        grid-template-columns: 1fr;
        padding: 20px;
        gap: 22px;
      }

      .detail-img-frame {
        height: 240px;
      }

      .detail-header h1 {
        font-size: 28px;
      }

      .detail-info h2 {
        font-size: 26px;
      }
    }
  </style>
@endsection

@section('content')
  @php
    $fotoDetail = asset('image/Bandeng1.jpeg');
    if (!empty($produk->foto)) {
        $fileDetail = basename($produk->foto);
        if (file_exists(public_path('uploads/bandeng/' . $fileDetail))) {
            $fotoDetail = asset('uploads/bandeng/' . $fileDetail);
        } elseif (file_exists(public_path('uploads/' . $fileDetail))) {
            $fotoDetail = asset('uploads/' . $fileDetail);
        } elseif (file_exists(public_path($produk->foto))) {
            $fotoDetail = asset($produk->foto);
        }
    }
    $satuanProduk = !empty($produk->satuan) ? $produk->satuan : 'ekor';
    $stokProduk = (int) ($produk->stok ?? 0);
    $sudahLogin = Auth::guard('web')->check() || Auth::check();
  @endphp

  <div class="detail-page-wrapper">
    <div class="detail-header">
      <h1>Lihat Produk Bandeng</h1>
    </div>

    <div class="detail-card">
      <div class="detail-img-frame">
        <img src="{{ $fotoDetail }}" alt="{{ $produk->nama_bandeng ?? 'Bandeng Samudra' }}">
      </div>

      <div class="detail-info">
        <h2>{{ $produk->nama_bandeng ?? 'Bandeng Presto' }}</h2>
        <div class="badge-premium">PREMIUM QUALITY</div>

        <p class="detail-desc">
          {{ !empty($produk->deskripsi) ? $produk->deskripsi : 'Daging tebal dan duri lunak. Diproses higienis dan dikemas rapi untuk menjaga kualitas terbaik hingga ke tangan Anda.' }}
        </p>

        <div class="spesifikasi-meta">
          <span>Stok Tersedia: <strong>{{ $stokProduk }} {{ $satuanProduk }}</strong></span>
        </div>

        <hr class="detail-divider">

        <div class="harga-label">HARGA</div>
        <div class="harga-nilai">Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }} <span>/ {{ $satuanProduk }}</span></div>

        <a href="{{ $sudahLogin ? route('pesanan.index', ['pesan' => $produk->id_bandeng]) : route('login') }}" class="btn-pesan-utama">
          Pesan Sekarang
        </a>
      </div>
    </div>

    <div class="kembali-link-wrap">
      <a href="{{ url('/') }}" class="kembali-link">&larr; Kembali ke Beranda</a>
    </div>
  </div>
@endsection