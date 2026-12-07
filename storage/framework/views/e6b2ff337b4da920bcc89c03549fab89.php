<?php $__env->startSection('content'); ?>
<div style="max-width: 650px; margin: 0 auto; width: 100%;">
    
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size: 2.2rem; letter-spacing: 0.5px; background: linear-gradient(90deg, #ffffff 15%, #ffd1a9 50%, #f97316 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block; filter: drop-shadow(0px 2px 4px rgba(0, 0, 0, 0.3));">
            Checkout Pesanan
        </h1>
    </div>

    <?php if(session('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.2); border: 1.5px solid #ef4444; color: #fecaca; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;">
            ⚠️ <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="p-4 p-md-4 rounded-4 shadow-lg" 
         style="background: rgba(30, 45, 65, 0.45); 
                backdrop-filter: blur(12px); 
                -webkit-backdrop-filter: blur(12px); 
                border-radius: 16px; 
                border: 2px solid rgba(255, 183, 77, 0.6); 
                color: white; 
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4), inset 0 0 15px rgba(255, 167, 38, 0.15) !important;">
        
        <form action="<?php echo e(route('pesanan.prosesCheckout')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #ffd1a9; font-size: 0.9rem;">
                    🛵 Metode Pesanan :
                </label>
                <select id="metode_pesanan" name="metode_pesanan" required 
                        style="width: 100%; padding: 12px; background: rgba(15, 28, 45, 0.85); border: 1.5px solid rgba(255, 183, 77, 0.4); border-radius: 10px; color: white; font-size: 0.9rem; outline: none;"
                        onchange="cekMetodePesanan()">
                    <option value="Delivery" style="background: #0f1c2d; color: white;">Delivery (Diantar Kurir)</option>
                    <option value="Takeaway" style="background: #0f1c2d; color: white;">Takeaway (Ambil Sendiri ke Toko)</option>
                </select>
            </div>

            <div id="wrapper-wilayah" style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #ffd1a9; font-size: 0.9rem;">
                    📍 Wilayah Pengiriman :
                </label>
                <select id="wilayah_pengiriman" name="wilayah_pengiriman" required 
                        style="width: 100%; padding: 12px; background: rgba(15, 28, 45, 0.85); border: 1.5px solid rgba(255, 183, 77, 0.4); border-radius: 10px; color: white; font-size: 0.9rem; outline: none;" 
                        onchange="hitungTotal()">
                    <option value="" data-ongkir="0" style="background: #0f1c2d; color: white;"> Pilih Kecamatan / Wilayah Pengiriman </option>
                    
                    <option value="Kec. Temanggung / Parakan / Bulu" data-ongkir="7000" style="background: #0f1c2d; color: white;">Temanggung / Parakan / Bulu (Rp 7.000)</option>
                    <option value="Kec. Kedu / Kranggan / Tlogomulyo" data-ongkir="10000" style="background: #0f1c2d; color: white;">Kedu / Kranggan / Tlogomulyo (Rp 10.000)</option>
                    <option value="Kec. Ngadirejo / Selopampang / Pringsurat" data-ongkir="15000" style="background: #0f1c2d; color: white;">Ngadirejo / Selopampang / Pringsurat (Rp 15.000)</option>
                    <option value="Kec. Candiroto / Kaloran / Jumo" data-ongkir="18000" style="background: #0f1c2d; color: white;">Candiroto / Kaloran / Jumo (Rp 18.000)</option>
                    <option value="Kec. Tretep / Bejen / Gemawang / Wonoboyo" data-ongkir="25000" style="background: #0f1c2d; color: white;">Tretep / Bejen / Gemawang / Wonoboyo (Rp 25.000)</option>

                    <option value="Luar Kab. Temanggung (Kirim via J&T)" data-ongkir="35000" style="background: #0f1c2d; color: white;">Luar Kab. Temanggung via J&T (Rp 35.000)</option>
                </select>
            </div>

            <div id="wrapper-alamat" style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0; color: #ffd1a9; font-size: 0.9rem;">
                        🏠 Alamat :
                    </label>
                    <button type="button" id="btn-lokasi-saya"
                            style="padding: 6px 12px; background: rgba(249, 115, 22, 0.2); border: 1px solid rgba(255, 183, 77, 0.7); border-radius: 8px; color: #ffd1a9; font-size: 0.8rem; font-weight: bold; cursor: pointer;">
                        🎯 Gunakan Lokasi Saat Ini
                    </button>
                </div>

                <div style="position: relative; margin-bottom: 10px;">
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="input_cari_lokasi" autocomplete="off"
                               placeholder="Cari tempat atau patokan lalu tekan Enter..."
                               style="flex: 1; padding: 10px 12px; background: rgba(15, 28, 45, 0.75); border: 1.5px solid rgba(255, 183, 77, 0.4); border-radius: 10px; color: white; font-size: 0.88rem; outline: none;">
                        <button type="button" id="btn-cari-lokasi"
                                style="padding: 10px 14px; background: rgba(22, 98, 249, 0.35); border: 1px solid rgba(255, 183, 77, 0.6); border-radius: 10px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cari
                        </button>
                    </div>
                    <div id="hasil-cari-lokasi"
                         style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 999; margin-top: 4px; background: rgba(12, 24, 40, 0.96); border: 1.5px solid rgba(255, 183, 77, 0.55); border-radius: 10px; max-height: 210px; overflow-y: auto; box-shadow: 0 12px 28px rgba(0, 0, 0, 0.65);">
                    </div>
                </div>

                <textarea id="input_alamat" name="alamat" rows="3" required 
                          style="width: 100%; padding: 12px; background: rgba(15, 28, 45, 0.6); border: 1.5px solid rgba(255, 183, 77, 0.4); border-radius: 10px; box-sizing: border-box; color: white; font-size: 0.9rem; outline: none; margin-bottom: 10px;" 
                          placeholder="Klik Gunakan Lokasi Saat Ini, geser pin peta, atau lengkapi detail jalan/rumah..."><?php echo e(Auth::user()->alamat ?? ''); ?></textarea>

                <input type="hidden" id="input_latitude" name="latitude" value="<?php echo e(old('latitude')); ?>">
                <input type="hidden" id="input_longitude" name="longitude" value="<?php echo e(old('longitude')); ?>">

                <div id="map-gmaps" style="height: 260px; width: 100%; border-radius: 10px; border: 1.5px solid rgba(255, 183, 77, 0.4); overflow: hidden;"></div>
                <small id="status-lokasi" style="display: block; margin-top: 6px; color: rgba(255, 255, 255, 0.7); font-size: 0.78rem;">
                    Ketik nama tempat lalu tekan Enter, atau geser pin/klik peta untuk menyesuaikan titik lokasi antar.
                </small>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #ffd1a9; font-size: 0.9rem;">
                    💳 Metode Pembayaran :
                </label>
                <select name="metode_pembayaran" required 
                        style="width: 100%; padding: 12px; background: rgba(15, 28, 45, 0.85); border: 1.5px solid rgba(255, 183, 77, 0.4); border-radius: 10px; color: white; font-size: 0.9rem; outline: none;">
                    <option value="QRIS" style="background: #0f1c2d; color: white;">QRIS</option>
                    <option value="Transfer" style="background: #0f1c2d; color: white;">Transfer Bank</option>
                    <option value="Cash" style="background: #0f1c2d; color: white;">COD (bayar ditempat)</option>
                </select>
            </div>

            <div style="background: rgba(15, 28, 45, 0.6); padding: 15px 20px; border-radius: 10px; margin-bottom: 25px; border: 1.5px solid rgba(255, 183, 77, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 0.9rem; color: rgba(255, 255, 255, 0.8);">
                    <span>Subtotal Produk:</span>
                    <span>Rp <?php echo e(number_format($totalHarga, 0, ',', '.')); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 0.9rem; color: rgba(255, 255, 255, 0.8);">
                    <span>Ongkos Kirim:</span>
                    <span id="text-ongkir" style="color: #ffd1a9; font-weight: bold;">Rp 0</span>
                </div>
                <hr style="border-color: rgba(255, 183, 77, 0.3); margin: 8px 0;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: bold; color: white;">Total Pembayaran:</span>
                    <span id="text-total" style="font-size: 1.25rem; font-weight: bold; color: #ffb74d;">Rp <?php echo e(number_format($totalHarga, 0, ',', '.')); ?></span>
                </div>
            </div>

            <input type="hidden" id="input_ongkir" name="ongkir" value="0">
            <input type="hidden" id="input_total" name="total_bayar" value="<?php echo e($totalHarga); ?>">

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <a href="<?php echo e(route('pesanan.keranjang')); ?>" style="color: rgba(255, 255, 255, 0.7); text-decoration: none; font-size: 0.85rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255, 183, 77, 0.7)'">
                    ← Kembali ke Keranjang
                </a>
                <button type="submit" 
                        class="btn text-white fw-bold shadow-sm" 
                        style="padding: 12px 25px; background: linear-gradient(135deg, #1662f9, #abbdee); border: none; border-radius: 10px; font-size: 0.95rem; cursor: pointer; transition: filter 0.2s;" 
                        onmouseover="this.style.filter='brightness(1.1)'" 
                        onmouseout="this.style.filter='brightness(1)'">
                    Konfirmasi Bayar
                </button>
            </div>
        </form>
    </div>

</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const subtotalAwal = <?php echo e($totalHarga); ?>;
    let mapLeaflet = null;
    let markerLeaflet = null;
    let timerCari = null;

    const zonaWilayah = [
        { value: "Kec. Temanggung / Parakan / Bulu", keywords: ["temanggung", "parakan", "bulu"] },
        { value: "Kec. Kedu / Kranggan / Tlogomulyo", keywords: ["kedu", "kranggan", "tlogomulyo"] },
        { value: "Kec. Ngadirejo / Selopampang / Pringsurat", keywords: ["ngadirejo", "selopampang", "pringsurat"] },
        { value: "Kec. Candiroto / Kaloran / Jumo", keywords: ["candiroto", "kaloran", "jumo"] },
        { value: "Kec. Tretep / Bejen / Gemawang / Wonoboyo", keywords: ["tretep", "bejen", "gemawang", "wonoboyo"] },
    ];

    function hitungTotal() {
        const selectWilayah = document.getElementById('wilayah_pengiriman');
        const selectedOption = selectWilayah.options[selectWilayah.selectedIndex];
        const ongkir = selectedOption ? (parseInt(selectedOption.getAttribute('data-ongkir')) || 0) : 0;
        updateFinal(ongkir);
    }

    function cekMetodePesanan() {
        const metodePesanan = document.getElementById('metode_pesanan').value;
        const selectWilayah = document.getElementById('wilayah_pengiriman');
        const inputAlamat = document.getElementById('input_alamat');

        if (metodePesanan === 'Takeaway') {
            selectWilayah.value = "";
            selectWilayah.required = false;
            document.getElementById('wrapper-wilayah').style.display = 'none';

            inputAlamat.required = false;
            document.getElementById('wrapper-alamat').style.display = 'none';

            updateFinal(0);
        } else {
            document.getElementById('wrapper-wilayah').style.display = 'block';
            selectWilayah.required = true;

            document.getElementById('wrapper-alamat').style.display = 'block';
            inputAlamat.required = true;

            if (mapLeaflet) {
                setTimeout(() => {
                    mapLeaflet.invalidateSize();
                }, 100);
            }

            hitungTotal();
        }
    }

    function updateFinal(ongkir) {
        const totalKeseluruhan = subtotalAwal + ongkir;
        document.getElementById('text-ongkir').innerText = 'Rp ' + ongkir.toLocaleString('id-ID');
        document.getElementById('text-total').innerText = 'Rp ' + totalKeseluruhan.toLocaleString('id-ID');
        document.getElementById('input_ongkir').value = ongkir;
        document.getElementById('input_total').value = totalKeseluruhan;
    }

    function sinkronkanWilayahOtomatis(alamatTeks) {
        const teks = (alamatTeks || '').toLowerCase();
        const selectWilayah = document.getElementById('wilayah_pengiriman');
        if (!selectWilayah || !teks.trim()) return;

        for (const zona of zonaWilayah) {
            if (zona.keywords.some(kata => teks.includes(kata))) {
                selectWilayah.value = zona.value;
                hitungTotal();
                return;
            }
        }

        if (!teks.includes('temanggung')) {
            selectWilayah.value = "Luar Kab. Temanggung (Kirim via J&T)";
            hitungTotal();
        }
    }

    async function perbaruiDariKoordinat(lat, lng, updateWilayah = true) {
        document.getElementById('input_latitude').value = lat;
        document.getElementById('input_longitude').value = lng;
        document.getElementById('status-lokasi').innerText = 'Mengambil detail alamat...';

        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=id`);
            const data = await response.json();

            if (data && data.display_name) {
                document.getElementById('input_alamat').value = data.display_name;
                document.getElementById('status-lokasi').innerText = 'Alamat terisi otomatis dari peta.';
                if (updateWilayah) {
                    sinkronkanWilayahOtomatis(data.display_name);
                }
            }
        } catch (e) {
            document.getElementById('status-lokasi').innerText = 'Titik koordinat tersimpan. Silakan lengkapi teks alamat bila perlu.';
        }
    }

    function pilihHasilLokasi(item) {
        const lat = parseFloat(item.lat);
        const lon = parseFloat(item.lon);
        const namaLokasi = item.display_name || '';

        mapLeaflet.setView([lat, lon], 16);
        markerLeaflet.setLatLng([lat, lon]);

        document.getElementById('input_latitude').value = lat;
        document.getElementById('input_longitude').value = lon;
        document.getElementById('input_alamat').value = namaLokasi;
        document.getElementById('input_cari_lokasi').value = namaLokasi;
        document.getElementById('hasil-cari-lokasi').style.display = 'none';
        document.getElementById('status-lokasi').innerText = 'Lokasi ditemukan dan pin peta telah diarahkan.';

        sinkronkanWilayahOtomatis(namaLokasi);
    }

    async function cariLokasi(query, pilihOtomatisPertama = false) {
        const teksCari = (query || '').trim();
        const wadahHasil = document.getElementById('hasil-cari-lokasi');

        if (!teksCari) {
            wadahHasil.style.display = 'none';
            return;
        }

        document.getElementById('status-lokasi').innerText = 'Mencari lokasi di peta...';

        try {
            const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(teksCari)}&countrycodes=id&limit=5&accept-language=id`;
            const response = await fetch(url);
            const hasil = await response.json();

            if (!Array.isArray(hasil) || hasil.length === 0) {
                wadahHasil.innerHTML = `<div style="padding: 10px 12px; color: #fca5a5; font-size: 0.82rem;">Lokasi tidak ditemukan. Coba tambahkan nama kecamatan atau kota.</div>`;
                wadahHasil.style.display = 'block';
                document.getElementById('status-lokasi').innerText = 'Lokasi tidak ditemukan.';
                return;
            }

            if (pilihOtomatisPertama) {
                pilihHasilLokasi(hasil[0]);
                return;
            }

            wadahHasil.innerHTML = '';
            hasil.forEach((item) => {
                const baris = document.createElement('div');
                baris.style.padding = '10px 12px';
                baris.style.cursor = 'pointer';
                baris.style.fontSize = '0.82rem';
                baris.style.color = '#e2e8f0';
                baris.style.borderBottom = '1px solid rgba(255, 255, 255, 0.08)';
                baris.innerText = item.display_name;
                baris.onmouseover = () => { baris.style.background = 'rgba(249, 115, 22, 0.22)'; };
                baris.onmouseout = () => { baris.style.background = 'transparent'; };
                baris.onclick = () => pilihHasilLokasi(item);
                wadahHasil.appendChild(baris);
            });

            wadahHasil.style.display = 'block';
            document.getElementById('status-lokasi').innerText = 'Pilih salah satu hasil di bawah atau tekan Enter untuk langsung mengarah ke hasil teratas.';
        } catch (e) {
            document.getElementById('status-lokasi').innerText = 'Gagal memuat hasil pencarian lokasi.';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const posisiAwal = [-7.3075, 110.1780];

        mapLeaflet = L.map('map-gmaps').setView(posisiAwal, 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(mapLeaflet);

        markerLeaflet = L.marker(posisiAwal, { draggable: true }).addTo(mapLeaflet);

        markerLeaflet.on('dragend', () => {
            const pos = markerLeaflet.getLatLng();
            perbaruiDariKoordinat(pos.lat, pos.lng, true);
        });

        mapLeaflet.on('click', (e) => {
            markerLeaflet.setLatLng(e.latlng);
            perbaruiDariKoordinat(e.latlng.lat, e.latlng.lng, true);
        });

        const inputCari = document.getElementById('input_cari_lokasi');
        const btnCari = document.getElementById('btn-cari-lokasi');
        const wadahHasil = document.getElementById('hasil-cari-lokasi');

        if (inputCari) {
            inputCari.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(timerCari);
                    cariLokasi(inputCari.value, true);
                }
            });

            inputCari.addEventListener('input', () => {
                clearTimeout(timerCari);
                const nilai = inputCari.value.trim();
                if (nilai.length < 3) {
                    wadahHasil.style.display = 'none';
                    return;
                }
                timerCari = setTimeout(() => {
                    cariLokasi(nilai, false);
                }, 450);
            });
        }

        if (btnCari && inputCari) {
            btnCari.addEventListener('click', () => {
                clearTimeout(timerCari);
                cariLokasi(inputCari.value, true);
            });
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#input_cari_lokasi') && !e.target.closest('#hasil-cari-lokasi') && !e.target.closest('#btn-cari-lokasi')) {
                wadahHasil.style.display = 'none';
            }
        });

        const btnLokasi = document.getElementById('btn-lokasi-saya');
        if (btnLokasi) {
            btnLokasi.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    document.getElementById('status-lokasi').innerText = 'Browser tidak mendukung lokasi otomatis.';
                    return;
                }

                document.getElementById('status-lokasi').innerText = 'Mendeteksi lokasi perangkat...';

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        mapLeaflet.setView([lat, lng], 16);
                        markerLeaflet.setLatLng([lat, lng]);
                        perbaruiDariKoordinat(lat, lng, true);
                    },
                    () => {
                        document.getElementById('status-lokasi').innerText = 'Izin lokasi belum diaktifkan atau gagal diakses.';
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            });
        }

        cekMetodePesanan();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projek-Bandeng\resources\views/pesanan/checkout.blade.php ENDPATH**/ ?>