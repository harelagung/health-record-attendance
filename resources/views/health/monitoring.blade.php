@extends('layouts.admin.tabler')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <div class="page-pretitle"></div>
                    <h2 class="page-title" style="font-size: 1.7rem">Monitoring Health Status</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Tambahkan toggle buttons -->
                            <div class="row mb-3">
                                <div class="col-md-6 col-12 mb-3">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="tampilan_mode" id="btnHarian"
                                            autocomplete="off"
                                            {{ request('tampilan_mode', 'harian') === 'harian' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-primary" for="btnHarian">Tampilan Harian</label>

                                        <input type="radio" class="btn-check" name="tampilan_mode" id="btnBulanan"
                                            autocomplete="off"
                                            {{ request('tampilan_mode') === 'bulanan' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-primary" for="btnBulanan">Tampilan Bulanan</label>
                                    </div>
                                </div>

                                <div class="col-md-6 col-12">
                                    <form action="" id="cari">
                                        @csrf
                                        <div class="input-group">
                                            <input type="text" name="cari" class="form-control"
                                                placeholder="Cari Data Health Status">
                                            <button class="btn btn-primary" type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                    <path d="M21 21l-6 -6" />
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Input tanggal harian -->
                            <div class="row filter-harian mb-3">
                                <div class="col">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-week">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                                <path d="M16 3v4" />
                                                <path d="M8 3v4" />
                                                <path d="M4 11h16" />
                                                <path d="M7 14h.013" />
                                                <path d="M10.01 14h.005" />
                                                <path d="M13.01 14h.005" />
                                                <path d="M16.015 14h.005" />
                                                <path d="M13.015 17h.005" />
                                                <path d="M7.01 17h.005" />
                                                <path d="M10.01 17h.005" />
                                            </svg>
                                        </span>
                                        <input type="text" value="" class="form-control"
                                            placeholder="Masukkan Tanggal Health Status" autocomplete="off" id="tanggal"
                                            name="tanggal">
                                    </div>
                                </div>
                            </div>

                            <!-- Input bulan -->
                            <div class="row filter-bulanan mb-3" style="display:none;">
                                <div class="col">
                                    <div class="input-icon mb-3">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-month">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                                <path d="M16 3v4" />
                                                <path d="M8 3v4" />
                                                <path d="M4 11h16" />
                                                <path d="M8 14h.01" />
                                                <path d="M12 14h.01" />
                                                <path d="M16 14h.01" />
                                                <path d="M8 17h.01" />
                                                <path d="M12 17h.01" />
                                                <path d="M16 17h.01" />
                                            </svg>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Pilih Bulan"
                                            autocomplete="off" id="bulan" name="bulan" value="{{ date('Y-m') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Department</th>
                                                <!-- Tambahkan kolom tanggal untuk tampilan bulanan -->
                                                <th class="kolom-tanggal" style="display:none;">Tanggal</th>
                                                <th>Status Kesehatan</th>
                                                <th>Deskripsi</th>
                                                <th>Waktu Input</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="loadhealthstatus"></tbody>
                                    </table>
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal:</label>
                                <p id="detail-date" class="form-control-plaintext"></p>
                            </div>
                        </div>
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
@endsection

@push('myscript')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

    <script>
        let form = document.getElementById('cari');
        let searchInput = form.querySelector('input[name="cari"]');

        searchInput.addEventListener('input', function(e) {
            e.preventDefault();
            const keyword = this.value;

            // Cek apakah tampilan harian atau bulanan yang aktif
            const isHarian = $("#btnHarian").is(":checked");
            const filterType = isHarian ? 'harian' : 'bulanan';

            // Ambil nilai tanggal atau bulan berdasarkan tampilan yang aktif
            let params = new URLSearchParams();
            params.append('cari', keyword);
            params.append('filter_type', filterType);

            if (isHarian) {
                const tanggal = $("#tanggal").val() || moment().format('YYYY-MM-DD');
                params.append('tanggal', tanggal);
            } else {
                const bulan = $("#bulan").val() || moment().format('YYYY-MM');
                params.append('bulan', bulan);
            }

            let url = `/health/cari?${params.toString()}`;

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data);
                    updateTable(data);
                })
                .catch(error => console.error('Error:', error));
        });

        function updateTable(data) {
            const tableBody = document.querySelector('table tbody');
            if (!tableBody) return;

            // Cek mode tampilan (harian/bulanan)
            const isBulanan = $("#btnBulanan").is(":checked");

            let html = '';

            if (data.length === 0) {
                const colSpan = isBulanan ? 9 : 8;
                html = `<tr><td colspan="${colSpan}" class="text-center">Data tidak ditemukan</td></tr>`;
            } else {
                data.forEach((item, index) => {
                    // Status badge
                    let statusBadge = '';
                    switch (item.status) {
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
                            statusBadge = '<span class="badge bg-light">' + item.status + '</span>';
                    }

                    // Format tanggal
                    const tanggalFormatted = item.date ? formatDate(item.date) : '';
                    const createdFormatted = item.created_at ? formatDateTime(item.created_at) : '';

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.id_karyawan}</td>
                            <td>${item.nama || ''}</td>
                            <td>${item.department || ''}</td>
                            <td class="kolom-tanggal" ${!isBulanan ? 'style="display:none;"' : ''}>${tanggalFormatted}</td>
                            <td>${statusBadge}</td>
                            <td>${item.description || '-'}</td>
                            <td>${createdFormatted}</td>
                            <td>
                                <button class="btn btn-sm btn-info btn-detail"
                                    data-id="${item.id}"
                                    data-nik="${item.id_karyawan}"
                                    data-nama="${item.nama}"
                                    data-department="${item.department}"
                                    data-date="${item.date}"
                                    data-status="${item.status}"
                                    data-description="${item.description}"
                                    data-created="${item.created_at}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4.03 -6.4 7 -9 7s-6.6 -2.97 -9 -7c2.4 -4.03 6.4 -7 9 -7s6.6 2.97 9 7" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            tableBody.innerHTML = html;

            // Re-bind event handlers untuk tombol detail
            bindDetailButtons();
        }

        // Fungsi helper untuk memformat tanggal
        function formatDate(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        }

        // Fungsi helper untuk memformat tanggal dan waktu
        function formatDateTime(dateTimeString) {
            const date = new Date(dateTimeString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            return `${day}-${month}-${year} ${hours}:${minutes}`;
        }

        // Bind event handlers untuk tombol detail
        function bindDetailButtons() {
            $(document).off('click', '.btn-detail').on('click', '.btn-detail', function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const nik = $(this).data('nik');
                const nama = $(this).data('nama');
                const department = $(this).data('department');
                const date = $(this).data('date');
                const status = $(this).data('status');
                const description = $(this).data('description');
                const created = $(this).data('created');

                // Set data ke modal detail
                $("#detail-nik").text(nik);
                $("#detail-nama").text(nama);
                $("#detail-department").text(department);
                $("#detail-date").text(date ? formatDate(date) : '-');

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
                $("#detail-created").text(created ? formatDateTime(created) : '-');

                // Show modal
                $("#modal-detail").modal("show");
            });
        }

        // Mencegah form submit normal
        form.addEventListener('submit', function(e) {
            e.preventDefault();
        });

        $(function() {
            // Inisialisasi datepicker untuk tanggal harian
            $("#tanggal").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                orientation: 'bottom auto',
                container: 'body'
            });

            // Event saat tanggal dipilih
            $("#tanggal").on('changeDate', function(e) {
                var tanggal = $(this).val();
                loadDataHarian(tanggal);
            });

            // Inisialisasi datepicker untuk bulan
            $('#bulan')
                .datepicker({
                    autoclose: true,
                    todayHighlight: true,
                    format: 'yyyy-mm',
                    startView: 1,
                    minViewMode: 1,
                    orientation: 'bottom auto',
                    container: 'body'
                })
                .on('changeDate change', function() {
                    const bulan = $(this).val();
                    console.log('Memilih bulan:', bulan);
                    loadDataBulanan(bulan);
                });

            // Toggle antara tampilan harian dan bulanan
            $("#btnHarian").change(function() {
                if ($(this).is(":checked")) {
                    $(".filter-harian").show();
                    $(".filter-bulanan").hide();
                    $(".kolom-tanggal").hide();

                    // Reset tampilan atau load data default
                    var tanggal = $("#tanggal").val() || "{{ date('Y-m-d') }}";
                    if (tanggal) {
                        loadDataHarian(tanggal);
                    } else {
                        $("#loadhealthstatus").html(
                            '<tr><td colspan="8" class="text-center">Silahkan pilih tanggal</td></tr>');
                    }
                }
            });

            $("#btnBulanan").change(function() {
                if ($(this).is(":checked")) {
                    $(".filter-harian").hide();
                    $(".filter-bulanan").show();
                    $(".kolom-tanggal").show();

                    // Reset tampilan atau load data default
                    var bulan = $("#bulan").val() || "{{ date('Y-m') }}";
                    if (bulan) {
                        loadDataBulanan(bulan);
                    } else {
                        $("#loadhealthstatus").html(
                            '<tr><td colspan="9" class="text-center">Silahkan pilih bulan</td></tr>');
                    }
                }
            });

            // Fungsi untuk load data harian
            function loadDataHarian(tanggal) {
                $.ajax({
                    type: 'POST',
                    url: '/gethealthstatus',
                    data: {
                        _token: "{{ csrf_token() }}",
                        tanggal: tanggal
                    },
                    cache: false,
                    success: function(respond) {
                        $("#loadhealthstatus").html(respond);
                        bindDetailButtons();
                    }
                });
            }

            // Fungsi untuk load data bulanan
            function loadDataBulanan(bulan) {
                $.ajax({
                    type: 'POST',
                    url: '/gethealthstatusbulanan',
                    data: {
                        _token: "{{ csrf_token() }}",
                        bulan: bulan
                    },
                    cache: false,
                    success: function(respond) {
                        $("#loadhealthstatus").html(respond);
                        bindDetailButtons();
                    }
                });
            }

            // Load default data saat halaman dibuka (tampilan harian)
            var defaultTanggal = "{{ date('Y-m-d') }}";
            loadDataHarian(defaultTanggal);
            $("#tanggal").val(defaultTanggal);

            // Bind detail buttons untuk data yang sudah ada
            bindDetailButtons();
        });
    </script>
@endpush
