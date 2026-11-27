@extends('layouts.app')

@section('content')
    <div class="page-header ph-redesign">
        <div class="ph-container">
            <div class="ph-left">
                <ul class="ph-breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="fa fa-home"></i> Dashboard</a></li>
                    <li class="active">Komplain Vendor</li>
                </ul>
                <h3 class="ph-title">
                    <i class="fa fa-exclamation-triangle"></i>
                    Komplain Vendor
                </h3>
                <p class="ph-subtitle">
                    Daftar formulir evaluasi BMHP umum yang masuk.
                </p>
            </div>
            <div class="ph-right">
                <div class="ph-icon">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-0">List Komplain</h4>
                        <small class="card-text text-muted">
                            Formulir diisi tanpa login melalui <a href="{{ route('komplain.form') }}" target="_blank">form
                                publik</a>.
                        </small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1">Status</label>
                            <select id="filterStatus" class="form-select">
                                <option value="">Semua Status</option>
                                @foreach ($statusList as $status)
                                    <option value="{{ $status }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1">Unit</label>
                            <select id="filterUnit" class="form-select">
                                <option value="">Semua Unit</option>
                                @foreach ($unitList as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                            <input type="date" id="filterTanggalAwal" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                            <input type="date" id="filterTanggalAkhir" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btnResetFilter" class="btn btn-secondary w-100">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table datanew cell-border compact stripe" id="komplainTable" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nomor</th>
                                    <th>Tanggal</th>
                                    <th>Pelapor</th>
                                    <th>Unit Kerja</th>
                                    <th>Barang</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            function loadDataTable() {
                $('#komplainTable').DataTable({
                    responsive: true,
                    serverSide: true,
                    processing: true,
                    bDestroy: true,
                    ajax: {
                        url: "{{ route('komplain.index') }}",
                        data: function(d) {
                            d.status = $('#filterStatus').val();
                            d.unit = $('#filterUnit').val();
                            d.tanggal_awal = $('#filterTanggalAwal').val();
                            d.tanggal_akhir = $('#filterTanggalAkhir').val();
                        }
                    },
                    language: {
                        processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Memuat...</span>',
                        paginate: {
                            next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                            previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'KodeKomplain',
                            name: 'KodeKomplain'
                        },
                        {
                            data: 'Tanggal',
                            name: 'Tanggal'
                        },
                        {
                            data: 'NamaPelapor',
                            name: 'NamaPelapor'
                        },
                        {
                            data: 'UnitKerja',
                            name: 'UnitKerja'
                        },
                        {
                            data: 'NamaBarang',
                            name: 'NamaBarang'
                        },
                        {
                            data: 'StatusBadge',
                            name: 'Status'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            }

            $('#filterStatus, #filterUnit, #filterTanggalAwal, #filterTanggalAkhir').on('change', function() {
                $('#komplainTable').DataTable().ajax.reload();
            });

            $('#btnResetFilter').on('click', function() {
                $('#filterStatus').val('');
                $('#filterUnit').val('');
                $('#filterTanggalAwal').val('');
                $('#filterTanggalAkhir').val('');
                $('#komplainTable').DataTable().ajax.reload();
            });

            loadDataTable();

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#2563eb'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#dc2626'
                });
            @endif
        });
    </script>
@endpush
