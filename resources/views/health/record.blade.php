@extends('layouts.admin.tabler')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <div class="page-pretitle"></div>
                    <h2 class="page-title" style="font-size: 1.7rem">Record Kesehatan & Presensi Karyawan</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            {{-- Kolom Pencarian --}}
            <div class="row">
                <div class="col-12">
                    <form action="/health/record" method="get" autocomplete="off" id="formFilter">
                        <div class="row">
                            <div class="col-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-event">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3l0 4" />
                                            <path d="M8 3l0 4" />
                                            <path d="M4 11l16 0" />
                                            <path d="M8 15h2v2h-2z" />
                                        </svg>
                                    </span>
                                    <input class="form-control" value="{{ Request('dari') }}" id="dari" type="text"
                                        name="dari" placeholder="Tanggal Mulai" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-event">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3l0 4" />
                                            <path d="M8 3l0 4" />
                                            <path d="M4 11l16 0" />
                                            <path d="M8 15h2v2h-2z" />
                                        </svg>
                                    </span>
                                    <input class="form-control" value="{{ Request('sampai') }}" id="sampai"
                                        type="text" name="sampai" placeholder="Tanggal Selesai" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-barcode">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                            <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                            <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                            <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                            <path d="M5 11h1v2h-1z" />
                                            <path d="M10 11l0 2" />
                                            <path d="M14 11h1v2h-1z" />
                                            <path d="M19 11l0 2" />
                                        </svg>
                                    </span>
                                    <input class="form-control" value="{{ Request('id_karyawan') }}" id="id_karyawan"
                                        type="text" name="id_karyawan" placeholder="NIK" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                        </svg>
                                    </span>
                                    <input class="form-control" value="{{ Request('nama') }}" id="nama"
                                        type="text" name="nama" placeholder="Nama Karyawan" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <select name="status" id="status" class="form-select">
                                        <option value="">Pilih Status Kesehatan</option>
                                        <option value="sehat" {{ Request('status') === 'sehat' ? 'selected' : '' }}>
                                            Sehat</option>
                                        <option value="sakit" {{ Request('status') === 'sakit' ? 'selected' : '' }}>
                                            Sakit</option>
                                        <option value="pulang_cepat"
                                            {{ Request('status') === 'pulang_cepat' ? 'selected' : '' }}>
                                            Pulang Cepat</option>
                                        <option value="belum_absen"
                                            {{ Request('status') === 'belum_absen' ? 'selected' : '' }}>
                                            Belum Absen</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <button class="btn btn-primary" type="submit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                            <path d="M21 21l-6 -6" />
                                        </svg>
                                        Cari Data
                                    </button>
                                    <a href="/health/record" class="btn btn-danger ms-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-refresh">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                        </svg>
                                        Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- Kolom Data --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr style="text-align: center">
                                        <th style="align-content: center">No.</th>
                                        <th style="align-content: center">NIK</th>
                                        <th style="align-content: center">Nama Karyawan</th>
                                        <th style="align-content: center">Department</th>
                                        {{-- <th style="align-content: center">Tanggal</th> --}}
                                        <th style="align-content: center">Status Kesehatan</th>
                                        <th style="align-content: center">Deskripsi</th>
                                        <th style="align-content: center">Waktu Input</th>
                                        <th style="align-content: center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($healthstatus as $no => $d)
                                        <tr>
                                            <td style="align-content: center;text-align:center">
                                                {{ $no + 1 + $healthstatus->firstItem() - 1 }}
                                            </td>
                                            <td style="align-content: center;text-align:center">
                                                {{ $d->id_karyawan }}
                                            </td>
                                            <td style="align-content: center;text-align:center">
                                                {{ $d->nama }}
                                            </td>
                                            <td style="align-content: center;text-align:center">
                                                {{ $d->department }}
                                            </td>
                                            {{-- <td style="align-content: center;text-align:center">
                                                {{ date('d/m/Y', strtotime($d->date)) }}
                                            </td> --}}
                                            <td style="align-content: center;text-align:center">
                                                @if ($d->status == 'sehat')
                                                    <span class="badge bg-success">Sehat</span>
                                                @elseif ($d->status == 'sakit')
                                                    <span class="badge bg-warning">Sakit</span>
                                                @elseif ($d->status == 'pulang_cepat')
                                                    <span class="badge bg-danger">Pulang Cepat</span>
                                                @elseif ($d->status == 'belum_absen')
                                                    <span class="badge bg-secondary">Belum Absen</span>
                                                @else
                                                    <span class="badge bg-light">{{ $d->status }}</span>
                                                @endif
                                            </td>
                                            <td style="align-content: center">
                                                {{ $d->description ?? '-' }}
                                            </td>
                                            <td style="align-content: center;text-align:center">
                                                {{ date('d/m/Y H:i', strtotime($d->created_at)) }}
                                            </td>
                                            <td style="align-content: center;text-align:center">
                                                <a href="#" class="btn btn-sm btn-info btn-detail"
                                                    data-id="{{ $d->id }}" data-nik="{{ $d->id_karyawan }}"
                                                    data-nama="{{ $d->nama }}"
                                                    data-department="{{ $d->department }}"
                                                    data-date="{{ $d->date }}" data-status="{{ $d->status }}"
                                                    data-description="{{ $d->description }}"
                                                    data-created="{{ $d->created_at }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                        <path
                                                            d="M21 12c-2.4 4.03 -6.4 7 -9 7s-6.6 -2.97 -9 -7c2.4 -4.03 6.4 -7 9 -7s6.6 2.97 9 7" />
                                                    </svg>
                                                    Detail
                                                </a>
                                                <a href="#" class="btn btn-sm btn-warning btn-edit"
                                                    data-id="{{ $d->id }}" data-nik="{{ $d->id_karyawan }}"
                                                    data-status="{{ $d->status }}"
                                                    data-description="{{ $d->description }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                        <path
                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                        <path d="M16 5l3 3" />
                                                    </svg>
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col mt-3">
                                    <div class="d-flex justify-content-center">
                                        {{ $healthstatus->links('vendor.pagination.simple-bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail -->
        <div class="modal modal-blur fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-center modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Health Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">NIK:</label>
                                    <p id="detail-nik" class="form-control-plaintext"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama:</label>
                                    <p id="detail-nama" class="form-control-plaintext"></p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Department:</label>
                                    <p id="detail-department" class="form-control-plaintext"></p>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal:</label>
                                    <p id="detail-date" class="form-control-plaintext"></p>
                                </div>
                            </div> --}}
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status:</label>
                                    <p id="detail-status" class="form-control-plaintext"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Waktu Input:</label>
                                    <p id="detail-created" class="form-control-plaintext"></p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi:</label>
                                    <p id="detail-description" class="form-control-plaintext"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal modal-blur fade" id="modal-edit" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-center modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Health Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="/health/updaterecord" method="POST" id="form-edit">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" id="edit-id">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label">NIK</label>
                                        <input type="text" id="edit-nik" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Status Kesehatan</label>
                                        <select name="status" id="edit-status" class="form-select" required>
                                            <option value="">Pilih Status</option>
                                            <option value="sehat">Sehat</option>
                                            <option value="sakit">Sakit</option>
                                            <option value="pulang_cepat">Pulang Cepat</option>
                                            <option value="belum_absen">Belum Absen</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="description" id="edit-description" class="form-control" rows="3"
                                            placeholder="Masukkan deskripsi..."></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="form-group">
                                        <button class="btn btn-primary w-100" type="submit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-device-floppy">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                <path d="M14 4l0 4l-6 0l0 -4" />
                                            </svg>
                                            Update
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscript')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

    <script>
        $(document).ready(function() {
            console.log('Document ready - initializing health status page...');

            // Inisialisasi datepicker
            try {
                $("#dari, #sampai").datepicker({
                    autoclose: true,
                    todayHighlight: true,
                    format: 'yyyy-mm-dd',
                    orientation: 'bottom auto',
                    container: 'body'
                });
                console.log('Datepicker initialized successfully');
            } catch (error) {
                console.error('Error initializing datepicker:', error);
            }

            // Modal Detail
            $(".btn-detail").click(function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const nik = $(this).data('nik');
                const nama = $(this).data('nama');
                const department = $(this).data('department');
                const date = $(this).data('date');
                const status = $(this).data('status');
                const description = $(this).data('description');
                const created = $(this).data('created');

                console.log('Detail button clicked:', {
                    id,
                    nik,
                    nama,
                    department,
                    date,
                    status,
                    description,
                    created
                });

                // Set data ke modal detail
                $("#detail-nik").text(nik);
                $("#detail-nama").text(nama);
                $("#detail-department").text(department);
                // $("#detail-date").text(new Date(date).toLocaleDateString('id-ID'));

                // Format status dengan badge
                let statusBadge = '';
                switch (status) {
                    case 'sehat':
                        statusBadge = '<span class="badge bg-success">Sehat</span>';
                        break;
                    case 'sakit':
                        statusBadge = '<span class="badge bg-warning">Sakit</span>';
                        break;
                    case 'pulang_cepat':
                        statusBadge = '<span class="badge bg-danger">Pulang Cepat</span>';
                        break;
                    case 'belum_absen':
                        statusBadge = '<span class="badge bg-secondary">Belum Absen</span>';
                        break;
                    default:
                        statusBadge = '<span class="badge bg-light">' + status + '</span>';
                }
                $("#detail-status").html(statusBadge);

                $("#detail-description").text(description || '-');
                $("#detail-created").text(new Date(created).toLocaleString('id-ID'));

                // Show modal
                $("#modal-detail").modal("show");
            });

            // Modal Edit
            $(".btn-edit").click(function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const nik = $(this).data('nik');
                const status = $(this).data('status');
                const description = $(this).data('description');

                console.log('Edit button clicked:', {
                    id,
                    nik,
                    status,
                    description
                });

                // Set data ke modal edit
                $("#edit-id").val(id);
                $("#edit-nik").val(nik);
                $("#edit-status").val(status);
                $("#edit-description").val(description || '');

                // Show modal
                $("#modal-edit").modal("show");
            });

            // Form validation untuk edit
            $("#form-edit").on('submit', function(e) {
                const status = $("#edit-status").val();

                if (!status) {
                    e.preventDefault();
                    alert('Silakan pilih status kesehatan!');
                    $("#edit-status").focus();
                    return false;
                }

                console.log('Form edit submitted with status:', status);
            });

            console.log('All event handlers initialized successfully');
        });

        // Error handling
        window.addEventListener('error', function(e) {
            console.error('JavaScript Error:', e.error);
        });
    </script>
@endpush
