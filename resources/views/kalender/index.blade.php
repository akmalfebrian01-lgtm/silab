@extends('layouts.app')
@section('title', 'Kalender Lab')

@php
    $tinggiJam = 56;
    $awal = $hariGrid->first()['tanggal'];
    $akhir = $hariGrid->last()['tanggal'];
    $url = fn($tgl) => route('kalender.index', array_filter(['tanggal' => $tgl->format('Y-m-d'), 'lokasi' => $lab]));
    $bisaDipilih = !$hariPilihan['tanggal']->lt(today());
@endphp

@push('styles')
<style>
    .kal { display: grid; grid-template-columns: 56px repeat({{ $hariGrid->count() }}, minmax(110px, 1fr)); overflow-x: auto; }
    .kal-kepala { padding: 10px 4px; text-align: center; border-bottom: 1px solid #dee2e6; }
    .kal-kepala.hari-ini { color: #0b86c8; border-bottom: 3px solid #0b86c8; }
    .kal-jam { position: relative; font-size: .75rem; color: #6c757d; }
    .kal-jam span { position: absolute; right: 8px; }
    .kal-hari { position: relative; border-left: 1px solid #e9ecef;
        background: repeating-linear-gradient(to bottom, #e9ecef 0 1px, transparent 1px {{ $tinggiJam }}px); }
    .kal-hari.hari-ini { background-color: #f2f9fd; }
    .kal-kosong { position: absolute; left: 0; right: 0; display: flex; align-items: center; justify-content: center;
        color: #0b86c8; font-size: .75rem; text-decoration: none; overflow: hidden; }
    .kal-kosong span { opacity: 0; }
    .kal-kosong:hover, .kal-kosong:focus-visible { background: rgba(11, 134, 200, .12); }
    .kal-kosong:hover span, .kal-kosong:focus-visible span { opacity: 1; }
    .kal-acara { border: 0; border-left: 4px solid #075985; border-radius: 6px; background: #0b76b0; color: #fff; text-align: left;
        font-size: .75rem; line-height: 1.3; padding: 4px 6px; overflow: hidden; overflow-wrap: anywhere; }
    .kal-acara.menunggu { background: #ffe69c; border-left-color: #d39e00; color: #4d3800; }
    .kal-acara:hover, .kal-acara:focus-visible { filter: brightness(.93); }
    .kal-hari .kal-acara { position: absolute; z-index: 1; }
    .kal-daftar .kal-acara { font-size: .9rem; padding: 10px 12px; }
    .kal-warna { display: inline-block; width: 14px; height: 14px; border-radius: 3px; vertical-align: -2px; }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="mb-0 text-dark fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i> Kalender Lab</h2>
    <form method="GET" action="{{ route('kalender.index') }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
        <select name="lokasi" class="form-select" aria-label="Pilih laboratorium" onchange="this.form.submit()">
            <option value="">Semua lab</option>
            @foreach($labOptions as $value => $label)
                <option value="{{ $value }}" @selected($lab === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body">
        {{-- Laptop: satu minggu --}}
        <div class="d-none d-lg-block">
            <div class="d-flex align-items-center gap-2 mb-3">
                <a href="{{ $url($tanggal->copy()->subWeek()) }}" class="btn btn-light border btn-sm" aria-label="Minggu sebelumnya"><i class="fas fa-chevron-left"></i></a>
                <a href="{{ $url($tanggal->copy()->addWeek()) }}" class="btn btn-light border btn-sm" aria-label="Minggu berikutnya"><i class="fas fa-chevron-right"></i></a>
                <a href="{{ $url(today()) }}" class="btn btn-light border btn-sm">Hari ini</a>
                <span class="fw-bold ms-2">{{ $awal->translatedFormat($awal->isSameMonth($akhir) ? 'd' : ($awal->isSameYear($akhir) ? 'd F' : 'd F Y')) }} - {{ $akhir->translatedFormat('d F Y') }}</span>
            </div>

            <div class="kal">
                <div class="kal-kepala"></div>
                @foreach($hariGrid as $h)
                    <div class="kal-kepala {{ $h['tanggal']->isToday() ? 'hari-ini' : '' }}"><span class="small">{{ $h['tanggal']->translatedFormat('l') }}</span><br><strong>{{ $h['tanggal']->format('d') }}</strong></div>
                @endforeach

                <div class="kal-jam" style="height: {{ ($jamAkhir - $jamAwal) * $tinggiJam }}px">
                    @for($j = $jamAwal; $j < $jamAkhir; $j++)
                        <span style="top: {{ ($j - $jamAwal) * $tinggiJam }}px">{{ sprintf('%02d:00', $j) }}</span>
                    @endfor
                </div>
                @foreach($hariGrid as $h)
                    <div class="kal-hari {{ $h['tanggal']->isToday() ? 'hari-ini' : '' }}">
                        @foreach($h['kosong'] as $k)
                            <a href="{{ $k['url'] }}" class="kal-kosong" title="{{ $k['jam'] }}" aria-label="Isi {{ $h['tanggal']->translatedFormat('l d F') }} {{ $k['jam'] }}"
                               style="top: {{ ($k['mulai'] / 60 - $jamAwal) * $tinggiJam }}px; height: {{ ($k['selesai'] - $k['mulai']) / 60 * $tinggiJam }}px"><span>+ {{ $k['jam'] }}</span></a>
                        @endforeach
                        @foreach($h['acara'] as $a)
                            {{-- Tanpa pilihan lab, sisakan celah di kanan supaya jamnya tetap bisa diklik --}}
                            @php $lebar = '(100% - ' . ($lab ? 4 : 18) . 'px) / ' . $a['jumlah_jalur']; @endphp
                            <button type="button" class="kal-acara {{ $a['status'] === 'Menunggu' ? 'menunggu' : '' }}" data-acara="{{ json_encode($a) }}" title="{{ $a['judul'] }}, {{ $a['lab'] }}, {{ $a['jam'] }}"
                                style="top: {{ ($a['mulai'] / 60 - $jamAwal) * $tinggiJam + 1 }}px; height: {{ max(($a['selesai'] - $a['mulai']) / 60 * $tinggiJam - 2, 18) }}px; left: calc({{ $lebar }} * {{ $a['jalur'] }} + 2px); width: calc({{ $lebar }} - 2px); display: flex; flex-direction: column;">
                                <strong>{{ $a['judul'] }}</strong>
                                @if($a['selesai'] - $a['mulai'] >= 45)<span>{{ $a['lab'] }}</span>@endif
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- HP: satu hari --}}
        <div class="d-lg-none kal-daftar">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ $url($tanggal->copy()->subDay()) }}" class="btn btn-light border" aria-label="Hari sebelumnya"><i class="fas fa-chevron-left"></i></a>
                <span class="fw-bold text-center">{{ $tanggal->translatedFormat('l, d M Y') }}
                    @unless($tanggal->isToday())<br><a href="{{ $url(today()) }}" class="small fw-normal">Ke hari ini</a>@endunless
                </span>
                <a href="{{ $url($tanggal->copy()->addDay()) }}" class="btn btn-light border" aria-label="Hari berikutnya"><i class="fas fa-chevron-right"></i></a>
            </div>
            @forelse($hariPilihan['acara'] as $a)
                <button type="button" class="kal-acara d-block w-100 mb-2 {{ $a['status'] === 'Menunggu' ? 'menunggu' : '' }}" data-acara="{{ json_encode($a) }}">
                    {{ $a['jam'] }}<br><strong>{{ $a['judul'] }}</strong><br>{{ $a['lab'] }}
                </button>
            @empty
                <p class="text-muted text-center py-4 mb-0">Belum ada pemakaian lab di hari ini.</p>
            @endforelse
            @if($bisaDipilih)
                <a href="{{ route($rute, array_filter(['tanggal' => $tanggal->format('Y-m-d'), 'lokasi' => $lab])) }}" class="btn btn-primary-custom w-100 rounded-pill mt-2"><i class="fas fa-plus me-1"></i> {{ $role === 'admin' ? 'Tambah Jadwal' : 'Booking' }} di tanggal ini</a>
            @endif
        </div>

        <div class="d-flex flex-wrap gap-3 small text-muted mt-3">
            <span><i class="kal-warna" style="background: #0b76b0"></i> Terisi</span>
            <span><i class="kal-warna" style="background: #ffe69c; border: 1px solid #d39e00"></i> Menunggu persetujuan</span>
            <span class="d-none d-lg-inline">Klik jam kosong untuk {{ $role === 'admin' ? 'menambah jadwal' : 'booking' }}.</span>
        </div>
    </div>
</div>

<div class="modal fade" id="detailAcara" tabindex="-1" aria-labelledby="detailJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="detailJudul"></h5>
                    <span class="text-muted" id="detailLab"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body"><dl class="row mb-0" id="detailIsi"></dl></div>
            <div class="modal-footer" id="detailKaki"><a class="btn btn-primary-custom rounded-pill px-3" id="detailLink"></a></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-acara]').forEach(tombol => tombol.addEventListener('click', () => {
    const acara = JSON.parse(tombol.dataset.acara);
    const isi = document.getElementById('detailIsi');

    document.getElementById('detailJudul').textContent = acara.judul;
    document.getElementById('detailLab').textContent = acara.lab;
    isi.replaceChildren(...Object.entries(acara.detail).flatMap(([label, nilai]) => {
        const dt = document.createElement('dt');
        const dd = document.createElement('dd');
        dt.className = 'col-4 text-secondary';
        dd.className = 'col-8';
        dt.textContent = label;
        dd.textContent = nilai;
        return [dt, dd];
    }));

    document.getElementById('detailKaki').classList.toggle('d-none', !acara.link);
    if (acara.link) {
        const link = document.getElementById('detailLink');
        [link.textContent, link.href] = acara.link;
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('detailAcara')).show();
}));
</script>
@endpush
