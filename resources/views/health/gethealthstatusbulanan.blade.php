@if ($healthstatus->isEmpty())
    <tr>
        <td colspan="9" class="text-center">Tidak ada data health status untuk bulan ini</td>
    </tr>
@else
    @foreach ($healthstatus as $no => $d)
        <tr>
            <td style="text-align:center">{{ $no + 1 }}</td>
            <td style="text-align:center">{{ $d->id_karyawan }}</td>
            <td style="text-align:center">{{ $d->nama }}</td>
            <td style="text-align:center">{{ $d->department }}</td>
            <td class="kolom-tanggal" style="text-align:center">{{ date('d/m/Y', strtotime($d->date)) }}</td>
            <td style="text-align:center">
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
            <td>{{ $d->description ?? '-' }}</td>
            <td style="text-align:center">{{ date('d/m/Y H:i', strtotime($d->created_at)) }}</td>
            <td style="text-align:center">
                <button class="btn btn-sm btn-info btn-detail" data-id="{{ $d->id }}"
                    data-nik="{{ $d->id_karyawan }}" data-nama="{{ $d->nama }}"
                    data-department="{{ $d->department }}" data-date="{{ $d->date }}"
                    data-status="{{ $d->status }}" data-description="{{ $d->description }}"
                    data-created="{{ $d->created_at }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path d="M21 12c-2.4 4.03 -6.4 7 -9 7s-6.6 -2.97 -9 -7c2.4 -4.03 6.4 -7 9 -7s6.6 2.97 9 7" />
                    </svg>
                </button>
            </td>
        </tr>
    @endforeach
@endif
