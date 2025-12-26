<div class="card p-3 mb-3">
    <h6 class="fw-bold mb-3">Buat Booking Baru</h6>
    <div class="row g-2">
        <div class="col-md-3 col-6">
            <label class="form-label small">Ruangan</label>
            <select id="roomSelect" class="form-select"></select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Tanggal</label>
            <input type="date" id="adminDate" class="form-control">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Keperluan</label>
            <input type="text" id="adminPurpose" class="form-control" placeholder="Keperluan ">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Dari Jam</label>
            <input type="text" id="adminFrom" class="form-control" value="13:00">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small">Sampai Jam</label>
            <input type="text" id="adminTo" class="form-control" value="15:00">
        </div>
        <div class="col-12 mt-2 d-grid">
            <button id="createBtn" class="btn btn-dark btn-pill"><i class="bi bi-plus-circle"></i> Tambah Booking</button>
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h6 class="fw-bold mb-3">Daftar Semua Booking</h6>
    <div id="bookingList" class="d-flex flex-column gap-3"></div>
</div>

<div class="card p-3">
    <h6 class="fw-bold mb-3">Manajemen Ruangan</h6>

    <div class="mb-4 p-3 bg-light rounded border">
        <h6 class="small fw-bold mb-2">Tambah Ruangan Baru</h6>
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" id="newRoomName" class="form-control form-control-sm" placeholder="Nama Ruangan">
            </div>
            <div class="col-md-2" style="display: none;">
                <input type="number" id="newRoomFloor" class="form-control form-control-sm" placeholder="Lantai" value="1">
            </div>
            <div class="col-md-2" style="display: none;">
                <input type="number" id="newRoomCapacity" class="form-control form-control-sm" placeholder="Kapasitas" value="30">
            </div>
            <div class="col-md-2">
                <input type="color" id="newRoomColor" class="form-control form-control-color w-100" value="#0d6efd" title="Warna Ruangan">
            </div>
            <div class="col-md-3 d-grid">
                <button id="btnAddRoom" class="btn btn-primary btn-sm btn-pill">Tambah</button>
            </div>
        </div>
    </div>

    <div id="roomManage" class="d-flex flex-column gap-2"></div>
</div>