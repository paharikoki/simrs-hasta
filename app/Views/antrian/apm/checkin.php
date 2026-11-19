<section class="panel checkin-panel service-view" data-service-view="checkin" hidden>
    <button type="button" class="service-back" onclick="showApmServiceMenu()"><i class="fas fa-arrow-left"></i> KEMBALI KE PILIHAN LAYANAN</button>
    <h2>Cari Reservasi Hari Ini</h2>
    <p class="helper">Masukkan kode booking, No. RM, NIK, No. Kartu BPJS, atau No. Referensi.</p>
    <form id="form-apm-checkin" autocomplete="off">
        <input type="text" class="booking-input" id="kodebooking" name="kodebooking" maxlength="50" placeholder="BOOKING / RM / NIK / KARTU / REFERENSI" required autofocus aria-label="Identitas reservasi">
        <div class="keyboard" id="keyboard" aria-label="Papan tombol layar sentuh"></div>
        <button type="submit" id="btn-checkin" class="checkin-button"><i class="fas fa-check-circle"></i>&nbsp; CHECK-IN</button>
    </form>
</section>
