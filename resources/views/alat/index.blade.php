@extends('layouts.app')
@section('title', 'Data Alat Laboratorium')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-toolbox text-primary me-2"></i> Data Alat
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none fw-medium text-muted">PERANGKAT LABOR</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">ALAT</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i> Daftar Alat Laboratorium</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-dark btn-sm px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#bulkQrModal">
                <i class="fas fa-qrcode me-1 text-primary"></i> Cetak Semua Stiker QR
            </button>
            <a href="{{ route('alat.create') }}" class="btn btn-primary-custom btn-sm px-3 rounded-pill shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Alat
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Kode Alat</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Keterangan</th>
                        <th width="18%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alats as $index => $alat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-medium">
                            <span class="badge bg-light text-dark border">{{ $alat->kode_alat }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($alat->foto)
                                    <img src="{{ asset('storage/' . $alat->foto) }}" alt="Foto" width="30" height="30" class="rounded-circle me-2 object-fit-cover shadow-sm">
                                @else
                                    <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 30px; height: 30px;">
                                        <i class="fas fa-wrench" style="font-size: 12px;"></i>
                                    </div>
                                @endif
                                <span class="fw-semibold">{{ $alat->nama_alat }}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2">{{ $alat->jumlah }} Unit</span></td>
                        <td>
                            @if($alat->kondisi == 'Bagus')
                                <span class="badge bg-success bg-opacity-75 px-2 py-1"><i class="fas fa-check-circle me-1"></i> {{ $alat->kondisi }}</span>
                            @else
                                <span class="badge bg-danger bg-opacity-75 px-2 py-1"><i class="fas fa-times-circle me-1"></i> {{ $alat->kondisi }}</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($alat->keterangan, 30) }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-info btn-sm text-white rounded shadow-sm" title="Lihat & Cetak Label QR" 
                                onclick="openQrModal('{{ $alat->kode_alat }}', '{{ addslashes($alat->nama_alat) }}', '{{ $alat->kondisi }}', '{{ $alat->jumlah }}')">
                                <i class="fas fa-qrcode"></i>
                            </button>
                            <a href="{{ route('alat.edit', $alat->id) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $alat->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $alat->id }}" action="{{ route('alat.destroy', $alat->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Single QR Code Label -->
<div class="modal fade" id="singleQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-qrcode me-2"></i> Label QR Inventaris Alat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div id="printableSingleLabel" class="border border-2 border-dark rounded-3 p-3 bg-white mx-auto shadow-sm" style="max-width: 340px;">
                    <div class="d-flex align-items-center justify-content-center pb-2 border-bottom border-2 border-dark mb-3">
                        <i class="fas fa-flask text-primary fs-4 me-2"></i>
                        <div class="text-start">
                            <div class="fw-bold small text-uppercase" style="letter-spacing: 0.5px;">LABORATORIUM IPA - SILAB</div>
                            <small class="text-muted" style="font-size: 10px;">INVENTORY ASSET LABEL</small>
                        </div>
                    </div>
                    <div class="my-2">
                        <img id="modalQrImage" src="" alt="QR Code" class="img-fluid rounded border p-1" style="width: 150px; height: 150px;">
                    </div>
                    <div class="mt-2 text-start small">
                        <div class="row g-1">
                            <div class="col-4 text-muted fw-bold">KODE:</div>
                            <div class="col-8 fw-bold text-dark font-monospace" id="modalQrKode">-</div>
                            <div class="col-4 text-muted fw-bold">NAMA:</div>
                            <div class="col-8 fw-bold text-dark" id="modalQrNama">-</div>
                            <div class="col-4 text-muted fw-bold">KONDISI:</div>
                            <div class="col-8" id="modalQrKondisi">-</div>
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-top border-1 border-secondary text-muted" style="font-size: 9px;">
                        Scan QR Code untuk verifikasi data aset di Sistem SILAB
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Cocok dicetak pada stiker label inventaris</small>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" onclick="printSingleLabel()">
                        <i class="fas fa-print me-1"></i> Cetak Stiker
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bulk QR Code Labels -->
<div class="modal fade" id="bulkQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-tags me-2"></i> Lembar Cetak Label Stiker QR Semua Alat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="alert alert-info border-0 shadow-sm rounded-3 py-2 px-3 small d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <i class="fas fa-lightbulb me-2"></i>
                        Format kisi (grid) siap dicetak langsung pada kertas stiker label A4 untuk ditempelkan pada fisik alat laboratorium.
                    </div>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm" onclick="printBulkLabels()">
                        <i class="fas fa-print me-1"></i> Cetak Lembar Label (A4)
                    </button>
                </div>

                <div id="printableBulkArea" class="row g-3 p-3 bg-white rounded-3 border">
                    @forelse($alats as $item)
                    <div class="col-md-4 col-sm-6">
                        <div class="border border-2 border-dark rounded-3 p-2 bg-white text-center h-100 position-relative">
                            <div class="d-flex align-items-center justify-content-center pb-1 border-bottom border-1 border-dark mb-2">
                                <i class="fas fa-flask text-primary me-1" style="font-size: 12px;"></i>
                                <span class="fw-bold" style="font-size: 11px;">SILAB INVENTORY</span>
                            </div>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode($item->kode_alat . ' - ' . $item->nama_alat) }}" 
                                 alt="QR" class="img-fluid border p-1 rounded mb-1" style="width: 100px; height: 100px;">
                            <div class="font-monospace fw-bold small text-dark">{{ $item->kode_alat }}</div>
                            <div class="fw-semibold text-truncate small px-1" title="{{ $item->nama_alat }}">{{ $item->nama_alat }}</div>
                            <div class="d-flex justify-content-between px-2 pt-1 border-top mt-1" style="font-size: 10px;">
                                <span class="text-muted">Kondisi:</span>
                                <span class="fw-bold {{ $item->kondisi == 'Bagus' ? 'text-success' : 'text-danger' }}">{{ $item->kondisi }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-4 text-muted">Belum ada alat laboratorium yang terdaftar.</div>
                    @endforelse
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold" onclick="printBulkLabels()">
                    <i class="fas fa-print me-1"></i> Cetak Semua (A4)
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openQrModal(kode, nama, kondisi, jumlah) {
        var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent(kode + ' - ' + nama);
        $('#modalQrImage').attr('src', qrUrl);
        $('#modalQrKode').text(kode);
        $('#modalQrNama').text(nama);
        var kondisiHtml = kondisi === 'Bagus' 
            ? '<span class="badge bg-success bg-opacity-75">Bagus</span>' 
            : '<span class="badge bg-danger bg-opacity-75">Rusak</span>';
        $('#modalQrKondisi').html(kondisiHtml + ' (' + jumlah + ' Unit)');
        
        var modal = new bootstrap.Modal(document.getElementById('singleQrModal'));
        modal.show();
    }

    function printSingleLabel() {
        var content = document.getElementById('printableSingleLabel').outerHTML;
        var printWindow = window.open('', '', 'width=600,height=600');
        printWindow.document.write('<html><head><title>Cetak Label QR - ' + $('#modalQrKode').text() + '</title>');
        printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">');
        printWindow.document.write('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">');
        printWindow.document.write('<style>body{display:flex;align-items:center;justify-content:center;height:100vh;margin:0;padding:20px;font-family:sans-serif;} @media print{body{-webkit-print-color-adjust:exact;}}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(content);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(function() {
            printWindow.print();
            printWindow.close();
        }, 500);
    }

    function printBulkLabels() {
        var content = document.getElementById('printableBulkArea').innerHTML;
        var printWindow = window.open('', '', 'width=900,height=800');
        printWindow.document.write('<html><head><title>Cetak Stiker Label Inventaris A4 - SILAB</title>');
        printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">');
        printWindow.document.write('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">');
        printWindow.document.write('<style>body{padding:20px;font-family:sans-serif;} @media print{@page{size:A4 portrait;margin:1cm;} body{-webkit-print-color-adjust:exact;}}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<h4 class="text-center fw-bold mb-3 pb-2 border-bottom">LEMBAR STIKER LABEL QR ALAT LABORATORIUM - SILAB</h4>');
        printWindow.document.write('<div class="row g-3">' + content + '</div>');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(function() {
            printWindow.print();
            printWindow.close();
        }, 500);
    }
</script>
@endpush
@endsection
