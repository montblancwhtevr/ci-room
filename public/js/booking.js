// -------------- Booking.jquery.js ---------------
// jQuery-converted version of your Booking.js
// Requires: jQuery, Bootstrap, flatpickr

$(function () {
  const $miniCalendar = $("#miniCalendar");
  const $currentMonthLabel = $("#currentMonthLabel");
  const $roomList = $("#roomList");
  const $bookingList = $("#bookingList");
  const $roomSelect = $("#roomSelect");
  const $roomManage = $("#roomManage");
  const $searchRoom = $("#searchRoom");
  const $searchResult = $("#searchResult");
  const dailyScheduleModal = new bootstrap.Modal("#dailyScheduleModal");
  const $dailyScheduleDate = $("#dailyScheduleDate");
  const $dailyScheduleHeader = $("#dailyScheduleHeader");
  const $dailyScheduleBody = $("#dailyScheduleBody");

  let rooms = [];
  let bookings = [];

  let currentYear = new Date().getFullYear();
  let currentMonth = new Date().getMonth();

  const today = () => new Date().toISOString().slice(0, 10);
  const addDays = (n) =>
    new Date(Date.now() + n * 86400000).toISOString().slice(0, 10);
  const toISO = (d, t) => new Date(`${d}T${t}:00`).toISOString();

  const formatTanggal = (str) => {
    const bulan = [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "Mei",
      "Jun",
      "Jul",
      "Agu",
      "Sep",
      "Okt",
      "Nov",
      "Des",
    ];
    const d = new Date(str);
    return `${d.getDate()} ${bulan[d.getMonth()]} ${d.getFullYear()}`;
  };

  // ---------- API Calls (jQuery) ----------
  async function fetchRooms() {
    // returns JSON array
    rooms = await $.getJSON(base_url + "api/rooms");
  }

  async function fetchBookings() {
    bookings = await $.getJSON(base_url + "api/bookings");
  }

  async function toggleRoom(id, active) {
    await $.ajax({
      url: `${base_url}api/rooms/${id}/toggle`,
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify({ active }),
    });
    await loadAll();
  }

  async function addRoom() {
    const name = $("#newRoomName").val();
    const floor = 1;
    const capacity = 30;
    const color = $("#newRoomColor").val();

    if (!name || !floor || !capacity) return alert("Lengkapi data ruangan!");

    const res = await $.ajax({
      url: base_url + "api/rooms/create",
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify({ name, floor, capacity, color, active: 1 }),
    });

    // If server responds OK (no error thrown)
    alert("Ruangan berhasil ditambahkan!");
    $("#newRoomName").val("");
    $("#newRoomFloor").val("");
    $("#newRoomCapacity").val("");
    await loadAll();
  }

  async function deleteRoom(id) {
    if (!confirm("Hapus ruangan ini? Data booking terkait juga akan terhapus."))
      return;
    await $.ajax({
      url: `${base_url}api/rooms/delete/${id}`,
      method: "POST",
    });
    await loadAll();
  }

  async function updateRoom(id, data) {
    await $.ajax({
      url: `${base_url}api/rooms/update/${id}`,
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify(data),
    });
    await loadAll();
  }

  async function createBooking() {
    const roomId = parseInt($roomSelect.val());
    const date = $("#adminDate").val() || today();
    const start = $("#adminFrom").val();
    const end = $("#adminTo").val();
    const purpose = $("#adminPurpose").val();

    if (!roomId || !date || !start || !end)
      return alert("Lengkapi semua data booking.");

    if (start >= end)
      return alert("Waktu selesai harus lebih besar dari waktu mulai.");

    try {
      await $.ajax({
        url: base_url + "api/bookings/create",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({
          room_id: roomId,
          date,
          start_time: start,
          end_time: end,
          purpose: purpose || "Tidak ada keterangan",
        }),
      });
      alert("Booking berhasil ditambahkan!");
      await loadAll();
    } catch (err) {
      const msg =
        (err && err.responseJSON && err.responseJSON.message) ||
        "Gagal menambah booking.";
      alert(msg);
    }
  }

  async function deleteBooking(id) {
    if (!confirm("Hapus booking ini?")) return;
    await $.ajax({
      url: `${base_url}api/bookings/delete/${id}`,
      method: "POST",
    });
    await loadAll();
  }

  // ---------- Render ----------
  function renderMiniCalendar() {
    if (!$miniCalendar.length) return;

    const firstDay = new Date(currentYear, currentMonth, 1);
    const lastDay = new Date(currentYear, currentMonth + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startDay = firstDay.getDay();

    const monthNames = [
      "Januari",
      "Februari",
      "Maret",
      "April",
      "Mei",
      "Juni",
      "Juli",
      "Agustus",
      "September",
      "Oktober",
      "November",
      "Desember",
    ];
    $currentMonthLabel.text(`${monthNames[currentMonth]} ${currentYear}`);

    let html = "";

    for (let i = 0; i < startDay; i++) {
      html += `<div class="calendar-day empty"></div>`;
    }

    for (let d = 1; d <= daysInMonth; d++) {
      const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(
        2,
        "0"
      )}-${String(d).padStart(2, "0")}`;
      const isToday = dateStr === today();
      const dayBookings = bookings.filter((b) => b.date === dateStr);

      let dotsHtml = "";
      rooms.forEach((r) => {
        if (r.active && dayBookings.some((b) => b.room_id == r.id)) {
          dotsHtml += `<span class="dot" style="background-color: ${
            r.color || "#0d6efd"
          }" title="${r.name} Booked"></span>`;
        }
      });

      html += `
        <div class="calendar-day ${
          isToday ? "today" : ""
        } cursor-pointer" data-date="${dateStr}">
            <div>${d}</div>
            <div class="calendar-dots">${dotsHtml}</div>
        </div>`;
    }

    $miniCalendar.html(html);

    // bind click (use delegated event to avoid inline onclick)
    $miniCalendar.find(".calendar-day.cursor-pointer").on("click", function () {
      const dateStr = $(this).data("date");
      openDailySchedule(dateStr);
    });
  }

  window.openDailySchedule = function (dateStr) {
    if (!dailyScheduleModal) return;

    $dailyScheduleDate.text(formatTanggal(dateStr));

    let headerHtml = `<th style="width: 60px;">Jam</th>`;
    rooms.forEach((r) => {
      if (r.active) headerHtml += `<th>${r.name}</th>`;
    });
    $dailyScheduleHeader.html(headerHtml);

    let bodyHtml = "";
    const dayBookings = bookings.filter((b) => b.date === dateStr);

    for (let h = 0; h < 24; h++) {
      const timeLabel = `${String(h).padStart(2, "0")}:00`;
      bodyHtml += `<tr><td class="bg-light fw-bold">${timeLabel}</td>`;

      rooms.forEach((r) => {
        if (!r.active) return;

        const isBooked = dayBookings.find((b) => {
          if (b.room_id !== r.id) return false;
          const startH = parseInt(b.start_time.split(":")[0]);
          const endH = parseInt(b.end_time.split(":")[0]);
          return h >= startH && h < endH;
        });

        let cellContent = "";
        if (isBooked) {
          const color = r.color || "#0d6efd";
          cellContent = `<div class="p-1 rounded text-white small" style="background-color: ${color};" title="${isBooked.start_time} - ${isBooked.end_time}">Booked</div>`;
        }
        bodyHtml += `<td>${cellContent}</td>`;
      });

      bodyHtml += `</tr>`;
    }

    $dailyScheduleBody.html(bodyHtml);
    dailyScheduleModal.show();
  };

  function renderRooms() {
    if (!$roomList.length) return;
    const html = rooms
      .filter((r) => r.active)
      .map(
        (r) => `
      <div class="card p-3 cursor-pointer room-item" data-id="${
        r.id
      }" style="border-left: 5px solid ${r.color || "#0d6efd"}">
        <div class="d-flex justify-content-between">
          <div>
            <h6 class="mb-1">${r.name}</h6>
          </div>
        </div>
      </div>`
      )
      .join("");
    $roomList.html(html);

    $roomList.find(".room-item").on("click", function () {
      const id = $(this).data("id");
      openRoomDetail(id);
    });
  }

  window.openRoomDetail = function (id) {
    if (!rooms || !rooms.length) {
      console.error("Rooms not loaded yet.");
      return;
    }
    const room = rooms.find((r) => parseInt(r.id) === parseInt(id));
    if (!room) {
      alert("Data ruangan tidak ditemukan!");
      return;
    }

    const upcoming = bookings
      .filter((b) => parseInt(b.room_id) === parseInt(id))
      .sort((a, b) => a.date.localeCompare(b.date));

    $("#modalRoomName").text(room.name);
    $("#modalRoomInfo").text(
      `Lantai ${room.floor} • Kapasitas ${room.capacity} orang`
    );

    $("#modalRoomBookings").html(
      upcoming.length
        ? upcoming
            .map(
              (b) =>
                `<div>${formatTanggal(b.date)} • ${b.start_time}–${
                  b.end_time
                }</div>`
            )
            .join("")
        : `<small class="text-muted">Belum ada jadwal booking.</small>`
    );

    roomModal.show();
  };

  function renderRoomManage() {
    if (!$roomManage.length) return;
    const html = rooms
      .map(
        (r) => `
      <div class="d-flex justify-content-between align-items-center p-2 border rounded bg-white">
        <div class="d-flex align-items-center gap-2">
            <input type="color" class="form-control form-control-color input-room-color" value="${
              r.color || "#0d6efd"
            }" title="Ubah Warna" data-room-id="${r.id}">
            <div>
              <div class="fw-semibold">${r.name}</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-danger btn-delete-room" data-room-id="${
              r.id
            }"><i class="bi bi-trash"></i></button>
        </div>
      </div>`
      )
      .join("");
    $roomManage.html(html);

    // color changes and deletes
    $roomManage.find(".input-room-color").on("change", function () {
      const id = $(this).data("room-id");
      updateRoom(id, { color: $(this).val() });
    });
    $roomManage.find(".btn-delete-room").on("click", function () {
      const id = $(this).data("room-id");
      deleteRoom(id);
    });

    if ($roomSelect.length) {
      const options = rooms
        .filter((r) => r.active)
        .map((r) => `<option value="${r.id}">${r.name}</option>`)
        .join("");
      $roomSelect.html(options);
    }
  }

  function renderBookings() {
    if (!$bookingList.length) return;
    const html = bookings
      .map((b) => {
        const room = rooms.find((r) => r.id === b.room_id);
        return `
          <div class="card p-3 d-flex flex-row justify-content-between align-items-center">
            <div>
              <strong>${room?.name}</strong>
              <span class="badge bg-light text-dark border ms-2">${
                b.purpose || "Tidak ada keterangan"
              }</span>
              <br>
              <small class="text-muted">${formatTanggal(b.date)} • ${
          b.start_time
        }-${b.end_time}</small>
            </div>
            <button class="btn btn-sm btn-outline-danger btn-delete-booking" data-id="${
              b.id
            }"><i class="bi bi-x-lg"></i></button>
          </div>`;
      })
      .join("");
    $bookingList.html(html);
    $bookingList.find(".btn-delete-booking").on("click", function () {
      deleteBooking($(this).data("id"));
    });
  }

  function isiDropdownPencarian() {
    if (!$searchRoom.length) return;
    const opts =
      `<option value="">Semua Ruangan</option>` +
      rooms.map((r) => `<option value="${r.id}">${r.name}</option>`).join("");
    $searchRoom.html(opts);
  }

  function cariJadwal() {
    const from = $("#searchFrom").val();
    const to = $("#searchTo").val();
    const roomId = $("#searchRoom").val();
    if (!from || !to)
      return alert("Silakan pilih rentang tanggal terlebih dahulu.");

    const result = bookings.filter((b) => {
      const within = b.date >= from && b.date <= to;
      const match = roomId ? b.room_id == roomId : true;
      return within && match;
    });

    const html = result.length
      ? result
          .map((b) => {
            const room = rooms.find((r) => r.id === b.room_id);
            return `<div class="card p-3">
              <div class="d-flex justify-content-between">
                <strong>${room.name}</strong>
                <span class="badge bg-light text-dark border">${
                  b.purpose || "Tidak ada keterangan"
                }</span>
              </div>
              <small>${formatTanggal(b.date)} • ${b.start_time}–${
              b.end_time
            }</small>
            </div>`;
          })
          .join("")
      : `<div class="text-muted text-center p-3">Tidak ada jadwal booking pada rentang tanggal tersebut.</div>`;

    $searchResult.html(html);
  }

  // ---------- Flatpickr initialization ----------
  function initFlatpickr() {
    if (typeof flatpickr === "undefined") {
      console.warn(
        "Flatpickr not detected. Make sure you included its JS before Booking.js"
      );
      return;
    }

    try {
      flatpickr("#adminDate", {
        dateFormat: "Y-m-d",
        allowInput: true,
        defaultDate: new Date(),
        locale: "id",
      });
    } catch (e) {
      console.warn("Failed to init adminDate flatpickr", e);
    }

    try {
      flatpickr("#adminFrom", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        allowInput: true,
        // minuteIncrement: 60, // Optional: remove if you want minute precision
        defaultDate: "13:00",
        locale: "id",
      });

      flatpickr("#adminTo", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        allowInput: true,
        // minuteIncrement: 60,
        defaultDate: "15:00",
        locale: "id",
      });
    } catch (e) {
      console.warn("Failed to init time pickers", e);
    }

    if ($("#searchFrom").length) {
      try {
        flatpickr("#searchFrom", { dateFormat: "Y-m-d", allowInput: true });
      } catch (e) {
        console.warn("Failed to init searchFrom flatpickr", e);
      }
    }
    if ($("#searchTo").length) {
      try {
        flatpickr("#searchTo", { dateFormat: "Y-m-d", allowInput: true });
      } catch (e) {
        console.warn("Failed to init searchTo flatpickr", e);
      }
    }
  }

  // resilient loader: wait until flatpickr exists before init.
  (function waitAndInitFlatpickr(maxRetries = 50, interval = 100) {
    let tries = 0;
    const id = setInterval(() => {
      tries++;
      if (typeof flatpickr !== "undefined") {
        clearInterval(id);
        try {
          initFlatpickr();
          console.info("Flatpickr initialized.");
        } catch (e) {
          console.error("Error initializing Flatpickr:", e);
        }
      } else if (tries >= maxRetries) {
        clearInterval(id);
        console.warn(
          "Flatpickr not detected after waiting. Make sure flatpickr script is included."
        );
      }
    }, interval);
  })();

  // ---------- Main load ----------
  async function loadAll() {
    await fetchRooms();
    await fetchBookings();

    renderMiniCalendar();
    renderRooms();
    if ($roomManage.length) renderRoomManage();
    if ($bookingList.length) renderBookings();
    if ($searchRoom.length) isiDropdownPencarian();
  }

  // ---------- Events ----------
  $("#btnSearch").on("click", cariJadwal);
  $("#createBtn").on("click", createBooking);
  $("#btnAddRoom").on("click", addRoom);

  // Expose global functions used by HTML inline handlers if any
  window.deleteRoom = deleteRoom;
  window.toggleRoom = toggleRoom;

  $("#prevMonth").on("click", function () {
    currentMonth--;
    if (currentMonth < 0) {
      currentMonth = 11;
      currentYear--;
    }
    renderMiniCalendar();
  });

  $("#nextMonth").on("click", function () {
    currentMonth++;
    if (currentMonth > 11) {
      currentMonth = 0;
      currentYear++;
    }
    renderMiniCalendar();
  });

  // Base URL injected from layout
  window.base_url = $("meta[name='base-url']").attr("content") || "/";

  // Start
  loadAll();

  // --- Debugging checks (helpful to see why AM/PM still shows) ---
  console.log("flatpickr:", typeof flatpickr);
  const adminFromEl = $("#adminFrom")[0];
  const adminToEl = $("#adminTo")[0];
  console.log(
    "#adminFrom instance:",
    adminFromEl ? adminFromEl._flatpickr : undefined
  );
  console.log(
    "#adminTo instance:  ",
    adminToEl ? adminToEl._flatpickr : undefined
  );
  console.log("#adminFrom classes:", $("#adminFrom").attr("class"));
  console.log("#adminTo classes:  ", $("#adminTo").attr("class"));
  if (adminFromEl && adminFromEl._flatpickr) {
    const f = adminFromEl._flatpickr;
    console.log(
      "time_24hr:",
      f.config.time_24hr,
      "dateFormat:",
      f.config.dateFormat,
      "defaultDate:",
      f.config.defaultDate
    );
  }
});
