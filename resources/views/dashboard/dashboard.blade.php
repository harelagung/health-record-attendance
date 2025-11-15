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
                    <div class="item-menu text-center status-kesehatan-menu" style="cursor: pointer;">
                        <div class="menu-icon">
                            <a href="#" class="green" style="font-size: 40px;">
                                <ion-icon name="heart-half"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name" style="font-weight:700;">
                            Status<br>Kesehatan
                        </div>
                    </div>
                    {{-- <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/formulir" class="danger" style="font-size: 40px;">
                                <ion-icon name="documents"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Formulir</span>
                        </div>
                    </div> --}}
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="{{ route('healthHistory') }}" class="warning" style="font-size: 40px;">
                                <ion-icon name="book"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name" style="font-weight:700;">
                            <span class="text-center">Riwayat<br>Kesehatan</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="{{ route('profil.tampil') }}" class="orange" style="font-size: 40px;">
                                <ion-icon name="person-sharp"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name" style="font-weight:700;">
                            <span class="text-center">Profil<br>Karyawan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section mt-2" id="presence-section">
        <div class="todaypresence">
            <div class="row">
                <div class="col-12 mt-2">
                    @if ($healthstatustoday != null)
                        {{-- Jika sudah input status kesehatan --}}
                        @if ($healthstatustoday->status == 'sehat')
                            {{-- Card Sehat --}}
                            <div class="card gradasigreen">
                                <div class="card-body">
                                    <div class="presencecontent">
                                        <div class="iconpresence">
                                            <ion-icon name="checkmark-circle"
                                                style="color: white; font-size: 2rem;"></ion-icon>
                                        </div>
                                        <div class="presencedetail">
                                            <h3 class="presencetitle">Sehat</h3>
                                            <span>Aku siap bekerja!</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- Card Sakit --}}
                            <div class="card gradasiyellow">
                                <div class="card-body">
                                    <div class="presencecontent">
                                        <div class="iconpresence">
                                            <ion-icon name="medkit" style="color: white; font-size: 2rem;"></ion-icon>
                                        </div>
                                        <div class="presencedetail">
                                            <h4 class="presencetitle">Sakit</h4>
                                            <span>{{ $healthstatustoday->description ?? 'Sedang tidak sehat' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        {{-- Card default (belum input status) --}}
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
                    @endif
                </div>
                {{-- <div class="col-6">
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
                </div> --}}
            </div>
        </div>

        <!-- Update bagian rekap di blade template -->
        <div id="rekappresensi">
            <h3>Rekap Presensi {{ $namabulan[$bulanini] }} {{ $tahunini }}</h3>
            <div class="row">
                <div class="col-4">
                    <a href="#" class="card gradasigreen">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">
                                {{ $rekapkesehatan && $rekapkesehatan->jmlsehat ? $rekapkesehatan->jmlsehat : 0 }}
                            </span>
                            <ion-icon name="accessibility-outline" style="font-size: 1.5rem; color:#e9ecef"
                                class="mb-1"></ion-icon><br>
                            <span style="font-size: 0.9rem; font-weight:700;color:rgb(255, 255, 255)">Sehat</span>
                        </div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#" class="card gradasiyellow">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1">
                                {{ $rekapkesehatan && $rekapkesehatan->jmlsakit ? $rekapkesehatan->jmlsakit : 0 }}
                            </span>
                            <ion-icon name="medkit-outline" style="font-size: 1.5rem; color:rgb(255, 255, 255)"
                                class="mb-1"></ion-icon>
                            <br>
                            <span style="font-size: 0.9rem; font-weight:700;color:rgb(255, 255, 255)">Sakit</span>
                        </div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#" class="card gradasired">
                        <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                            <span class="badge bg-danger"
                                style="position: absolute; top:2px; right:2px; font-size:0.8rem; z-index:1; border: 2px solid white;">
                                {{ $rekapkesehatan && $rekapkesehatan->jmltidakhadir ? $rekapkesehatan->jmltidakhadir : 0 }}
                            </span>
                            <ion-icon name="home-outline" style="font-size: 1.5rem; color:rgb(255, 255, 255)"
                                class="mb-1"></ion-icon><br>
                            <span style="font-size: 0.9rem; font-weight:700;color:rgb(255, 255, 255)">Tidak Hadir</span>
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
                            Riwayat Bulan Ini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#profile" role="tab">
                            Member Hari Ini
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content mt-2" style="margin-bottom:100px;">
                <!-- Tab Riwayat Kesehatan Bulan Ini -->
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <ul class="listview image-listview" style="margin-top: 3px">
                                @if ($riwayatkesehatan->isEmpty())
                                    <li>
                                        <div class="text-center" style="padding: 20px;">
                                            <span style="color: rgba(79, 79, 79, 0.639); font-weight:500">
                                                Belum ada data kesehatan bulan ini
                                            </span>
                                        </div>
                                    </li>
                                @else
                                    @foreach ($riwayatkesehatan as $health)
                                        <li>
                                            <div class="item" style="padding: 10px 1px">
                                                @if ($health->status == 'sehat')
                                                    <div class="icon-box gradasigreen">
                                                        <ion-icon name="heart"></ion-icon>
                                                    </div>
                                                @elseif ($health->status == 'sakit')
                                                    <div class="icon-box gradasiyellow">
                                                        <ion-icon name="medkit"></ion-icon>
                                                    </div>
                                                @elseif ($health->status == 'belum_absen')
                                                    <div class="icon-box gradasired">
                                                        <ion-icon name="time"></ion-icon>
                                                    </div>
                                                @elseif ($health->status == 'pulang_cepat')
                                                    <div class="icon-box gradasired">
                                                        <ion-icon name="home"></ion-icon>
                                                    </div>
                                                @endif
                                                <div class="in"
                                                    style="font-size: 0.8rem; font-weight:700; color:rgb(84, 84, 84)">
                                                    <div>
                                                        {{ date('d-m-Y', strtotime($health->date)) }}
                                                        <br>
                                                        @if ($health->description)
                                                            <small style="font-weight: 400; color: rgba(84, 84, 84, 0.7);">
                                                                {{ Str::limit($health->description, 50) }}
                                                            </small>
                                                        @endif
                                                    </div>

                                                    <!-- Badge Status Kesehatan -->
                                                    @if ($health->status == 'sehat')
                                                        <span class="badge gradasigreen"
                                                            style="color: white; font-weight: 600;">
                                                            Sehat
                                                        </span>
                                                    @elseif ($health->status == 'sakit')
                                                        <span class="badge gradasiyellow"
                                                            style="color: white; font-weight: 600;">
                                                            Sakit
                                                        </span>
                                                    @elseif ($health->status == 'belum_absen')
                                                        <span class="badge gradasired"
                                                            style="color: white; font-weight: 600;">
                                                            Tidak Absen
                                                        </span>
                                                    @elseif ($health->status == 'pulang_cepat')
                                                        <span class="badge gradasiorange"
                                                            style="color: white; font-weight: 600;">
                                                            Pulang Cepat
                                                        </span>
                                                    @endif

                                                    <!-- Badge Tambahan untuk Pulang Cepat (jika ada data presensi) -->
                                                    @php
                                                        // Cek apakah ada data presensi di tanggal yang sama
                                                        $presensi_hari = $historybulanini
                                                            ->where('tgl_presensi', $health->date)
                                                            ->first();
                                                    @endphp

                                                    @if ($presensi_hari && $presensi_hari->jam_out != null)
                                                        @php
                                                            $pulang_cepat = false;
                                                            if (
                                                                $presensi_hari->shift == 1 &&
                                                                $presensi_hari->jam_out < '16:00:00'
                                                            ) {
                                                                $pulang_cepat = true;
                                                            } elseif ($presensi_hari->shift == 2) {
                                                                $jam_out_time = strtotime($presensi_hari->jam_out);
                                                                $batas_shift2 = strtotime('03:00:00');

                                                                if ($jam_out_time <= strtotime('12:00:00')) {
                                                                    $pulang_cepat = $jam_out_time < $batas_shift2;
                                                                } else {
                                                                    $pulang_cepat = true;
                                                                }
                                                            }
                                                        @endphp

                                                        @if ($pulang_cepat)
                                                            <span class="badge gradientred"
                                                                style="color: white; font-weight: 600;">
                                                                Pulang Cepat
                                                            </span>
                                                        @endif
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
                <!-- Tab Member Hari Ini - Record Status Kesehatan -->
                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <ul class="listview image-listview">
                                @if ($memberhariini->isEmpty())
                                    <li>
                                        <div class="text-center" style="padding: 20px;">
                                            <span style="color: rgba(79, 79, 79, 0.639);font-weight:500">
                                                Belum ada yang record status kesehatan hari ini
                                            </span>
                                        </div>
                                    </li>
                                @else
                                    @foreach ($memberhariini as $member)
                                        <li>
                                            <div class="item">
                                                <img src="{{ asset('storage/upload/foto_karyawan/' . $member->foto) }}"
                                                    alt="image" class="rounded-circle"
                                                    style="width: 35px; height: 35px; object-fit: cover; border-radius: 50%;"
                                                    onerror="this.src='{{ asset('assets/img/sample/avatar/avatar1.jpg') }}'">

                                                <div class="in">
                                                    <div style="text-align:center; margin-left:1rem;">
                                                        <b>{{ $member->nama }}</b>
                                                    </div>
                                                    @if ($member->health_status == 'sehat')
                                                        <span class="badge gradasigreen"
                                                            style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                            Sehat
                                                        </span>
                                                    @elseif ($member->health_status == 'sakit')
                                                        <span class="badge gradasiyellow"
                                                            style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                            Sakit
                                                        </span>
                                                    @elseif ($member->health_status == 'belum_absen')
                                                        <span class="badge gradasired"
                                                            style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                            Belum Hadir
                                                        </span>
                                                    @else
                                                        <span class="badge gradasiorange"
                                                            style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                            Pulang Cepat
                                                        </span>
                                                    @endif
                                                    {{-- <div style="margin-left: 0.5rem;">
                                                        <div style="font-weight: 600; font-size: 0.9rem; color: #333;">
                                                            {{ $member->nama }}
                                                        </div>

                                                        @if (($member->shift == 1 && $member->jam_in > '07:00:00') || ($member->shift == 2 && $member->jam_in > '19:00:00'))
                                                            <span class="badge bg-danger">{{ $member->jam_in }}</span>
                                                        @else
                                                            <span class="badge bg-success">{{ $member->jam_in }}</span>
                                                        @endif

                                                        <!-- Waktu Record -->
                                                        <div style="font-size: 0.7rem; color: #666; margin-bottom: 4px;">
                                                            {{ date('H:i', strtotime($member->record_time)) }}
                                                        </div>

                                                        <div
                                                            style="display: flex; flex-wrap: wrap; gap: 4px; align-items: center;">
                                                            <!-- Badge Status Kesehatan -->
                                                            @if ($member->health_status == 'sehat')
                                                                <span class="badge gradasigreen"
                                                                    style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                                    Sehat
                                                                </span>
                                                            @else
                                                                <span class="badge gradasiyellow"
                                                                    style="color: white; font-weight: 600; font-size: 0.75rem;">
                                                                    Sakit
                                                                </span>
                                                            @endif

                                                            <!-- Badge Jam Masuk (jika ada presensi) -->
                                                            @if ($member->jam_in)
                                                                @if (($member->shift == 1 && $member->jam_in > '07:00:00') || ($member->shift == 2 && $member->jam_in > '19:00:00'))
                                                                    <span class="badge bg-danger"
                                                                        style="font-size: 0.7rem;">
                                                                        {{ $member->jam_in }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-success"
                                                                        style="font-size: 0.7rem;">
                                                                        {{ $member->jam_in }}
                                                                    </span>
                                                                @endif
                                                            @else
                                                                <span class="badge bg-secondary"
                                                                    style="font-size: 0.7rem;">
                                                                    Belum Absen
                                                                </span>
                                                            @endif

                                                            <!-- Badge Pulang Cepat -->
                                                            @if ($member->jam_out)
                                                                @php
                                                                    $pulang_cepat = false;
                                                                    if (
                                                                        $member->shift == 1 &&
                                                                        $member->jam_out < '16:00:00'
                                                                    ) {
                                                                        $pulang_cepat = true;
                                                                    } elseif ($member->shift == 2) {
                                                                        $jam_out_time = strtotime($member->jam_out);
                                                                        $batas_shift2 = strtotime('03:00:00');

                                                                        if ($jam_out_time <= strtotime('12:00:00')) {
                                                                            $pulang_cepat =
                                                                                $jam_out_time < $batas_shift2;
                                                                        } else {
                                                                            $pulang_cepat = true;
                                                                        }
                                                                    }
                                                                @endphp

                                                                @if ($pulang_cepat)
                                                                    <span class="badge gradientred"
                                                                        style="color: white; font-weight: 600; font-size: 0.7rem;">
                                                                        Pulang Cepat
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>

                                                        <!-- Deskripsi jika sakit -->
                                                        @if ($member->health_status == 'sakit' && $member->description)
                                                            <div
                                                                style="font-size: 0.7rem; color: #888; margin-top: 4px; font-style: italic;">
                                                                "{{ Str::limit($member->description, 60) }}"
                                                            </div>
                                                        @endif
                                                    </div> --}}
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
                        <h3 class="mb-3">Sehatkah kamu hari ini? 💪</h3>
                        <p class="text-muted small">Kesehatan adalah prioritas utama dalam bekerja</p>
                    </div>

                    <!-- Sick Form (Hidden by default) -->
                    <div id="sick-form" style="display: none;">
                        <div class="mb-3">
                            <i class="fas fa-thermometer-half text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="mb-3">Semoga cepat sembuh! 🙏</h3>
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
        $('.status-kesehatan-menu').on('click', function(e) {
            e.preventDefault();
            $('#modalSehat').modal('show');
        });

        $(document).ready(function() {
            console.log('Document ready');

            // Ganti session dengan variabel dari controller
            @if ($tampilkan_modal)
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
                submitHealthStatus('sehat', 'hadir', null);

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
                submitHealthStatus('sakit', 'hadir', description);
            });

            // Function untuk submit data kesehatan
            function submitHealthStatus(status, kehadiran, description) {
                Swal.fire({
                    title: 'Mengirim data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: '/health-status/submit',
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

                        setTimeout(function() {
                            $('#modalSehat').modal('hide');
                            // Reload halaman untuk update tampilan card
                            location.reload();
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
