<div class="card p-3 mb-3">
    <h6 class="fw-bold mb-3">Cari Jadwal Booking</h6>
    <div class="row g-2 align-items-end">
        <div class="col-md-3 col-6">
            <label class="form-label small">Dari Tanggal</label>
            <input type="date" id="searchFrom" class="form-control">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Sampai Tanggal</label>
            <input type="date" id="searchTo" class="form-control">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Ruangan</label>
            <select id="searchRoom" class="form-select">
                <option value="">Semua Ruangan</option>
            </select>
        </div>
        <div class="col-md-3 col-6 d-grid">
            <button id="btnSearch" class="btn btn-primary btn-pill"><i class="bi bi-search"></i> Tampilkan</button>
        </div>
    </div>
</div>

<div id="searchResult" class="d-flex flex-column gap-3 mb-3"></div>

<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Kalender Booking</h6>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary" id="prevMonth"><i class="bi bi-chevron-left"></i></button>
            <span id="currentMonthLabel" class="fw-bold" style="min-width: 100px; text-align: center;"></span>
            <button class="btn btn-sm btn-outline-secondary" id="nextMonth"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>
    
    <div class="calendar-header">
        <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
    </div>
    <div id="miniCalendar" class="calendar-grid"></div>
</div>

<div class="card p-3 mb-3">
    <h6 class="fw-bold mb-3">Daftar Ruangan</h6>
    <div id="roomList" class="d-flex flex-column gap-3"></div>
</div>

<!-- Modal Detail Ruangan -->
<div class="modal fade" id="roomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-door-open me-2"></i><span id="modalRoomName"></span></h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="modalRoomInfo" class="small text-muted mb-3"></div>
                <h6>Jadwal Booking Mendatang</h6>
                <div id="modalRoomBookings"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daily Schedule -->
<div class="modal fade" id="dailyScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-calendar-event me-2"></i>Jadwal Harian: <span id="dailyScheduleDate"></span></h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm small mb-0 text-center" id="dailyScheduleTable">
                        <thead class="table-light sticky-top">
                            <tr id="dailyScheduleHeader">
                                <!-- Will be populated by JS -->
                            </tr>
                        </thead>
                        <tbody id="dailyScheduleBody">
                            <!-- Will be populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>