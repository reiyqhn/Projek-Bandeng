<?php $__env->startSection('title', 'Beranda - Bandeng Samudra Temanggung'); ?>

<?php $__env->startSection('styles'); ?>
  <style>
    .hero-section {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      padding: 40px 50px;
      align-items: center;
      gap: 40px;
      max-width: 1300px;
      margin: 0 auto;
    }
    .hero-subtitle-top {
      display: block;
      font-size: 17px;
      color: rgba(125, 211, 252, 0.72);
      letter-spacing: 2.4px;
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 10px;
      text-shadow: 0 0 10px rgba(125, 211, 252, 0.18);
    }
    .hero-title {
      font-size: 48px;
      font-weight: 700;
      line-height: 1.2;
      color: rgba(255, 255, 255, 0.92);
      margin-bottom: 14px;
    }
    .hero-title span {
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .hero-desc {
      font-size: 15px;
      color: rgba(148, 163, 184, 0.82);
      line-height: 1.65;
      margin-bottom: 25px;
      max-width: 480px;
    }
    .features-row {
      display: flex;
      gap: 15px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }
    .feature-badge {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.18);
      border-right: 1px solid rgba(255, 255, 255, 0.14);
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
      border-left: 1px solid rgba(255, 255, 255, 0.14);
      padding: 10px 16px;
      border-radius: 12px;
      transition: border-color 0.25s ease, transform 0.25s ease, background 0.25s ease;
    }
    .feature-badge:hover {
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.26);
      border-top-color: rgba(255, 152, 0, 0.38);
      transform: translateY(-2px);
    }
    .feature-icon {
      width: 34px;
      height: 34px;
      background: rgba(56, 189, 248, 0.11);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: rgba(56, 189, 248, 0.8);
      font-size: 14px;
    }
    .feature-text h4 {
      font-size: 13px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      margin: 0;
    }
    .feature-text p {
      font-size: 11px;
      color: rgba(148, 163, 184, 0.78);
      margin: 0;
    }
    .preview-card {
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 14px;
      padding: 15px;
      display: flex;
      gap: 12px;
      align-items: center;
      max-width: 410px;
      transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease, background 0.28s ease;
    }
    .preview-card:hover {
      transform: translateY(-4px);
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.28);
    }
    .preview-thumb {
      width: 75px;
      height: 75px;
      border-radius: 8px;
      object-fit: cover;
    }
    .preview-info h5 {
      font-size: 15px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 2px;
    }
    .preview-info p {
      font-size: 12px;
      color: rgba(148, 163, 184, 0.8);
      line-height: 1.3;
      margin-bottom: 6px;
    }
    .preview-bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
    }
    .preview-price {
      font-size: 14px;
      font-weight: 700;
      background: linear-gradient(90deg, rgba(56, 189, 248, 0.82) 0%, rgba(125, 211, 252, 0.78) 68%, rgba(248, 250, 252, 0.85) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }
    .preview-price span {
      font-size: 12px;
      font-weight: 400;
      -webkit-text-fill-color: rgba(148, 163, 184, 0.78);
      color: rgba(148, 163, 184, 0.78);
    }
    .btn-detail {
      background: linear-gradient(90deg, rgba(255, 152, 0, 0.82), rgba(251, 140, 0, 0.82));
      border: none;
      padding: 6px 14px;
      border-radius: 6px;
      color: rgba(255, 255, 255, 0.95);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      transition: filter 0.2s ease, transform 0.2s ease;
    }
    .btn-detail:hover {
      filter: brightness(1.06);
      transform: translateY(-1px);
      color: #ffffff;
    }
    .btn-pesan {
      background: linear-gradient(90deg, rgba(255, 152, 0, 0.82), rgba(251, 140, 0, 0.82));
      border: none;
      padding: 11px 22px;
      border-radius: 10px;
      color: rgba(255, 255, 255, 0.95);
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      transition: filter 0.2s ease, transform 0.2s ease;
    }
    .btn-pesan:hover {
      filter: brightness(1.06);
      transform: translateY(-1px);
      color: #ffffff;
    }
    .btn-kembali-beranda {
      background: rgba(8, 30, 48, 0.16);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.16);
      border-bottom: 1px solid rgba(255, 255, 255, 0.16);
      border-left: 1px solid rgba(255, 255, 255, 0.16);
      padding: 8px 16px;
      border-radius: 10px;
      color: rgba(255, 255, 255, 0.88);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }
    .btn-kembali-beranda:hover {
      background: rgba(8, 30, 48, 0.26);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.38);
      color: #ffffff;
    }
    .hero-image-container {
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .tilted-banner-card {
      width: 365px;
      height: 495px;
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 26px;
      padding: 14px;
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.38);
      transform: rotate(4deg);
      display: flex;
      flex-direction: column;
      justify-content: center;
      transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }
    .tilted-banner-card:hover {
      transform: rotate(2deg) translateY(-4px);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.38);
      box-shadow: 0 28px 54px rgba(0, 0, 0, 0.48);
    }
    .banner-img-wrapper {
      width: 100%;
      height: 100%;
      border-radius: 18px;
      overflow: hidden;
      background: #02121e;
    }
    .banner-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      display: block;
    }
    .katalog-lain-section {
      max-width: 1300px;
      margin: 20px auto 50px;
      padding: 0 50px;
    }
    .katalog-lain-section.mode-cari {
      max-width: 1050px;
      padding: 0 30px;
    }
    .katalog-header {
      margin-bottom: 24px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 16px;
      flex-wrap: wrap;
    }
    .katalog-header h2 {
      font-size: 30px;
      font-weight: 700;
      line-height: 1.25;
      margin: 0 0 6px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }
    .katalog-lain-section.mode-cari .katalog-header h2 {
      font-size: 32px;
    }
    .katalog-header p {
      color: rgba(148, 163, 184, 0.8);
      font-size: 14px;
      margin: 0;
    }
    .katalog-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }
    .katalog-card {
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.18);
      border-right: 1px solid rgba(255, 255, 255, 0.14);
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
      border-left: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease, background 0.28s ease;
    }
    .katalog-card:hover {
      transform: translateY(-6px);
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.38);
      box-shadow: 0 18px 36px rgba(0, 0, 0, 0.3);
    }
    .katalog-card img {
      width: 100%;
      height: 190px;
      object-fit: cover;
    }
    .katalog-card-body {
      padding: 18px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .katalog-card-body h3 {
      color: rgba(255, 255, 255, 0.9);
      font-size: 17px;
      font-weight: 600;
      margin: 0 0 6px;
    }
    .katalog-card-body p {
      color: rgba(148, 163, 184, 0.8);
      font-size: 13px;
      line-height: 1.5;
      margin: 0 0 14px;
      flex: 1;
    }
    .katalog-card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .produk-stack-vertical {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    .produk-showcase-card {
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 22px;
      padding: 26px;
      display: grid;
      grid-template-columns: 340px 1fr;
      gap: 28px;
      align-items: center;
      box-shadow: 0 18px 38px rgba(0, 0, 0, 0.25);
      transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }
    .produk-showcase-card:hover {
      transform: translateY(-4px);
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
    }
    .produk-showcase-img {
      width: 100%;
      height: 250px;
      border-radius: 16px;
      object-fit: cover;
      display: block;
    }
    .produk-showcase-body h3 {
      color: rgba(255, 255, 255, 0.92);
      font-size: 28px;
      font-weight: 700;
      margin: 0 0 10px;
    }
    .produk-badge {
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
      padding: 4px 10px;
      border-radius: 6px;
      text-transform: uppercase;
      margin-bottom: 12px;
    }
    .produk-showcase-body p {
      color: rgba(148, 163, 184, 0.8);
      font-size: 14px;
      line-height: 1.6;
      margin: 0 0 12px;
    }
    .produk-stok-line {
      font-size: 13px;
      color: rgba(226, 232, 240, 0.84);
      margin-bottom: 16px;
      padding-bottom: 14px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .produk-stok-line strong {
      color: rgba(255, 209, 169, 0.88);
    }
    .produk-label-harga {
      display: block;
      font-size: 11px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(148, 163, 184, 0.78);
      margin-bottom: 4px;
    }
    .produk-harga-besar {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 18px;
      background: linear-gradient(90deg, rgba(56, 189, 248, 0.82) 0%, rgba(125, 211, 252, 0.78) 68%, rgba(248, 250, 252, 0.85) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }
    .produk-harga-besar span {
      font-size: 16px;
      font-weight: 500;
      -webkit-text-fill-color: rgba(148, 163, 184, 0.78);
      color: rgba(148, 163, 184, 0.78);
    }
    .empty-search-box {
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.18);
      border-right: 1px solid rgba(255, 255, 255, 0.14);
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
      border-left: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 16px;
      padding: 32px;
      text-align: center;
      color: rgba(148, 163, 184, 0.82);
    }
    .tentang-section {
      max-width: 1300px;
      margin: 20px auto 30px;
      padding: 0 50px;
    }
    .tentang-card {
      padding: 34px;
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      box-shadow: 0 18px 38px rgba(0, 0, 0, 0.25);
      transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }
    .tentang-card:hover {
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
    }
    .tentang-card h2 {
      margin-top: 0;
      margin-bottom: 16px;
      font-size: 32px;
      font-weight: 700;
      line-height: 1.25;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }
    .tentang-card p {
      color: rgba(226, 232, 240, 0.84);
      font-size: 15px;
      line-height: 1.8;
      margin-bottom: 14px;
    }
    .tentang-poin {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-top: 22px;
    }
    .tentang-poin-item {
      background: rgba(8, 30, 48, 0.11);
      border-top: 1px solid rgba(255, 152, 0, 0.16);
      border-right: 1px solid rgba(255, 255, 255, 0.13);
      border-bottom: 1px solid rgba(255, 255, 255, 0.13);
      border-left: 1px solid rgba(255, 255, 255, 0.13);
      border-radius: 14px;
      padding: 16px 18px;
      transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease;
    }
    .tentang-poin-item:hover {
      transform: translateY(-3px);
      background: rgba(8, 30, 48, 0.21);
      border-color: rgba(255, 255, 255, 0.25);
      border-top-color: rgba(255, 152, 0, 0.36);
    }
    .tentang-poin-item strong {
      display: block;
      color: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      margin-bottom: 5px;
    }
    .tentang-poin-item span {
      color: rgba(148, 163, 184, 0.8);
      font-size: 13px;
      line-height: 1.55;
      display: block;
    }
    .tentang-kontak-luar {
      margin-top: 20px;
      padding: 0 4px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      color: rgba(148, 163, 184, 0.8);
      font-size: 14px;
    }
    .tentang-kontak-link {
      color: rgba(255, 152, 0, 0.85);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s ease;
    }
    .tentang-kontak-link:hover {
      color: rgba(255, 209, 169, 0.92);
      text-decoration: underline;
    }
    .beranda-footer {
      text-align: center;
      padding: 25px 20px;
      color: rgba(148, 163, 184, 0.78);
      font-size: 13px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      margin-top: 50px;
    }
    @media (max-width: 900px) {
      .hero-section {
        grid-template-columns: 1fr;
        padding: 30px 20px;
      }
      .katalog-lain-section,
      .katalog-lain-section.mode-cari,
      .tentang-section {
        padding: 0 20px;
      }
      .katalog-header h2 {
        font-size: 24px;
      }
      .katalog-grid {
        grid-template-columns: 1fr;
      }
      .produk-showcase-card {
        grid-template-columns: 1fr;
        padding: 20px;
      }
      .produk-showcase-img {
        height: 220px;
      }
      .tilted-banner-card {
        width: 100%;
        max-width: 340px;
        height: 430px;
      }
      .tentang-card {
        padding: 22px;
      }
      .tentang-card h2 {
        font-size: 26px;
      }
      .tentang-poin {
        grid-template-columns: 1fr;
      }
    }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php
    $koleksiProduk = $produks ?? collect();
    $kataCari = trim((string) ($cari ?? request('cari', '')));
    $adaPencarian = $kataCari !== '';
    $unggulan = $koleksiProduk->first();
    $satuanUnggulan = !empty($unggulan->satuan ?? null) ? $unggulan->satuan : 'ekor';
    $fotoUnggulan = asset('image/Bandeng1.jpeg');
    if ($unggulan && !empty($unggulan->foto)) {
        $fileUnggulan = basename($unggulan->foto);
        if (file_exists(public_path('uploads/bandeng/' . $fileUnggulan))) {
            $fotoUnggulan = asset('uploads/bandeng/' . $fileUnggulan);
        } elseif (file_exists(public_path('image/' . $fileUnggulan))) {
            $fotoUnggulan = asset('image/' . $fileUnggulan);
        }
    }
    $sudahLogin = Auth::guard('web')->check() || Auth::check();
  ?>

  <?php if(!$adaPencarian): ?>
    <section class="hero-section">
      <div>
        <div class="hero-subtitle-top">SISTEM INFORMASI</div>
        <h1 class="hero-title">BANDENG <span>SAMUDRA</span> <br>TEMANGGUNG</h1>
        <p class="hero-desc">
          Bandeng segar berkualitas dari Temanggung untuk Anda dan keluarga. Daging tebal, gurih, dan higienis tanpa lumpur.
        </p>
        
        <div class="features-row">
          <div class="feature-badge">
            <div class="feature-icon"><i class="fa-solid fa-snowflake"></i></div>
            <div class="feature-text">
              <h4>Segar</h4>
              <p>Setiap Hari</p>
            </div>
          </div>
          <div class="feature-badge">
            <div class="feature-icon"><i class="fa-solid fa-award"></i></div>
            <div class="feature-text">
              <h4>Berkualitas</h4>
              <p>Pilihan Terbaik</p>
            </div>
          </div>
          <div class="feature-badge">
            <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="feature-text">
              <h4>Higienis</h4>
              <p>Dikemas Baik</p>
            </div>
          </div>
        </div>

        <?php if($unggulan && !empty($unggulan->id_bandeng)): ?>
          <div class="preview-card">
            <img src="<?php echo e($fotoUnggulan); ?>" alt="<?php echo e($unggulan->nama_bandeng ?? 'Bandeng Unggulan'); ?>" class="preview-thumb">
            <div class="preview-info" style="flex: 1;">
              <h5><?php echo e($unggulan->nama_bandeng ?? 'Bandeng Samudra'); ?></h5>
              <p><?php echo e($unggulan->deskripsi ?? 'Bandeng segar premium dari Temanggung.'); ?></p>
              <div class="preview-bottom">
                <span class="preview-price">Rp <?php echo e(number_format($unggulan->harga ?? 0, 0, ',', '.')); ?> <span>/ <?php echo e($satuanUnggulan); ?></span></span>
                <a href="<?php echo e(route('bandeng.detail', $unggulan->id_bandeng)); ?>" class="btn-detail">Lihat Detail</a>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="hero-image-container">
        <div class="tilted-banner-card">
          <div class="banner-img-wrapper">
            <img src="<?php echo e($fotoUnggulan); ?>" alt="Produk Unggulan Bandeng Samudra">
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section id="daftar-bandeng" class="katalog-lain-section <?php echo e($adaPencarian ? 'mode-cari' : ''); ?>">
    <div class="katalog-header">
      <?php if($adaPencarian): ?>
        <div>
          <h2>Hasil Pencarian: "<?php echo e($kataCari); ?>"</h2>
          <p>Menampilkan <?php echo e($koleksiProduk->count()); ?> produk yang sesuai. Klik Pesan Sekarang untuk memesan.</p>
        </div>
        <a href="<?php echo e(url('/')); ?>" class="btn-kembali-beranda">← Kembali ke Beranda</a>
      <?php else: ?>
        <div>
          <h2>Daftar Bandeng Tersedia</h2>
          <p>Klik Lihat Detail untuk melihat informasi lengkap dan memesan produk.</p>
        </div>
      <?php endif; ?>
    </div>

    <?php if($koleksiProduk->isEmpty()): ?>
      <div class="empty-search-box">
        <p style="margin: 0 0 14px;">Produk tidak ditemukan. Coba kata kunci nama bandeng yang lain.</p>
        <a href="<?php echo e(url('/')); ?>" class="btn-kembali-beranda">← Kembali ke Beranda</a>
      </div>
    <?php elseif($adaPencarian): ?>
      <div class="produk-stack-vertical">
        <?php $__currentLoopData = $koleksiProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(!empty($item->id_bandeng)): ?>
            <?php
              $satuanItem = !empty($item->satuan) ? $item->satuan : 'ekor';
              $stokItem = (int) ($item->stok ?? 0);
              $fotoItem = asset('image/Bandeng1.jpeg');
              if (!empty($item->foto)) {
                  $fileItem = basename($item->foto);
                  if (file_exists(public_path('uploads/bandeng/' . $fileItem))) {
                      $fotoItem = asset('uploads/bandeng/' . $fileItem);
                  } elseif (file_exists(public_path('image/' . $fileItem))) {
                      $fotoItem = asset('image/' . $fileItem);
                  }
              }
              $urlPesanCustomer = $sudahLogin
                ? route('pesanan.index', ['pesan' => $item->id_bandeng])
                : route('login');
            ?>
            <div class="produk-showcase-card">
              <img src="<?php echo e($fotoItem); ?>" alt="<?php echo e($item->nama_bandeng ?? 'Bandeng'); ?>" class="produk-showcase-img">
              <div class="produk-showcase-body">
                <h3><?php echo e($item->nama_bandeng ?? 'Bandeng Samudra'); ?></h3>
                <span class="produk-badge">Premium Quality</span>
                <p><?php echo e($item->deskripsi ?? 'Bandeng segar pilihan dari Temanggung.'); ?></p>
                <div class="produk-stok-line">Stok Tersedia: <strong><?php echo e($stokItem); ?> <?php echo e($satuanItem); ?></strong></div>
                <span class="produk-label-harga">Harga</span>
                <div class="produk-harga-besar">Rp <?php echo e(number_format($item->harga ?? 0, 0, ',', '.')); ?> <span>/ <?php echo e($satuanItem); ?></span></div>
                <a href="<?php echo e($urlPesanCustomer); ?>" class="btn-pesan w-100">Pesan Sekarang</a>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php else: ?>
      <div class="katalog-grid">
        <?php $__currentLoopData = $koleksiProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(!empty($item->id_bandeng)): ?>
            <?php
              $satuanItem = !empty($item->satuan) ? $item->satuan : 'ekor';
              $fotoItem = asset('image/Bandeng1.jpeg');
              if (!empty($item->foto)) {
                  $fileItem = basename($item->foto);
                  if (file_exists(public_path('uploads/bandeng/' . $fileItem))) {
                      $fotoItem = asset('uploads/bandeng/' . $fileItem);
                  } elseif (file_exists(public_path('image/' . $fileItem))) {
                      $fotoItem = asset('image/' . $fileItem);
                  }
              }
            ?>
            <div class="katalog-card">
              <img src="<?php echo e($fotoItem); ?>" alt="<?php echo e($item->nama_bandeng ?? 'Bandeng'); ?>">
              <div class="katalog-card-body">
                <h3><?php echo e($item->nama_bandeng ?? 'Bandeng Samudra'); ?></h3>
                <p><?php echo e($item->deskripsi ?? 'Bandeng segar pilihan dari Temanggung.'); ?></p>
                <div class="katalog-card-footer">
                  <span class="preview-price">Rp <?php echo e(number_format($item->harga ?? 0, 0, ',', '.')); ?> <span>/ <?php echo e($satuanItem); ?></span></span>
                  <a href="<?php echo e(route('bandeng.detail', $item->id_bandeng)); ?>" class="btn-detail">Lihat Detail</a>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if(!$adaPencarian): ?>
    <section id="tentang-kami" class="tentang-section">
      <div class="tentang-card">
        <h2>Tentang Bandeng Samudra</h2>
        <p>
          Bandeng Samudra adalah usaha penyedia ikan bandeng segar pilihan asal Temanggung yang melayani kebutuhan rumah tangga, acara keluarga, hingga pesanan rutin. Kami memilih bahan baku berkualitas agar dagingnya tetap tebal, gurih, dan bebas bau lumpur.
        </p>
        <p>
          Setiap proses pengolahan dan pengemasan dilakukan dengan menjaga kebersihan agar kualitas produk tetap terjaga saat sampai di tangan pelanggan.
        </p>

        <div class="tentang-poin">
          <div class="tentang-poin-item">
            <strong>Bahan Pilihan Temanggung</strong>
            <span>Dipilih dari ikan segar dengan daging tebal dan rasa gurih alami.</span>
          </div>
          <div class="tentang-poin-item">
            <strong>Pengolahan Higienis</strong>
            <span>Dibersihkan dan dikemas rapi tanpa bau lumpur untuk konsumsi keluarga.</span>
          </div>
          <div class="tentang-poin-item">
            <strong>Pemesanan Praktis</strong>
            <span>Bisa cek katalog langsung di web dan memesan dengan alur yang jelas.</span>
          </div>
        </div>
      </div>

      <div class="tentang-kontak-luar">
        <span>Ada pertanyaan soal stok, pengiriman, atau pesanan?</span>
        <a href="<?php echo e(url('/kontak')); ?>" class="tentang-kontak-link">Hubungi Kami &rarr;</a>
      </div>
    </section>

    <footer class="beranda-footer">
      &copy; <?php echo e(date('Y')); ?> Bandeng Samudra. Semua hak dilindungi.
    </footer>
  <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.katalog', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projek-Bandeng\resources\views/welcome.blade.php ENDPATH**/ ?>