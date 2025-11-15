@extends('layouts.presensi')

@section('content')
    <div class="section" id="user-section">
        <div id="user-detail">
            <div class="avatar mt-1">
                <img src="{{ asset('storage/upload/foto_karyawan/' . Auth::user()->foto) }}" alt="avatar"
                    class="rounded-leaf" style="width: 70px; height: 75px; object-fit: cover;"
                    onerror="this.src='{{ asset('assets/img/sample/avatar/avatar1.jpg') }}'">
            </div>
            <div class="mt-2" id="user-info">
                <h2 id="user-name">{{ Auth::user()->nama }}</h2>
                <span id="user-role">{{ Auth::user()->department }}</span>
            </div>
        </div>
    </div>

    <div class="section" id="menu-section">
        <div class="card">
            <div class="card-body text-center">
                <div class="list-menu">
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/create" class="green" style="font-size: 40px;">
                                <ion-icon name="finger-print"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            Presensi
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/formulir" class="danger" style="font-size: 40px;">
                                <ion-icon name="documents"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Formulir</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/history" class="warning" style="font-size: 40px;">
                                <ion-icon name="book"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">History</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="{{ route('profil.tampil') }}" class="orange" style="font-size: 40px;">
                                <ion-icon name="person-sharp"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Profil</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section mt-2" id="presence-section">
        <div class="todaypresence">
            <div class="row">
                <div class="col-6">
                    <div class="card gradasigreen">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if ($presensihariini != null)
                                        @php
                                            $path = Storage::url('upload/absensi/' . $presensihariini->foto_in);
                                        @endphp
                                        <img src="{{ url($path) }}" alt="" class="imaged w48">
                                    @else
                                        <ion-icon name="log-in-outline"></ion-icon>
                                    @endif
                                </div>
                                <div class="presencedetail">
                                    <h4 class="presencetitle">Masuk</h4>
                                    <span>{{ $presensihariini != null ? $presensihariini->jam_in : 'Belum Absen' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card gradasired">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if ($presensihariini != null && $presensihariini->foto_out != null)
                                        @php
                                            $path = Storage::url('upload/absensi/' . $presensihariini->foto_out);
                                        @endphp
                                        <img src="{{ url($path) }}" alt="" class="imaged w48">
                                    @else
                                        <ion-icon name="home"></ion-icon>
                                    @endif
                                </div>
                                <div class="presencedetail">
                                    <h4 class="presencetitle">Pulang</h4>
                                    <span>{{ $presensihariini != null && $presensihariini->jam_out != null ? $presensihariini->jam_out : 'Belum Absen' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="rekappresensi">
            <h3>Rekap Presensi {{ $namabulan[$bulanini] }} {{ $tahunini }}</h3>
            <div class="row">
                <div class="col-3">
                    <a href="#" class="card">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">{{ $rekappresensi->jmlhadir != null ? $rekappresensi->jmlhadir : 0 }}</span>
                            <ion-icon name="accessibility-outline" style="font-size: 1.5rem"
                                class="text-primary mb-1"></ion-icon><br>
                            <span style="font-size: 0.8rem; font-weight:800;color:rgb(91, 91, 91)">Hadir</span>
                        </div>
                    </a>
                </div>
                <div class="col-3">
                    <a href="/presensi/rekapijin" class="card">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">{{ $datarekap->jmlijin != null ? $datarekap->jmlijin : 0 }}</span>
                            <ion-icon name="newspaper-outline" style="font-size: 1.5rem"
                                class="text-success mb-1"></ion-icon>
                            <br>
                            <span style="font-size: 0.8rem; font-weight:800; color:rgb(91, 91, 91)">Ijin</span>
                        </div>
                    </a>
                </div>
                <div class="col-3">
                    <a href="/presensi/rekapcuti" class="card">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">{{ $datarekap->jmlcuti != null ? $datarekap->jmlcuti : 0 }}</span>
                            <ion-icon name="calendar-outline" style="font-size: 1.5rem"
                                class="text-warning mb-1"></ion-icon>
                            <br>
                            <span style="font-size: 0.8rem; font-weight:800;color:rgb(91, 91, 91)">Cuti</span>
                        </div>
                    </a>
                </div>
                <div class="col-3">
                    <a href="#" class="card">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">{{ $rekappresensi->jmlterlambat != null ? $rekappresensi->jmlterlambat : 0 }}</span>
                            <ion-icon name="alarm-outline" style="font-size: 1.5rem"
                                class="text-danger mb-1"></ion-icon><br>
                            <span style="font-size: 0.8rem; font-weight:800;color:rgb(91, 91, 91)">Telat</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="presencetab mt-2">
            <div class="tab-pane fade show active" id="pilled" role="tabpanel">
                <ul class="nav nav-tabs style1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#home" role="tab">
                            Bulan Ini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#profile" role="tab">
                            Leaderboard
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content mt-2" style="margin-bottom:100px;">
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <ul class="listview image-listview" style="margin-top: 3px">
                                @foreach ($historybulanini as $d)
                                    <li>
                                        <div class="item" style="padding: 10px 1px">
                                            <div class="icon-box bg-primary">
                                                <ion-icon name="checkmark-done"></ion-icon>
                                            </div>
                                            <div class="in"
                                                style="font-size: 0.8rem; font-weight:700; color:rgb(84, 84, 84)">
                                                <div>Shift {{ $d->shift }} <br>
                                                    {{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</div>

                                                <!-- Logika untuk jam masuk -->
                                                @if (($d->shift == 1 && $d->jam_in > '07:00:00') || ($d->shift == 2 && $d->jam_in > '19:00:00'))
                                                    <span class="badge badge-danger">{{ $d->jam_in }}</span>
                                                @else
                                                    <span class="badge badge-success">{{ $d->jam_in }}</span>
                                                @endif

                                                <!-- Logika untuk jam pulang -->
                                                @if ($d->jam_out != null)
                                                    @php
                                                        $shift2_cepat = false;
                                                        // Khusus untuk shift 2, perlu penanganan khusus karena bisa melewati tengah malam
                                                        if ($d->shift == 2) {
                                                            // Jam pulang dikonversi ke timestamp
                                                            $jam_out_time = strtotime($d->jam_out);
                                                            // Batas waktu pulang untuk shift 2 (jam 3 pagi)
                                                            $batas_shift2 = strtotime('03:00:00');

                                                            // Jika jam pulang di bawah jam 12 siang, berarti sudah lewat tengah malam
                                                            // dan kita bandingkan dengan batas jam 3 pagi (03:00:00)
                                                            if ($jam_out_time <= strtotime('12:00:00')) {
                                                                $shift2_cepat = $jam_out_time < $batas_shift2;
                                                            } else {
                                                                // Jika pulang sebelum tengah malam, berarti terlalu cepat (harusnya sampai jam 3 pagi)
                                                                $shift2_cepat = true;
                                                            }
                                                        }
                                                    @endphp

                                                    @if (($d->shift == 1 && $d->jam_out < '16:00:00') || ($d->shift == 2 && $shift2_cepat))
                                                        <span class="badge badge-danger">{{ $d->jam_out }}</span>
                                                    @else
                                                        <span class="badge badge-success">{{ $d->jam_out }}</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-warning">Belum Absen</span>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <ul class="listview image-listview">
                                @if ($leaderboard->isEmpty())
                                    <li>
                                        <div class="text-center">
                                            <span style="color: rgba(79, 79, 79, 0.639);font-weight:500">Data Tidak
                                                Ditemukan</span>
                                        </div>
                                    </li>
                                @else
                                    @foreach ($leaderboard as $d)
                                        <li>
                                            <div class="item">
                                                <img src="{{ asset('storage/upload/foto_karyawan/' . $d->foto) }}"
                                                    alt="image" class="rounded-circle"
                                                    style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;"
                                                    onerror="this.src='{{ asset('assets/img/sample/avatar/avatar1.jpg') }}'">

                                                <div class="in">
                                                    <div style="text-align:center; margin-left:1rem;">
                                                        <b>{{ $d->nama }}</b>
                                                    </div>
                                                    @if (($d->shift == 1 && $d->jam_in > '07:00:00') || ($d->shift == 2 && $d->jam_in > '19:00:00'))
                                                        <span class="badge bg-danger">{{ $d->jam_in }}</span>
                                                    @else
                                                        <span class="badge bg-success">{{ $d->jam_in }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="modalSehat" tabindex="-1" role="dialog" aria-labelledby="modalSehatTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSehatTitle">
                        <i class="fas fa-heartbeat text-danger"></i> Pesan Kesehatan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <!-- Initial Content -->
                    <div id="initial-content">
                        <div class="mb-3">
                            <i class="fas fa-hand-holding-heart text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="mb-3">Sehatkah kamu hari ini? 💪</h6>
                        <p class="text-muted small">Kesehatan adalah prioritas utama dalam bekerja</p>
                    </div>

                    <!-- Sick Form (Hidden by default) -->
                    <div id="sick-form" style="display: none;">
                        <div class="mb-3">
                            <i class="fas fa-thermometer-half text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="mb-3">Semoga cepat sembuh! 🙏</h6>
                        <p class="text-muted small mb-3">Ceritakan kondisimu agar kami bisa membantu</p>

                        <!-- Text Editor -->
                        <div class="form-group">
                            <textarea id="sick-description" class="form-control" rows="4"
                                placeholder="Kamu sakit apa? Jelaskan kondisimu..."
                                style="resize: vertical; border-radius: 10px; border: 2px solid #e9ecef;"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-center">
                    <!-- Initial Buttons -->
                    <div id="initial-buttons">
                        <button type="button" class="btn btn-success mx-2" id="btn-sehat">
                            <i class="fas fa-check"></i> Ya, Sehat
                        </button>
                        <button type="button" class="btn btn-danger mx-2" id="btn-sakit">
                            <i class="fas fa-thermometer-half"></i> Kurang Sehat
                        </button>
                    </div>

                    <!-- Sick Form Buttons (Hidden by default) -->
                    <div id="sick-buttons" style="display: none;">
                        <button type="button" class="btn btn-secondary mx-1" id="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                        <button type="button" class="btn btn-primary mx-1" id="btn-kirim">
                            <i class="fas fa-paper-plane"></i> Kirim
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('myscript')
    <script>
        $(document).ready(function() {
            console.log('Document ready');

            @if (session('tampilkan_modal'))
                setTimeout(function() {
                    $('body').addClass('modal-open');
                    $('#modalSehat').modal({
                        backdrop: 'static',
                        keyboard: false
                    }).modal('show');
                }, 500);
            @endif

            // Event ketika tombol "Ya, Sehat" diklik
            $('#btn-sehat').on('click', function() {
                // Kirim data sehat ke server (optional)
                submitHealthStatus('sehat', null);

                // Tutup modal
                $('#modalSehat').modal('hide');
            });

            // Event ketika tombol "Kurang Sehat" diklik
            $('#btn-sakit').on('click', function() {
                // Sembunyikan konten awal
                $('#initial-content').slideUp(300);
                $('#initial-buttons').slideUp(300);

                // Tampilkan form sakit
                setTimeout(function() {
                    $('#sick-form').slideDown(300);
                    $('#sick-buttons').slideDown(300);

                    // Focus ke textarea
                    $('#sick-description').focus();
                }, 350);
            });

            // Event ketika tombol "Kembali" diklik
            $('#btn-back').on('click', function() {
                // Sembunyikan form sakit
                $('#sick-form').slideUp(300);
                $('#sick-buttons').slideUp(300);

                // Tampilkan konten awal
                setTimeout(function() {
                    $('#initial-content').slideDown(300);
                    $('#initial-buttons').slideDown(300);

                    // Reset textarea
                    $('#sick-description').val('');
                }, 350);
            });

            // Event ketika tombol "Kirim" diklik
            $('#btn-kirim').on('click', function() {
                var description = $('#sick-description').val().trim();

                if (description === '') {
                    // Validasi: textarea tidak boleh kosong
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Mohon ceritakan kondisi kesehatanmu!',
                        confirmButtonText: 'OK'
                    });

                    $('#sick-description').focus();
                    return;
                }

                // Kirim data ke server
                submitHealthStatus('sakit', description);
            });

            // Function untuk submit data kesehatan
            function submitHealthStatus(status, description) {
                // Show loading
                Swal.fire({
                    title: 'Mengirim data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX request ke server
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: '/health-status/submit', // Route yang akan dibuat
                    method: 'POST',
                    data: {
                        status: status,
                        description: description,
                        date: '{{ date('Y-m-d') }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Tutup modal setelah berhasil
                        setTimeout(function() {
                            $('#modalSehat').modal('hide');
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan: ' + error,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            // Event ketika modal ditutup
            $('#modalSehat').on('hidden.bs.modal', function() {
                $('body').removeClass('modal-open');

                // Reset form
                $('#sick-form').hide();
                $('#sick-buttons').hide();
                $('#initial-content').show();
                $('#initial-buttons').show();
                $('#sick-description').val('');
            });
        });
    </script>
@endpush
