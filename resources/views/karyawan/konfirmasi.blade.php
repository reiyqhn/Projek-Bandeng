@extends('layouts.app')

@section('title', 'Konfirmasi Pengiriman - Bandeng Samudra')

@section('content')
@php
    $bersihkanWilayah = function (?string $teks): string {
        if ($teks === null) {
            return '';
        }
        $bersih = preg_replace('/\s*\(Rp\s*[\d\.,]+\)/i', '', trim($teks));
        return trim((string) $bersih);
    };

    $opsiWilayahMentah = $daftarWilayah ?? \App\Models\Dikirim::daftarWilayah();
    $opsiWilayahBersih = collect($opsiWilayahMentah)
        ->map(fn($w) => $bersihkanWilayah((string) $w))
        ->filter()
        ->unique()
        ->values();
@endphp

<div class="space-y-6">

    @if (session('success'))
        <div class="auto-hide-alert rounded-xl px-4 py-3 text-sm bg-emerald-500/20 border border-emerald-400/50 text-emerald-200">
            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="auto-hide-alert rounded-xl px-4 py-3 text-sm bg-rose-500/20 border border-rose-400/50 text-rose-200">
            <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl px-4 py-3 text-sm bg-rose-500/20 border border-rose-400/50 text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Konfirmasi Pengiriman</h1>
            <p class="text-xs text-gray-400 mt-1">Atur progres pengiriman (Diproses &rarr; Di Perjalanan &rarr; Selesai) dan unggah bukti pengiriman.</p>
        </div>

        <form action="{{ route('karyawan.semuaSelesai') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-teal-600/80 hover:bg-teal-500 border border-teal-400/40 text-white text-xs font-semibold shadow transition flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-check-double"></i>
                <span>Konfirmasi Semua Paket</span>
            </button>
        </form>
    </div>

    <div class="card-glass rounded-2xl p-4">
        <div class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="filterSearch" value="{{ request('nomor') }}"
                       placeholder="Cari berdasarkan No. Pengiriman, Nama Penerima, atau Wilayah..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-[#041929]/80 border border-teal-800/60 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-teal-400">
            </div>

            <select id="filterWilayah"
                    class="md:w-72 px-3.5 py-2.5 rounded-xl bg-[#041929]/80 border border-teal-800/60 text-xs text-gray-200 focus:outline-none focus:border-teal-400">
                <option value="">Semua Wilayah</option>
                @foreach ($opsiWilayahBersih as $wilayahOpsi)
                    <option value="{{ strtolower($wilayahOpsi) }}" {{ strtolower($bersihkanWilayah(request('wilayah', ''))) === strtolower($wilayahOpsi) ? 'selected' : '' }}>
                        {{ $wilayahOpsi }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card-glass rounded-2xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-teal-950/60 text-teal-300 text-xs uppercase tracking-wider border-b border-teal-900/50">
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">No</th>
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">No. Pengiriman</th>
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">Penerima</th>
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">Wilayah</th>
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">Alamat</th>
                        <th class="py-3.5 px-4 font-semibold whitespace-nowrap">Status Saat Ini</th>
                        <th class="py-3.5 px-4 font-semibold text-right whitespace-nowrap">Aksi Konfirmasi</th>
                    </tr>
                </thead>
                <tbody id="tabelKonfirmasiBody" class="text-xs divide-y divide-teal-900/20 text-gray-200">
                    @forelse ($pengiriman ?? [] as $index => $item)
                        @php
                            $statusRaw = $item->status_pengiriman ?? 'Diproses';
                            $isSelesai = in_array($statusRaw, ['Terkirim', 'Selesai']);
                            $isPerjalanan = in_array($statusRaw, ['Di Perjalanan', 'Sedang Dikirim', 'Dikirim']);

                            if ($isSelesai) {
                                $pillClass = 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40';
                                $statusLabel = 'Selesai';
                                $stepIndex = 3;
                            } elseif ($isPerjalanan) {
                                $pillClass = 'bg-sky-500/20 text-sky-300 border-sky-400/40';
                                $statusLabel = 'Di Perjalanan';
                                $stepIndex = 2;
                            } else {
                                $pillClass = 'bg-amber-500/20 text-amber-300 border-amber-400/40';
                                $statusLabel = 'Diproses';
                                $stepIndex = 1;
                            }

                            $penerima = $item->transaksi->customer->nama_customer
                                ?? $item->transaksi->customer->nama
                                ?? '-';
                            $alamat = $item->alamat_pengiriman
                                ?? $item->transaksi->alamat_pengiriman
                                ?? $item->transaksi->alamat_tujuan
                                ?? $item->transaksi->alamat
                                ?? '-';

                            if (!empty($item->wilayah)) {
                                $wilayahTampil = $bersihkanWilayah($item->wilayah);
                            } elseif ($alamat !== '' && $alamat !== '-') {
                                $teksAlamat = strtolower($alamat);
                                $mapWilayah = [
                                    'Temanggung / Parakan / Bulu'            => ['temanggung', 'parakan', 'bulu'],
                                    'Kedu / Kranggan / Tlogomulyo'           => ['kedu', 'kranggan', 'tlogomulyo'],
                                    'Ngadirejo / Selopampang / Pringsurat' => ['ngadirejo', 'selopampang', 'pringsurat'],
                                    'Candiroto / Kaloran / Jumo'           => ['candiroto', 'kaloran', 'jumo'],
                                    'Tretep / Bejen / Gemawang / Wonoboyo' => ['tretep', 'bejen', 'gemawang', 'wonoboyo'],
                                ];
                                $wilayahTampil = 'Luar Kab. Temanggung via J&T';
                                foreach ($mapWilayah as $label => $keywords) {
                                    foreach ($keywords as $kw) {
                                        if (str_contains($teksAlamat, $kw)) {
                                            $wilayahTampil = $label;
                                            break 2;
                                        }
                                    }
                                }
                            } else {
                                $wilayahTampil = '-';
                            }

                            $punyaBukti = !empty($item->bukti_pengiriman);
                            $buktiUrl = $punyaBukti
                                ? asset('storage/' . $item->bukti_pengiriman)
                                : '';
                        @endphp
                        <tr class="row-paket hover:bg-white/5 transition"
                            data-no="{{ $item->no_pengiriman }}"
                            data-search="{{ strtolower(($item->no_pengiriman ?? '') . ' ' . $penerima . ' ' . $wilayahTampil . ' ' . $alamat) }}"
                            data-wilayah="{{ strtolower(trim($wilayahTampil)) }}">
                            <td class="py-4 px-4 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="py-4 px-4 font-bold text-teal-300 whitespace-nowrap">#{{ $item->no_pengiriman }}</td>
                            <td class="py-4 px-4 font-medium whitespace-nowrap">{{ $penerima }}</td>
                            <td class="py-4 px-4">
                                @if ($wilayahTampil !== '-' && $wilayahTampil !== '')
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-medium bg-teal-500/15 text-teal-300 border border-teal-400/30 inline-block">
                                        {{ $wilayahTampil }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 max-w-xs">{{ $alamat }}</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold border whitespace-nowrap inline-block {{ $pillClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if (!$isPerjalanan && !$isSelesai)
                                        <form action="{{ route('karyawan.ubahStatus', $item->no_pengiriman) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status_pengiriman" value="Di Perjalanan">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-sky-700/80 hover:bg-sky-600 border border-sky-400/40 text-white font-semibold text-xs shadow transition inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap">
                                                <i class="fa-solid fa-truck-fast"></i>
                                                <span>Di Perjalanan</span>
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            class="btn-buka-bukti px-3 py-1.5 rounded-lg bg-teal-700/80 hover:bg-teal-600 border border-teal-400/40 text-white font-semibold text-xs shadow transition inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap"
                                            data-no="{{ $item->no_pengiriman }}"
                                            data-penerima="{{ $penerima }}"
                                            data-wilayah="{{ $wilayahTampil }}"
                                            data-alamat="{{ $alamat }}"
                                            data-status-raw="{{ $statusRaw }}"
                                            data-status-label="{{ $statusLabel }}"
                                            data-step="{{ $stepIndex }}"
                                            data-bukti="{{ $buktiUrl }}"
                                            data-punya-bukti="{{ $punyaBukti ? '1' : '0' }}"
                                            data-selesai-url="{{ route('karyawan.prosesSelesai', $item->no_pengiriman) }}"
                                            data-perjalanan-url="{{ route('karyawan.ubahStatus', $item->no_pengiriman) }}">
                                        <i class="fa-solid fa-camera"></i>
                                        <span>{{ $punyaBukti ? 'Lihat / Ganti Bukti' : 'Upload Bukti' }}</span>
                                    </button>

                                    <form action="{{ route('karyawan.prosesSelesai', $item->no_pengiriman) }}" method="POST" class="inline">
                                        @csrf
                                        @if ($punyaBukti)
                                            <button type="submit"
                                                    class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs shadow transition inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap">
                                                <i class="fa-solid fa-check"></i>
                                                <span>Selesai Dikirim</span>
                                            </button>
                                        @else
                                            <button type="button"
                                                    disabled
                                                    title="Upload bukti pengiriman atau foto resi terlebih dahulu"
                                                    class="px-3.5 py-1.5 rounded-lg bg-gray-700/60 border border-gray-600/50 text-gray-400 font-semibold text-xs inline-flex items-center gap-1.5 cursor-not-allowed opacity-60 whitespace-nowrap">
                                                <i class="fa-solid fa-lock"></i>
                                                <span>Selesai Dikirim</span>
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="rowKosongServer">
                            <td colspan="7" class="text-center py-6 text-gray-400">Tidak ada paket yang menunggu konfirmasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 bg-teal-950/40 border-t border-teal-900/40 flex justify-between items-center text-xs text-gray-400">
            <div id="infoJumlahData">Menampilkan {{ count($pengiriman ?? []) }} data paket</div>
        </div>
    </div>

</div>

<div id="modalBuktiKasir"
     style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(0, 0, 0, 0.78); align-items: center; justify-content: center; padding: 16px;">
    <div class="w-full max-w-4xl rounded-3xl bg-gradient-to-br from-[#062538] via-[#051d2d] to-[#03131e] border border-teal-700/50 p-6 md:p-7 shadow-2xl text-gray-100"
         style="max-height: 92vh; overflow-y: auto;">

        <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-teal-800/50">
            <div>
                <h3 class="text-lg md:text-xl font-bold text-white">Detail &amp; Bukti Pengiriman</h3>
                <p class="text-xs text-gray-400 mt-0.5">Alur status: Diproses &rarr; Di Perjalanan &rarr; Selesai</p>
            </div>
            <div class="flex items-center gap-3">
                <span id="modalBadgeStatus"
                      class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300 border border-amber-400/40 whitespace-nowrap">
                    Diproses
                </span>
                <button type="button" id="btnTutupModalX"
                        class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 text-gray-300 hover:text-white flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        {{-- Stepper 3 Tahap Status --}}
        <div class="mt-5 rounded-2xl bg-[#072b3f]/70 border border-teal-800/40 p-4">
            <div class="grid grid-cols-3 gap-3 text-center">
                <div id="stepBox1" class="rounded-xl p-2.5 border border-amber-400/50 bg-amber-500/15">
                    <div class="text-xs font-bold text-amber-300"><i class="fa-solid fa-box-open mr-1"></i> 1. Diproses</div>
                    <p class="text-[11px] text-gray-400 mt-0.5">Paket disiapkan</p>
                </div>
                <div id="stepBox2" class="rounded-xl p-2.5 border border-teal-800/40 bg-[#041929]/60">
                    <div class="text-xs font-bold text-gray-400"><i class="fa-solid fa-truck-fast mr-1"></i> 2. Di Perjalanan</div>
                    <p class="text-[11px] text-gray-400 mt-0.5">Sedang dikirim</p>
                </div>
                <div id="stepBox3" class="rounded-xl p-2.5 border border-teal-800/40 bg-[#041929]/60">
                    <div class="text-xs font-bold text-gray-400"><i class="fa-solid fa-circle-check mr-1"></i> 3. Selesai</div>
                    <p class="text-[11px] text-gray-400 mt-0.5">Bukti tersimpan &amp; selesai</p>
                </div>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <div class="lg:col-span-6 flex flex-col justify-between space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-[#072b3f]/80 border border-teal-800/40 p-4">
                        <p class="text-[11px] text-gray-400 mb-1">Nama Penerima</p>
                        <p id="modalPenerima" class="text-sm font-bold text-white">-</p>
                    </div>
                    <div class="rounded-2xl bg-[#072b3f]/80 border border-teal-800/40 p-4">
                        <p class="text-[11px] text-gray-400 mb-1">No. Pengiriman</p>
                        <p id="modalNoPengiriman" class="text-sm font-bold text-teal-300">-</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#072b3f]/80 border border-teal-800/40 p-4">
                    <p class="text-[11px] text-gray-400 mb-1">Wilayah Pengiriman</p>
                    <p id="modalWilayah" class="text-sm font-bold text-teal-300">-</p>
                </div>

                <div class="rounded-2xl bg-[#072b3f]/80 border border-teal-800/40 p-4">
                    <p class="text-[11px] text-gray-400 mb-1">Alamat Tujuan</p>
                    <p id="modalAlamat" class="text-sm font-bold text-white">-</p>
                </div>
            </div>

            <div class="lg:col-span-6 rounded-2xl bg-[#073342]/75 border border-teal-700/40 p-5 flex flex-col justify-between text-center">
                <div>
                    <h4 class="text-base font-bold text-white">Bukti Pengiriman</h4>
                    <p id="deskripsiBuktiKasir" class="text-xs text-gray-300 mt-1">
                        Unggah foto bukti serah terima / sampai tujuan atau foto resi pengiriman
                    </p>
                </div>

                <form id="formUploadBuktiKasir" method="POST" enctype="multipart/form-data" class="my-4 flex flex-col items-center justify-center gap-2.5">
                    @csrf

                    <a id="linkLihatBuktiKasir" href="#" target="_blank"
                       style="display: none;"
                       class="px-4 py-2 rounded-xl bg-teal-700/90 hover:bg-teal-600 border border-teal-400/40 text-white text-xs font-semibold shadow transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-eye"></i>
                        <span>Lihat Bukti Tersimpan</span>
                    </a>

                    <img id="previewBuktiKasir" src="" alt="Preview Bukti Pengiriman"
                         style="display: none; max-height: 112px;"
                         class="w-auto rounded-xl border border-teal-500/40 object-contain shadow">

                    <label class="px-4 py-2.5 rounded-xl bg-teal-600/80 hover:bg-teal-500 border border-teal-400/40 text-white text-xs font-semibold shadow transition inline-flex items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-upload"></i>
                        <span id="teksTombolFile">Pilih Foto Bukti / Resi</span>
                        <input type="file" id="inputBuktiKasir" name="bukti_pengiriman" accept="image/*" required class="hidden">
                    </label>

                    <p id="namaFileBukti" class="text-[11px] text-teal-200/90 break-all">
                        Belum ada file dipilih
                    </p>

                    <button type="submit"
                            class="w-full mt-1 py-2.5 px-4 rounded-xl bg-teal-500 hover:bg-teal-400 text-[#031c2b] font-bold text-xs shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Bukti Pengiriman</span>
                    </button>
                </form>

                <div class="pt-3 border-t border-teal-800/50 space-y-2">
                    <form id="formSetPerjalananModal" method="POST">
                        @csrf
                        <input type="hidden" name="status_pengiriman" value="Di Perjalanan">
                        <button type="submit" id="btnSetPerjalananModal"
                                class="w-full py-2.5 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-truck-fast"></i>
                            <span>Tandai Di Perjalanan</span>
                        </button>
                    </form>

                    <form id="formSelesaiModal" method="POST">
                        @csrf
                        <button type="submit" id="btnSelesaiModal"
                                class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-check"></i>
                            <span id="teksBtnSelesaiModal">Selesai Dikirim</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-teal-800/50 flex justify-end">
            <button type="button" id="btnBatalModalKasir"
                    class="py-2.5 px-5 rounded-xl bg-rose-600/85 hover:bg-rose-500 text-white font-bold text-xs shadow transition inline-flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
                <span>Tutup</span>
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const actionTemplateBukti = "{{ route('karyawan.uploadBukti', ['no_pengiriman' => '__NO__']) }}";
        const modal = document.getElementById('modalBuktiKasir');
        const form = document.getElementById('formUploadBuktiKasir');

        function bersihkanWilayahJs(teks) {
            return String(teks || '')
                .replace(/\s*\(Rp\s*[\d\.,]+\)/gi, '')
                .trim();
        }

        function updateStepper(stepIndex) {
            const box1 = document.getElementById('stepBox1');
            const box2 = document.getElementById('stepBox2');
            const box3 = document.getElementById('stepBox3');

            const resetClass = 'rounded-xl p-2.5 border border-teal-800/40 bg-[#041929]/60';
            [box1, box2, box3].forEach(b => {
                if (!b) return;
                b.className = resetClass;
                const title = b.querySelector('div');
                if (title) title.className = 'text-xs font-bold text-gray-400';
            });

            if (stepIndex >= 1 && box1) {
                box1.className = 'rounded-xl p-2.5 border border-amber-400/50 bg-amber-500/15';
                box1.querySelector('div').className = 'text-xs font-bold text-amber-300';
            }
            if (stepIndex >= 2 && box2) {
                box2.className = 'rounded-xl p-2.5 border border-sky-400/50 bg-sky-500/15';
                box2.querySelector('div').className = 'text-xs font-bold text-sky-300';
            }
            if (stepIndex >= 3 && box3) {
                box3.className = 'rounded-xl p-2.5 border border-emerald-400/50 bg-emerald-500/15';
                box3.querySelector('div').className = 'text-xs font-bold text-emerald-300';
            }
        }

        function bukaModalDariTombol(btn) {
            if (!btn || !modal || !form) return;

            const noPengiriman = btn.getAttribute('data-no') || '-';
            const penerima = btn.getAttribute('data-penerima') || '-';
            const wilayah = bersihkanWilayahJs(btn.getAttribute('data-wilayah')) || '-';
            const alamat = btn.getAttribute('data-alamat') || '-';
            const statusRaw = btn.getAttribute('data-status-raw') || 'Diproses';
            const statusLabel = btn.getAttribute('data-status-label') || 'Diproses';
            const stepIndex = parseInt(btn.getAttribute('data-step') || '1', 10);
            const buktiUrl = btn.getAttribute('data-bukti') || '';
            const punyaBukti = btn.getAttribute('data-punya-bukti') === '1';
            const selesaiUrl = btn.getAttribute('data-selesai-url') || '#';
            const perjalananUrl = btn.getAttribute('data-perjalanan-url') || '#';

            form.action = actionTemplateBukti.replace('__NO__', encodeURIComponent(noPengiriman));
            document.getElementById('formSetPerjalananModal').action = perjalananUrl;
            document.getElementById('formSelesaiModal').action = selesaiUrl;

            document.getElementById('modalPenerima').textContent = penerima;
            document.getElementById('modalNoPengiriman').textContent = '#' + noPengiriman;
            document.getElementById('modalWilayah').textContent = wilayah;
            document.getElementById('modalAlamat').textContent = alamat;

            const badge = document.getElementById('modalBadgeStatus');
            badge.textContent = statusLabel;
            if (['Terkirim', 'Selesai'].includes(statusRaw)) {
                badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 whitespace-nowrap';
            } else if (['Di Perjalanan', 'Sedang Dikirim', 'Dikirim'].includes(statusRaw)) {
                badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500/20 text-sky-300 border border-sky-400/40 whitespace-nowrap';
            } else {
                badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300 border border-amber-400/40 whitespace-nowrap';
            }

            updateStepper(stepIndex);

            const btnPerjalananModal = document.getElementById('btnSetPerjalananModal');
            if (btnPerjalananModal) {
                const sudahJalanAtauSelesai = stepIndex >= 2;
                btnPerjalananModal.disabled = sudahJalanAtauSelesai;
                btnPerjalananModal.className = sudahJalanAtauSelesai
                    ? 'w-full py-2.5 px-4 rounded-xl bg-gray-700/60 border border-gray-600/50 text-gray-400 font-bold text-xs flex items-center justify-center gap-2 cursor-not-allowed opacity-60'
                    : 'w-full py-2.5 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow transition flex items-center justify-center gap-2 cursor-pointer';
            }

            const btnSelesaiModal = document.getElementById('btnSelesaiModal');
            const teksBtnSelesaiModal = document.getElementById('teksBtnSelesaiModal');
            if (btnSelesaiModal && teksBtnSelesaiModal) {
                if (punyaBukti) {
                    btnSelesaiModal.type = 'submit';
                    btnSelesaiModal.disabled = false;
                    btnSelesaiModal.className = 'w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-lg transition flex items-center justify-center gap-2 cursor-pointer';
                    teksBtnSelesaiModal.textContent = 'Selesai Dikirim';
                } else {
                    btnSelesaiModal.type = 'button';
                    btnSelesaiModal.disabled = true;
                    btnSelesaiModal.className = 'w-full py-2.5 px-4 rounded-xl bg-gray-700/60 border border-gray-600/50 text-gray-400 font-bold text-xs flex items-center justify-center gap-2 cursor-not-allowed opacity-60';
                    teksBtnSelesaiModal.textContent = 'Selesai Dikirim (Upload Bukti Dulu)';
                }
            }

            const inputFile = document.getElementById('inputBuktiKasir');
            const preview = document.getElementById('previewBuktiKasir');
            const linkLihat = document.getElementById('linkLihatBuktiKasir');
            const deskripsi = document.getElementById('deskripsiBuktiKasir');
            const namaFile = document.getElementById('namaFileBukti');
            const teksTombolFile = document.getElementById('teksTombolFile');

            inputFile.value = '';
            if (buktiUrl) {
                linkLihat.href = buktiUrl;
                linkLihat.style.display = 'inline-flex';
                preview.src = buktiUrl;
                preview.style.display = 'block';
                deskripsi.textContent = 'Bukti pengiriman / foto resi telah tersimpan untuk paket ini';
                namaFile.textContent = 'Pilih file baru jika ingin mengganti bukti';
                teksTombolFile.textContent = 'Ganti Foto Bukti / Resi';
            } else {
                linkLihat.href = '#';
                linkLihat.style.display = 'none';
                preview.src = '';
                preview.style.display = 'none';
                deskripsi.textContent = 'Unggah foto bukti serah terima / sampai tujuan atau foto resi pengiriman';
                namaFile.textContent = 'Belum ada file dipilih';
                teksTombolFile.textContent = 'Pilih Foto Bukti / Resi';
            }

            modal.style.display = 'flex';
        }

        function tutupModal() {
            if (modal) {
                modal.style.display = 'none';
            }
        }

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-buka-bukti');
            if (btn) {
                bukaModalDariTombol(btn);
            }
        });

        const btnX = document.getElementById('btnTutupModalX');
        const btnBatal = document.getElementById('btnBatalModalKasir');
        if (btnX) btnX.addEventListener('click', tutupModal);
        if (btnBatal) btnBatal.addEventListener('click', tutupModal);

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    tutupModal();
                }
            });
        }

        const inputBukti = document.getElementById('inputBuktiKasir');
        if (inputBukti) {
            inputBukti.addEventListener('change', function (e) {
                const file = e.target.files && e.target.files[0];
                const preview = document.getElementById('previewBuktiKasir');
                const namaFile = document.getElementById('namaFileBukti');

                if (file) {
                    namaFile.textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        preview.src = ev.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        const searchInput = document.getElementById('filterSearch');
        const wilayahSelect = document.getElementById('filterWilayah');
        const tbody = document.getElementById('tabelKonfirmasiBody');
        const rows = tbody ? Array.from(tbody.querySelectorAll('.row-paket')) : [];
        const infoText = document.getElementById('infoJumlahData');

        if (wilayahSelect && rows.length > 0) {
            const existingValues = new Set(Array.from(wilayahSelect.options).map(opt => opt.value));
            const extraWilayah = new Set();
            rows.forEach(function (row) {
                const w = bersihkanWilayahJs(row.getAttribute('data-wilayah')).toLowerCase();
                if (w && w !== '-' && !existingValues.has(w)) {
                    extraWilayah.add(w);
                }
            });
            Array.from(extraWilayah).sort().forEach(function (w) {
                const opt = document.createElement('option');
                opt.value = w;
                opt.textContent = w;
                wilayahSelect.appendChild(opt);
            });
        }

        let emptyFilterRow = document.getElementById('rowKosongFilter');
        if (!emptyFilterRow && tbody) {
            emptyFilterRow = document.createElement('tr');
            emptyFilterRow.id = 'rowKosongFilter';
            emptyFilterRow.style.display = 'none';
            emptyFilterRow.innerHTML = '<td colspan="7" class="text-center py-6 text-gray-400">Tidak ada paket yang cocok dengan filter.</td>';
            tbody.appendChild(emptyFilterRow);
        }

        function terapkanFilter() {
            if (!searchInput || !wilayahSelect) return;
            const keyword = (searchInput.value || '').toLowerCase().trim();
            const selectedWilayah = bersihkanWilayahJs(wilayahSelect.value).toLowerCase();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const searchData = row.getAttribute('data-search') || '';
                const rowWilayah = bersihkanWilayahJs(row.getAttribute('data-wilayah')).toLowerCase();

                const matchSearch = !keyword || searchData.includes(keyword);
                const matchWilayah = !selectedWilayah || rowWilayah === selectedWilayah;

                if (matchSearch && matchWilayah) {
                    row.style.display = '';
                    visibleCount++;
                    const noCell = row.querySelector('td:first-child');
                    if (noCell) {
                        noCell.textContent = visibleCount;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            if (rows.length > 0 && emptyFilterRow) {
                emptyFilterRow.style.display = visibleCount === 0 ? '' : 'none';
            }

            if (infoText) {
                infoText.textContent = 'Menampilkan ' + visibleCount + ' data paket';
            }
        }

        if (searchInput) searchInput.addEventListener('input', terapkanFilter);
        if (wilayahSelect) wilayahSelect.addEventListener('change', terapkanFilter);
        terapkanFilter();

        const urlParams = new URLSearchParams(window.location.search);
        const targetNomor = (urlParams.get('nomor') || '').trim();
        const autoBukti = urlParams.get('bukti') === '1';

        if (targetNomor && autoBukti) {
            const targetRow = rows.find(r => (r.getAttribute('data-no') || '').trim() === targetNomor);
            if (targetRow) {
                const btnBuka = targetRow.querySelector('.btn-buka-bukti');
                if (btnBuka) {
                    bukaModalDariTombol(btnBuka);
                }
            }
        }
    })();
</script>
@endsection