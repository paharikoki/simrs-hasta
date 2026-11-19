<?php
// =======================================================
// ⚙️  KONFIGURASI ADS / SPONSOR / PENGUMUMAN
// =======================================================
// Ganti $showAds = false; untuk MENYEMBUNYIKAN panel iklan
$showAds = false;

// Daftar file iklan — bisa video (.mp4/.webm/.ogg) atau gambar (.jpg/.png/.webp dll)
// File disimpan di folder: assets/video/ atau assets/img/
$adsPlaylist = [
    'assets/video/jasaraharja.mp4',
    // 'assets/video/RSHASTA1.mp4',
    // 'assets/img/sponsor_1.jpg',
];
// =======================================================

// Bangun playlist yang benar-benar ada di server
$adsFiles = [];
if ($showAds) {
    foreach ($adsPlaylist as $file) {
        if (file_exists(FCPATH . $file)) {
            $adsFiles[] = base_url($file);
        }
    }
}
$hasAds = !empty($adsFiles);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Tempat Tidur - <?=METATITLE?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f5f5;
            overflow: hidden;
        }

        .display-container {
            width: 100vw;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f5f5f5;
            overflow: hidden;
        }

        /* ──────────────── HEADER ──────────────── */
        .display-header {
            background: linear-gradient(135deg, #004e96 0%, #005db5 100%);
            color: white;
            padding: clamp(10px, 2vw, 15px) clamp(15px, 3vw, 20px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: clamp(8px, 1.5vw, 15px);
            flex: 1;
        }

        .header-logo {
            width: clamp(50px, 8vw, 70px);
            height: clamp(50px, 8vw, 70px);
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            flex-shrink: 0;
        }

        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .header-title {
            font-size: clamp(18px, 3vw, 28px);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .header-time {
            display: flex;
            flex-direction: column;
            gap: 2px;
            text-align: right;
            flex-shrink: 0;
        }

        .time-display {
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 700;
        }

        .date-display {
            font-size: clamp(12px, 1.8vw, 14px);
            opacity: 0.95;
            font-weight: 600;
        }

        /* ──────────────── LAYOUT UTAMA ──────────────── */
        .display-content {
            display: flex;
            flex: 1;
            gap: 0;
            overflow: hidden;
        }

        /* ──────────────── PANEL KIRI: Daftar Kamar ──────────────── */
        .rooms-panel {
            flex: 0 0 50%;
            background: white;
            padding: clamp(10px, 1.5vw, 15px);
            overflow: hidden;           /* TANPA scroll — tampilan disesuaikan */
            border-right: 2px solid #ddd;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(8px, 1.2vw, 12px);
            align-content: start;
        }

        /* Ketika ads aktif → panel kiri menyempit → paksa semua muat */
        .display-content.has-ads .rooms-panel {
            flex: 0 0 32%;
            padding: clamp(8px, 1.2vw, 12px);
            gap: clamp(5px, 0.8vw, 8px);
        }

        .rooms-header {
            grid-column: 1 / -1;
            font-size: clamp(14px, 2.2vw, 18px);
            font-weight: 700;
            color: #004e96;
            padding: clamp(5px, 0.7vw, 8px) clamp(7px, 1vw, 10px);
            background: #e8f4f8;
            border-radius: 5px;
            margin-bottom: 2px;
        }

        .display-content.has-ads .rooms-header {
            font-size: clamp(12px, 1.6vw, 16px);
        }

        .room-item {
            background: #f8f9fa;
            border-radius: 5px;
            padding: clamp(8px, 1.2vw, 12px);
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid #004e96;
            border-right: 4px solid transparent;
        }

        .display-content.has-ads .room-item {
            padding: clamp(5px, 0.8vw, 9px) clamp(5px, 0.8vw, 9px);
        }

        .room-item.active {
            background: #e8f4f8;
            border-left-color: #00b4d8;
            border-right-color: #dc3545;
        }

        /* Font room-item memakai clamp untuk scale otomatis */
        .room-name  { font-size: clamp(16px, 2.5vw, 22px); font-weight: 700; color: #004e96; margin: 0 0 2px 0; line-height: 1.2; }
        .room-class { font-size: clamp(12px, 1.8vw, 16px); color: #666; margin: 0 0 4px 0; line-height: 1.1; }
        .room-stats { font-size: clamp(12px, 1.8vw, 16px); color: #333; display: flex; gap: 6px; font-weight: 600; flex-wrap: wrap; }
        .stat-label { color: #555; font-weight: 600; }
        .stat-value { font-size: clamp(18px, 2.8vw, 26px); font-weight: 900; }
        .stat-total    { color: #004e96; }
        .stat-available { color: #28a745; }
        .stat-occupied  { color: #dc3545; }

        /* Overrides when ads active */
        .display-content.has-ads .room-name { font-size: clamp(11px, 1.3vw, 17px); }
        .display-content.has-ads .room-class { font-size: clamp(9px, 1vw, 13px); }
        .display-content.has-ads .room-stats { font-size: clamp(9px, 1vw, 13px); }
        .display-content.has-ads .stat-value { font-size: clamp(13px, 1.6vw, 20px); }


        /* ──────────────── PANEL TENGAH: Detail Kamar ──────────────── */
        .details-panel {
            flex: 0 0 50%;
            background: white;
            padding: clamp(10px, 1.5vw, 15px);
            overflow-y: auto;
            border-right: 4px solid #dc3545;
            display: flex;
            flex-direction: column;
        }

        /* Ketika ads aktif → detail tetap 50% */
        .display-content.has-ads .details-panel {
            flex: 0 0 48%;
        }

        .detail-header {
            text-align: center;
            padding-bottom: clamp(8px, 1.5vw, 15px);
            border-bottom: 3px solid #e0e0e0;
            margin-bottom: clamp(8px, 1.5vw, 15px);
            flex-shrink: 0;
        }

        .detail-room-name { font-size: clamp(28px, 5vw, 42px); font-weight: 800; color: #004e96; margin: 0 0 8px 0; }
        .detail-room-info { font-size: clamp(18px, 3vw, 26px); color: #555; font-weight: 700; margin: 0 0 10px 0; }
        .detail-stats { font-size: clamp(14px, 2vw, 18px); color: #333; font-weight: 600; display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap; }
        .detail-stats .stat-value { font-size: clamp(20px, 3.5vw, 32px); font-weight: 900; }

        .detail-content { flex: 1; overflow-y: auto; }
        .detail-item { background: #f9f9f9; border-radius: 8px; padding: clamp(10px, 1.5vw, 15px); margin-bottom: clamp(10px, 1.5vw, 16px); border: 2px solid #e8e8e8; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .item-name { font-size: clamp(18px, 3vw, 26px); font-weight: 800; color: #fff; margin: 0 0 clamp(8px, 1.5vw, 14px) 0; padding: clamp(8px, 1.2vw, 12px) clamp(10px, 1.5vw, 15px); background: linear-gradient(135deg, #004e96 0%, #005db5 100%); border-radius: 6px; border-left: 5px solid #dc3545; text-align: left; }

        .beds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(clamp(100px, 12vw, 130px), 1fr));
            gap: clamp(8px, 1.2vw, 12px);
        }

        .bed-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: clamp(14px, 2vw, 22px) clamp(10px, 1.5vw, 14px);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            min-height: clamp(110px, 15vw, 130px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .bed-item:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }

        .bed-item.available {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-color: #28a745;
            font-weight: 700;
        }

        .bed-item.occupied {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-color: #dc3545;
            opacity: 0.9;
        }

        .bed-number { font-size: clamp(22px, 4vw, 32px); font-weight: 900; margin-bottom: clamp(4px, 0.8vw, 8px); line-height: 1; }
        .bed-status { font-size: clamp(14px, 2.2vw, 18px); font-weight: 700; letter-spacing: 0.5px; }

        /* ──────────────── PANEL KANAN: Ads / Sponsor ──────────────── */
        .ads-panel {
            display: none;          /* Tersembunyi by default */
            flex-direction: column;
            background: #000;
            overflow: hidden;
        }

        /* Muncul hanya saat layout punya class has-ads */
        .display-content.has-ads .ads-panel {
            display: flex;
            flex: 0 0 22%;
        }

        .ads-media-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: #000;
            overflow: hidden;
        }

        .ads-media-container video,
        .ads-media-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;          /* Ditampilkan via JS satu per satu */
        }
    </style>
</head>
<body>
    <div class="display-container">
        <!-- Display Header -->
        <div class="display-header">
            <div class="header-left">
                <div class="header-logo">
                    <img src="<?=UPLOAD_URL?>images/logo/LOGO_RSHH_big.png" alt="Logo RS">
                </div>
                <div class="header-title">INFORMASI KETERSEDIAAN KAMAR</div>
            </div>
            <div class="header-time">
                <div class="time-display" id="time-display">-</div>
                <div class="date-display" id="date-display">-</div>
            </div>
        </div>

        <!-- Display Content -->
        <div class="display-content <?= $hasAds ? 'has-ads' : '' ?>">

            <!-- KIRI: Daftar Kamar -->
            <div class="rooms-panel" id="rooms-container">
                <div class="rooms-header">📋 Daftar Kamar</div>
            </div>

            <!-- TENGAH: Detail Kamar -->
            <div class="details-panel">
                <div class="detail-header">
                    <h2 class="detail-room-name" id="detail-room-name">-</h2>
                    <p class="detail-room-info" id="detail-room-info">-</p>
                    <p class="detail-stats" id="detail-stats">-</p>
                </div>
                <div class="detail-content" id="detail-content">
                    <!-- Bed details will be populated here -->
                </div>
            </div>

            <!-- KANAN: Ads / Sponsor / Pengumuman -->
            <div class="ads-panel" id="ads-panel">
                <div class="ads-media-container" id="ads-media-container">
                    <video
                        id="ads-video"
                        autoplay muted playsinline
                        disablepictureinpicture
                        controlslist="nodownload noplaybackrate nofullscreen"
                    ></video>
                    <img id="ads-image" alt="Sponsor">
                </div>
            </div>

        </div>
    </div>

    <script>
        let roomsData = <?= !empty($roomsData) ? json_encode($roomsData) : '[]' ?>;

let currentRoomIndex = 0;
let rotationInterval;
let lastRefreshTime = Date.now();
const ROTATION_INTERVAL_MS = 6000;
const REFRESH_INTERVAL_MS  = 18000;
const REFRESH_DELAY_MS     = 2000;

/* ── Jam & Tanggal ── */
function updateTime() {
    const now    = new Date();
    const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const hms    = `${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}:${String(now.getSeconds()).padStart(2,'0')} WIB`;
    const date   = `${days[now.getDay()]}, ${String(now.getDate()).padStart(2,'0')} ${months[now.getMonth()]} ${now.getFullYear()}`;
    if (document.getElementById('time-display')) document.getElementById('time-display').textContent = hms;
    if (document.getElementById('date-display')) document.getElementById('date-display').textContent = date;
}

/* ── Urutan tampil kamar ── */
function sortRooms() {
    const priority = {
        'GARUDA VIP':1,'GARUDA 2':2,'GARUDA 3 DEWASA':3,'GARUDA 3 ANAK':4,
        'RAJAWALI':5,'CAMAR ( ISOLASI )':6,'KASUARI 2':7,'KASUARI 3':8,
        'RUANG BAYI SAKIT':9,'RUANG BAYI SEHAT':10,'HCU':11,'ICU':12,
    };
    roomsData.sort((a,b) => (priority[a.name]??999) - (priority[b.name]??999));
    currentRoomIndex = 0;
}

/* ── Tampilkan detail satu kamar ── */
function displayRoom(index) {
    if (!roomsData.length) return;
    if (index >= roomsData.length) { currentRoomIndex = 0; index = 0; }

    const room        = roomsData[index];
    const occupiedBeds = room.totalBeds - room.availableBeds;

    document.getElementById('detail-room-name').textContent  = room.name;
    document.getElementById('detail-room-info').textContent  = room.class;
    document.getElementById('detail-stats').innerHTML =
        `<span class="stat-total"><span class="stat-value">${room.totalBeds}</span> Tempat</span> | ` +
        `<span class="stat-available"><span class="stat-value">${room.availableBeds}</span> Tersedia</span> | ` +
        `<span class="stat-occupied"><span class="stat-value">${occupiedBeds}</span> Terisi</span>`;

    let contentHTML = '';
    room.classes.forEach(cls => {
        let bedsHTML = '';
        cls.beds.forEach((bed, idx) => {
            const isAvail  = cls.available[idx] === 1;
            const bedStatus = isAvail ? 'Kosong' : 'Terisi';
            bedsHTML += `<div class="bed-item ${isAvail ? 'available' : 'occupied'}" title="${bed} - ${bedStatus}">
                            <div class="bed-number">${bed}</div>
                            <div class="bed-status">${bedStatus}</div>
                         </div>`;
        });
        contentHTML += `<div class="detail-item">
                            <p class="item-name">${cls.name}</p>
                            <div class="beds-grid">${bedsHTML}</div>
                        </div>`;
    });
    document.getElementById('detail-content').innerHTML = contentHTML;

    document.querySelectorAll('.room-item').forEach((el, idx) => el.classList.toggle('active', idx === index));
}

/* ── Bangun daftar kamar ── */
function populateRoomsList() {
    const container = document.getElementById('rooms-container');
    let html = '';
    roomsData.forEach((room, idx) => {
        const occupied = room.totalBeds - room.availableBeds;
        const active   = idx === currentRoomIndex ? 'active' : '';
        html += `<div class="room-item ${active}">
                    <div class="room-name">${room.name}</div>
                    <p class="room-class">${room.class}</p>
                    <div class="room-stats">
                        <div><span class="stat-label stat-total">Total:</span> <span class="stat-value stat-total">${room.totalBeds}</span></div>
                        <div><span class="stat-label stat-available">Tersedia:</span> <span class="stat-value stat-available">${room.availableBeds}</span></div>
                        <div><span class="stat-label stat-occupied">Terisi:</span> <span class="stat-value stat-occupied">${occupied}</span></div>
                    </div>
                 </div>`;
    });
    container.innerHTML = html;

    document.querySelectorAll('.room-item').forEach((el, idx) => {
        el.addEventListener('click', () => {
            clearInterval(rotationInterval);
            currentRoomIndex = idx;
            displayRoom(currentRoomIndex);
            checkAndRefreshData();
            rotationInterval = setInterval(rotateRooms, ROTATION_INTERVAL_MS);
        });
    });
}

function checkAndRefreshData() {
    if (Date.now() - lastRefreshTime >= REFRESH_INTERVAL_MS) {
        lastRefreshTime = Date.now();
        setTimeout(refreshRoomsData, REFRESH_DELAY_MS);
    }
}

function rotateRooms() {
    displayRoom(currentRoomIndex);
    currentRoomIndex = (currentRoomIndex + 1) % roomsData.length;
    checkAndRefreshData();
}

function refreshRoomsData() {
    lastRefreshTime = Date.now();
    const currentRoomName = roomsData[currentRoomIndex]?.name ?? null;
    fetch('<?= base_url('antrian/get_rooms_data_ajax') ?>')
        .then(r => r.json())
        .then(result => {
            if (result.status && result.data?.length > 0) {
                roomsData = result.data;
                sortRooms();
                if (currentRoomName) {
                    const ni = roomsData.findIndex(r => r.name === currentRoomName);
                    currentRoomIndex = ni !== -1 ? ni : 0;
                } else { currentRoomIndex = 0; }
                populateRoomsList();
                console.log('✅ Room data refreshed:', roomsData.length, 'rooms');
            }
        })
        .catch(err => console.error('❌ Error fetching room data:', err));
}

/* ── Ads / Sponsor Playlist ── */
(function initAds() {
    const playlist = <?= json_encode($adsFiles) ?>;
    if (!playlist || playlist.length === 0) return;

    const videoEl = document.getElementById('ads-video');
    const imageEl = document.getElementById('ads-image');
    let   current = 0;
    let   imgTimer = null;

    function playNext() {
        if (imgTimer) { clearTimeout(imgTimer); imgTimer = null; }
        if (current >= playlist.length) current = 0;

        const src     = playlist[current];
        const isVideo = /\.(mp4|webm|ogg)(\?.*)?$/i.test(src);

        if (isVideo) {
            imageEl.style.display = 'none';
            videoEl.style.display = 'block';
            videoEl.src = src;
            videoEl.load();
            videoEl.play().catch(() => { videoEl.muted = true; videoEl.play(); });
        } else {
            videoEl.pause();
            videoEl.style.display = 'none';
            imageEl.style.display = 'block';
            imageEl.src = src;
            imgTimer = setTimeout(() => { current++; playNext(); }, 10000); // gambar tampil 10 detik
        }
    }

    videoEl.addEventListener('ended', () => { current++; playNext(); });
    playNext();
})();

/* ── Init ── */
document.addEventListener('DOMContentLoaded', function() {
    updateTime();
    setInterval(updateTime, 1000);

    sortRooms();
    populateRoomsList();

    if (roomsData.length > 0) {
        lastRefreshTime = Date.now();
        rotateRooms();
        rotationInterval = setInterval(rotateRooms, ROTATION_INTERVAL_MS);
    } else {
        console.warn('⚠️ No rooms data available');
    }

    // Auto-reload full page setiap 10 menit
    setInterval(() => window.location.reload(), 10 * 60 * 1000);
});
    </script>
</body>
</html>