exports.get_hari = (tanggal) => {
    const date = new Date(tanggal);
    const namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
    const hari = namaHari[date.getDay()];
    return hari;
};

exports.timestamp_format = (timestamp) => {
    // return timestamp ? moment(timestamp).format('YYYY-MM-DD HH:mm:ss') : null;
    if (!timestamp) return null;
    const date = new Date(timestamp);
    const options = {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    };

    const formatted = new Intl.DateTimeFormat('sv-SE', options).format(date);
    return formatted.replace('T', ' ');
};

exports.plus_minute = (date, clock, max = true, farmasi = false) => {
    let start_date = this.join_date(date, clock);
    if(max === true) { 
        start_date = new Date(start_date.getTime() + 2 * 60000);
    }
    
    let start_now = new Date();
    if(farmasi == false) start_now = new Date(start_now.getTime() + 5 * 60000);

    if (start_now >= start_date) {
        const end_date = new Date(start_now.getTime() + 10 * 60000);
        return { start: start_now.toTimeString().slice(0, 5), end: end_date.toTimeString().slice(0, 5) };
    }

    const end_date = new Date(start_date.getTime() + 10 * 60000);
    return { start: start_date.toTimeString().slice(0, 5), end: end_date.toTimeString().slice(0, 5) };
}

exports.join_date = (date, clock) => {
    const [hour, minute] = clock.split(":");
    const date_obj = new Date(`${date}T${hour.padStart(2, "0")}:${minute.padStart(2, "0")}:00+07:00`);
    return date_obj;
}