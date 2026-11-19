<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian Farmasi</title>
    <link rel="stylesheet" href="<?= CSS_URL ?>montserrat.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .display-container {
            width: 100vw;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f5f5f5;
        }

        .info-header {
            background: linear-gradient(135deg, #004e96 0%, #005db5 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .info-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .info-header-logo {
            width: 80px;
            height: 80px;
            background: #fff;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            flex-shrink: 0;
        }

        .info-header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .info-header-title {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .info-header-time {
            display: flex;
            flex-direction: column;
            gap: 3px;
            text-align: right;
            flex-shrink: 0;
        }

        .time-display {
            font-size: 36px;
            font-weight: 700;
            line-height: 1;
        }

        .date-display {
            font-size: 16px;
            font-weight: 500;
            opacity: 0.9;
        }

        .content-wrapper {
            display: flex;
            gap: 0;
            flex: 1;
            overflow: hidden;
        }

        .rooms-list-section {
            flex: 0 0 50%;
            background: white;
            padding: 15px;
            overflow-y: auto;
            border-right: 2px solid #ddd;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            align-content: start;
        }

        .rooms-list-header {
            grid-column: 1 / -1;
            font-size: 18px;
            font-weight: 700;
            color: #004e96;
            padding: 10px;
            background: #e8f4f8;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .room-list-item {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 0;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 5px solid #004e96;
            border-right: 5px solid transparent;
        }

        .room-list-item.active {
            background: #e8f4f8;
            border-left-color: #00b4d8;
            border-right-color: #dc3545;
        }

        .room-list-title { font-size: 22px; font-weight: 700; color: #004e96; margin: 0 0 3px 0; }
        .room-list-class { font-size: 16px; color: #666; margin: 0 0 6px 0; }
        .room-list-stats { font-size: 20px; color: #333; display: flex; gap: 15px; font-weight: 700; }
        .room-list-stats .occupied { color: #dc3545; font-weight: 800; }

        .legend {
            font-size: 14px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .legend-item { display: flex; align-items: center; gap: 3px; }
        .legend-color { width: 10px; height: 10px; border-radius: 2px; }

        .classes-detail-section {
            flex: 0 0 50%;
            background: white;
            padding: 15px;
            overflow-y: auto;
            border-right: 4px solid #dc3545;
            display: flex;
            flex-direction: column;
        }

        .class-header {
            text-align: center;
            margin-bottom: 18px;
            padding: 18px 15px;
            text-transform: capitalize;
            border-bottom: 3px solid #e0e0e0;
            flex-shrink: 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .class-room-name { font-size: 42px; font-weight: 800; color: #004e96; margin: 0 0 8px 0; }
        .class-room-info { font-size: 26px; color: #555; margin: 0 0 10px 0; font-weight: 700; }
        .class-stats { font-size: 22px; color: #dc3545; margin-top: 10px; font-weight: 800; }
        .class-content { flex: 1; overflow-y: auto; }
        .class-item { background: #f9f9f9; border-radius: 8px; padding: 15px; margin-bottom: 16px; border: 2px solid #e8e8e8; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .class-name { font-size: 26px; font-weight: 800; color: #fff; margin: 0 0 14px 0; padding: 12px 15px; background: linear-gradient(135deg, #004e96 0%, #005db5 100%); border-radius: 6px; border-left: 5px solid #dc3545; text-align: left; }
        
        .class-beds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 12px;
        }

        .class-bed-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 22px 14px;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            min-height: 130px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .class-bed-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .class-bed-item.available { 
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%); 
            color: white; 
            border-color: #28a745; 
            font-weight: 700;
        }
        .class-bed-item.occupied { 
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
            color: white; 
            border-color: #dc3545; 
            opacity: 0.9;
        }

        .beds-detail-section {
            display: none;
            flex: 0 0 45%;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            padding: 30px;
            overflow-y: auto;
            flex-direction: column;
            color: white;
        }

        .beds-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid rgba(255,255,255,0.3);
            text-transform: capitalize;
            flex-shrink: 0;
        }

        .beds-room-name { font-size: 42px; font-weight: 700; margin: 0 0 5px 0; }
        .beds-room-class { font-size: 26px; opacity: 0.95; margin: 0 0 12px 0; }
        .beds-stats { font-size: 24px; display: flex; justify-content: center; gap: 20px; opacity: 0.95; font-weight: 600; }

        .beds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 12px;
            animation: fadeInOut 0.5s ease;
            flex: 1;
        }

        @keyframes fadeInOut { from { opacity: 0; } to { opacity: 1; } }

        .bed-item {
            background: white;
            color: #004e96;
            border-radius: 6px;
            padding: 15px 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: all 0.2s ease;
        }

        .bed-item.available { background: #28a745; color: white; transform: scale(1.08); }
        .bed-item.occupied { background: #dc3545; color: white; opacity: 0.85; }

        .bed-number { font-size: 26px; font-weight: 700; margin-bottom: 4px; }
        .bed-status { font-size: 18px; font-weight: 600; opacity: 0.95; }

        .beds-legend {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid rgba(255,255,255,0.3);
            font-size: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-shrink: 0;
        }

        .beds-legend-item { display: flex; align-items: center; gap: 6px; font-weight: 600; }
        .beds-legend-color { width: 16px; height: 16px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="display-container">
    <!-- Header -->
    <div class="info-header">
        <div class="info-header-left">
            <div class="info-header-logo">
                <img src="<?=UPLOAD_URL?>images/logo/LOGO_RSHH_big.png" alt="Logo RS">
            </div>
            <div class="info-header-title">INFORMASI KETERSEDIAAN KAMAR</div>
        </div>
        <div class="info-header-time">
            <div class="time-display" id="time-display">-</div>
            <div class="date-display" id="date-display">-</div>
        </div>
    </div>

    <!-- Content -->
    <div class="content-wrapper">
        <!-- LEFT: Room List (2 Columns) -->
        <div class="rooms-list-section" id="rooms-list-container">
            <!-- Rooms will be populated by JavaScript in 2 columns -->
        </div>

        <!-- MIDDLE: Classes Detail -->
        <div class="classes-detail-section">
            <div class="class-header"></div>
            <div class="class-content"></div>
        </div>

        <!-- RIGHT: Beds Detail -->
        <div class="beds-detail-section">
            <div class="beds-header"></div>
            <div class="beds-grid"></div>
            <div class="beds-legend">
                <div class="beds-legend-item"><div class="beds-legend-color" style="background: #28a745;"></div><span>Tersedia</span></div>
                <div class="beds-legend-item"><div class="beds-legend-color" style="background: #dc3545;"></div><span>Terisi</span></div>
            </div>
        </div>
    </div>
</div>

<script>
const roomsData = <?= !empty($roomsData) ? json_encode($roomsData) : '[]' ?>;

let currentRoomIndex = 0;
let rotationInterval;

function updateTime() {
    const now = new Date();
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const dayName = days[now.getDay()];
    const date = String(now.getDate()).padStart(2, '0');
    const month = months[now.getMonth()];
    const year = now.getFullYear();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const timeHMS = `${hours}:${minutes} WIB`;
    const timeDate = `${dayName}, ${date} ${month} ${year}`;
    if(document.getElementById('time-display')) document.getElementById('time-display').textContent = timeHMS;
    if(document.getElementById('date-display')) document.getElementById('date-display').textContent = timeDate;
}

function displayRoom(index) {
    if (roomsData.length === 0) return; // No data available
    
    const room = roomsData[index];
    const classHeader = document.querySelector('.class-header');
    const classContent = document.querySelector('.class-content');
    let classStats = `${room.totalBeds} Tempat | ${room.availableBeds} Tersedia | ${room.totalBeds - room.availableBeds} Terisi`;
    classHeader.innerHTML = `<h2 class="class-room-name">${room.name}</h2><p class="class-room-info">${room.class}</p><div class="class-stats">${classStats}</div>`;
    let classHTML = '';
    room.classes.forEach(cls => {
        let bedsHTML = '';
        cls.beds.forEach((bed, idx) => {
            const isAvailable = cls.available[idx] === 1;
            const bedStatus = isAvailable ? 'Kosong' : 'Terisi';
            bedsHTML += `<div class="class-bed-item ${isAvailable ? 'available' : 'occupied'}" title="${bed} - ${bedStatus}">
                            <div style="font-size: 32px; font-weight: 900; margin-bottom: 8px; line-height: 1;">${bed}</div>
                            <div style="font-size: 18px; font-weight: 700; letter-spacing: 0.5px;">${bedStatus}</div>
                        </div>`;
        });
        classHTML += `<div class="class-item"><p class="class-name">${cls.name}</p><div class="class-beds-grid">${bedsHTML}</div></div>`;
    });
    classContent.innerHTML = classHTML;
    
    // Update active room in list
    document.querySelectorAll('.room-list-item').forEach((el, idx) => { 
        el.classList.toggle('active', idx === index); 
    });
}

function populateRoomsList() {
    const container = document.getElementById('rooms-list-container');
    let html = '<div class="rooms-list-header">📋 Daftar Kamar</div>';
    
    roomsData.forEach(room => {
        const occupiedBeds = room.totalBeds - room.availableBeds;
        html += `<div class="room-list-item">
                    <div class="room-list-title">${room.name}</div>
                    <p class="room-list-class">${room.class}</p>
                    <div class="room-list-stats">
                        <div>Total: ${room.totalBeds}</div>
                        <div>Tersedia: ${room.availableBeds}</div>
                        <div class="occupied">Terisi: ${occupiedBeds}</div>
                    </div>
                </div>`;
    });
    
    container.innerHTML = html;
    
    // Add click listeners to room items
    document.querySelectorAll('.room-list-item').forEach((el, idx) => {
        el.addEventListener('click', () => {
            clearInterval(rotationInterval);
            currentRoomIndex = idx;
            rotateRooms();
            rotationInterval = setInterval(rotateRooms, 8000);
        });
    });
}

function rotateRooms() {
    displayRoom(currentRoomIndex);
    currentRoomIndex = (currentRoomIndex + 1) % roomsData.length;
}

document.addEventListener('DOMContentLoaded', function() {
    updateTime();
    setInterval(updateTime, 1000);
    
    // Populate rooms list from database
    populateRoomsList();
    
    // Start rotation if data is available
    if (roomsData.length > 0) {
        rotateRooms();
        rotationInterval = setInterval(rotateRooms, 8000);
    }
});
</script>
</body>
</html>
