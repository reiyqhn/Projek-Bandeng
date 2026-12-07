@extends('layouts.katalog')
@section('title', 'Kontak - Bandeng Samudra')

@section('styles')
  <style>
    .contact-container {
      max-width: 1100px;
      margin: 60px auto;
      padding: 20px;
      text-align: center;
    }

    .contact-container h1 {
      font-size: 38px;
      font-weight: 700;
      margin-bottom: 15px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 209, 169, 0.82) 48%, rgba(255, 152, 0, 0.78) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    .contact-description {
      color: rgba(148, 163, 184, 0.82);
      line-height: 1.8;
      max-width: 650px;
      margin: 0 auto 35px;
    }

    .contact-card {
      max-width: 650px;
      margin: 0 auto;
      padding: 35px 25px;
      background: rgba(8, 30, 48, 0.14);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255, 152, 0, 0.2);
      border-right: 1px solid rgba(255, 255, 255, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
      border-left: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 16px;
      box-shadow: 0 18px 38px rgba(0, 0, 0, 0.25);
      transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }

    .contact-card:hover {
      transform: translateY(-4px);
      background: rgba(8, 30, 48, 0.24);
      border-color: rgba(255, 255, 255, 0.28);
      border-top-color: rgba(255, 152, 0, 0.4);
    }

    .contact-icon {
      font-size: 48px;
      margin-bottom: 15px;
    }

    .contact-card h2 {
      color: rgba(255, 255, 255, 0.92);
      margin-bottom: 15px;
    }

    .contact-card p {
      color: rgba(148, 163, 184, 0.82);
      line-height: 1.8;
      margin-bottom: 25px;
    }

    .btn-wa {
      display: inline-block;
      padding: 13px 25px;
      background: #25d366;
      color: #ffffff;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      transition: transform 0.25s ease, background 0.25s ease;
    }

    .btn-wa:hover {
      background: #1ebe5d;
      transform: translateY(-2px);
      color: #ffffff;
    }

    .btn-home {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 22px;
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 8px;
      color: rgba(255, 255, 255, 0.88);
      text-decoration: none;
      transition: background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .btn-home:hover {
      background: rgba(8, 30, 48, 0.26);
      border-color: rgba(255, 152, 0, 0.42);
      color: #ffffff;
    }

    footer {
      margin-top: 60px;
      padding: 22px;
      text-align: center;
      color: rgba(148, 163, 184, 0.78);
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      font-size: 14px;
    }
  </style>
@endsection

@section('content')
  <div class="contact-container">
    <h1>Hubungi Kami</h1>

    <p class="contact-description">
      Selamat datang di Bandeng Samudra. Jika kamu memiliki pertanyaan tentang produk Bandeng Presto atau ingin melakukan pemesanan, silakan hubungi admin kami melalui WhatsApp.
    </p>

    <section class="contact-card">
      <div class="contact-icon">💬</div>
      <h2>WhatsApp Admin</h2>
      <p>
        Admin kami siap membantu menjawab pertanyaan dan memberikan informasi mengenai produk serta pemesanan Bandeng Presto. Klik tombol di bawah untuk memulai percakapan.
      </p>

      <a
        href="https://wa.me/6282238855445?text=Halo%20Admin%20Bandeng%20Samudra%2C%20saya%20ingin%20bertanya%20tentang%20Bandeng%20Presto."
        target="_blank"
        rel="noopener noreferrer"
        class="btn-wa">
        WhatsApp Admin
      </a>
    </section>

    <a href="{{ url('/') }}" class="btn-home">
      Kembali ke Beranda
    </a>
  </div>

  <footer>
    &copy; {{ date('Y') }} Bandeng Samudra. Semua Hak Dilindungi.
  </footer>
@endsection