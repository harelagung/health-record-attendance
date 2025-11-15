@if ($healthHistory->isEmpty())
    <div class="empty-state text-center py-5">
        <div class="empty-icon mb-3">
            <ion-icon name="document-outline" style="font-size: 4rem; color: #6c757d;"></ion-icon>
        </div>
        <h5 class="text-muted mb-2">Belum Ada Data</h5>
        <p class="text-muted small">Data kesehatan untuk periode ini belum tersedia</p>
    </div>
@else
    <!-- Summary Statistics -->
    <div class="row mb-3">
        <div class="col-4">
            <div class="stat-card gradasigreen">
                <div class="stat-icon">
                    <ion-icon name="heart"></ion-icon>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $healthHistory->where('status', 'sehat')->count() }}</div>
                    <div class="stat-label" style="font-weight:700">Sehat</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card gradasiyellow">
                <div class="stat-icon">
                    <ion-icon name="medical"></ion-icon>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $healthHistory->where('status', 'sakit')->count() }}</div>
                    <div class="stat-label" style="font-weight:700">Sakit</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card gradasired">
                <div class="stat-icon">
                    <ion-icon name="home"></ion-icon>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $healthHistory->where('status', 'belum_absen')->count() }}</div>
                    <div class="stat-label" style="font-weight:700">Tidak Hadir</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Health History Timeline -->
    <div class="timeline-container">
        @foreach ($healthHistory as $index => $health)
            <div class="timeline-item {{ str_replace('_', '-', $health->status) }}">
                <div class="timeline-marker">
                    @if ($health->status == 'sehat')
                        <ion-icon name="heart"></ion-icon>
                    @elseif ($health->status == 'sakit')
                        <ion-icon name="medical"></ion-icon>
                    @else
                        <ion-icon name="home"></ion-icon>
                    @endif
                </div>

                <div class="timeline-content">
                    <div class="timeline-header">
                        <div class="timeline-date">{{ date('d M Y', strtotime($health->date)) }}</div>
                        <div class="timeline-status {{ str_replace('_', '-', $health->status) }}">
                            {{ ucfirst($health->status) }}
                        </div>
                    </div>

                    @if ($health->description && ($health->status == 'sakit' || $health->status == 'pulang_cepat'))
                        <div class="timeline-description {{ str_replace('_', '-', $health->status) }}">
                            {{ $health->description }}
                        </div>
                    @endif

                    <div class="timeline-time">
                        <ion-icon name="time-outline"></ion-icon>
                        {{ date('H:i', strtotime($health->created_at)) }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<style>
    /* Statistics Cards */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: none;
        transition: transform 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-card.sehat {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .stat-card.sakit {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        color: white;
    }

    .stat-card.pulang-cepat {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
    }

    .stat-card.belum-absen {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
    }

    .timeline-item.pulang-cepat {
        border-left-color: #dc3545;
    }

    .timeline-item.belum-absen {
        border-left-color: #dc3545;
    }

    .stat-icon {
        font-size: 2rem;
        margin-right: 12px;
        opacity: 0.9;
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 600;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.85rem;
        opacity: 0.9;
        margin-top: 2px;
    }

    /* Timeline */
    .timeline-container {
        position: relative;
        padding-left: 0;
    }

    .timeline-item {
        position: relative;
        padding: 0 0 20px 50px;
        border-left: 2px solid #e9ecef;
        margin-left: 20px;
    }

    .timeline-item:last-child {
        border-left: none;
        padding-bottom: 0;
    }

    .timeline-item.sehat {
        border-left-color: #28a745;
    }

    .timeline-item.sakit {
        border-left-color: #ffc107;
    }

    .timeline-marker {
        position: absolute;
        left: -21px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .timeline-item.sehat .timeline-marker {
        background: linear-gradient(135deg, #28a745, #20c997);
    }

    .timeline-item.sakit .timeline-marker {
        background: linear-gradient(135deg, #ffc107, #fd7e14);
    }

    .timeline-item.pulang-cepat .timeline-marker {
        background: linear-gradient(135deg, #dc3545, #e74c3c);
    }

    .timeline-item.belum-absen .timeline-marker {
        background: linear-gradient(135deg, #dc3545, #e74c3c);
    }

    .timeline-content {
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1f3f4;
        transition: all 0.2s ease;
    }

    .timeline-content:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transform: translateY(-1px);
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .timeline-date {
        font-weight: 600;
        font-size: 0.95rem;
        color: #2c3e50;
    }

    .timeline-status {
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .timeline-status.sehat {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.2);
    }

    .timeline-status.sakit {
        background: rgba(255, 193, 7, 0.1);
        color: #856404;
        border: 1px solid rgba(255, 193, 7, 0.2);
    }

    .timeline-status.pulang-cepat {
        background: rgba(220, 53, 69, 0.1);
        color: #721c24;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .timeline-status.belum-absen {
        background: rgba(220, 53, 69, 0.1);
        color: #721c24;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .timeline-description {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .timeline-description.sakit {
        border-left: 3px solid #ffc107;
    }

    .timeline-description.pulang-cepat {
        border-left: 3px solid #dc3545;
    }

    .timeline-description.belum-absen {
        border-left: 3px solid #dc3545;
    }

    .timeline-time {
        display: flex;
        align-items: center;
        font-size: 0.8rem;
        color: #868e96;
    }

    .timeline-time ion-icon {
        margin-right: 4px;
        font-size: 0.9rem;
    }

    /* Empty State */
    .empty-state {
        background: #fff;
        border-radius: 12px;
        margin: 20px 0;
        padding: 40px 20px;
    }

    .empty-icon {
        opacity: 0.6;
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .stat-card {
            padding: 10px 8px;
        }

        .stat-icon {
            font-size: 1.2rem;
            margin-right: 6px;
        }

        .stat-number {
            font-size: 1.1rem;
        }

        .stat-label {
            font-size: 0.7rem;
        }

        .timeline-item {
            padding-left: 40px;
            margin-left: 15px;
        }

        .timeline-marker {
            left: -16px;
            width: 32px;
            height: 32px;
            font-size: 1rem;
        }

        .timeline-content {
            padding: 12px;
        }
    }
</style>
