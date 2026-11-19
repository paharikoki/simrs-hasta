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
            width: clamp(130px, 8vw, 70px);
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
        }

        .display-content {
            display: flex;
            flex: 1;
            gap: 0;
            overflow: hidden;
        }

        .rooms-panel {
            flex: 0 0 50%;
            background: white;
    padding: clamp(10px, 1.5vw, 15px);
    overflow-y: auto;
    border-right: 2px solid #ddd;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(8px, 1.2vw, 12px);
    align-content: start;
}

.rooms-header {
    grid-column: 1 / -1;
    font-size: clamp(14px, 2.2vw, 18px);
    font-weight: 700;
    color: #004e96;
    padding: clamp(7px, 1vw, 10px);
    background: #e8f4f8;
    border-radius: 5px;
    margin-bottom: 5px;
}

.room-item {
    background: #f8f9fa;
    border-radius: 5px;
    padding: clamp(8px, 1.2vw, 12px);
    cursor: pointer;
    transition: all 0.3s ease;
    border-left: 5px solid #004e96;
    border-right: 5px solid transparent;
}

.room-item.active {
    background: #e8f4f8;
    border-left-color: #00b4d8;
    border-right-color: #dc3545;
}

.room-name { font-size: clamp(16px, 2.5vw, 22px); font-weight: 700; color: #004e96; margin: 0 0 3px 0; }
.room-class { font-size: clamp(12px, 1.8vw, 16px); color: #666; margin: 0 0 6px 0; }
.room-stats { font-size: clamp(12px, 1.8vw, 16px); color: #333; display: flex; gap: 12px; font-weight: 600; flex-wrap: wrap; }
.stat-label { color: #555; font-weight: 600; }
.stat-value { font-size: clamp(18px, 2.8vw, 26px); font-weight: 900; }
.stat-total { color: #004e96; }
.stat-available { color: #28a745; }
.stat-occupied { color: #dc3545; }

.details-panel {
    flex: 0 0 50%;
    background: white;
    padding: clamp(10px, 1.5vw, 15px);
    overflow-y: auto;
    border-right: 4px solid #dc3545;
    display: flex;
    flex-direction: column;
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

.bed-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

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
    </style>
    <style>
    /* Fullscreen entry button */
    #enter-fullscreen-btn {
        position: fixed;
        right: 18px;
        bottom: 18px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        border: none;
        padding: 10px 14px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        backdrop-filter: blur(4px);
    }
    #enter-fullscreen-btn.hide { display: none; }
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
                <div class="display-content">
                    <!-- LEFT: Room List -->
                    <div class="rooms-panel" id="rooms-container">
                        <div class="rooms-header">📋 Daftar Kamar</div>
                    </div>

                    <!-- RIGHT: Room Details -->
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
                </div>
            </div>
        </div>
    </div>

    <script>
        let roomsData = <?= !empty($roomsData) ? json_encode($roomsData) : '[]' ?>;

let currentRoomIndex = 0;
let rotationInterval;
let lastRefreshTime = Date.now();  // Track time-based refresh instead of rotation count
const ROTATION_INTERVAL_MS = 6000;  // 6 seconds - optimal for smooth transitions
const REFRESH_INTERVAL_MS = 18000;  // 18 seconds - total time between full data refreshes
const REFRESH_DELAY_MS = 2000;  // 2 seconds - delay before refresh happens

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
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const timeHMS = `${hours}:${minutes}:${seconds} WIB`;
    const timeDate = `${dayName}, ${date} ${month} ${year}`;
    if(document.getElementById('time-display')) document.getElementById('time-display').textContent = timeHMS;
    if(document.getElementById('date-display')) document.getElementById('date-display').textContent = timeDate;
}

function sortRooms() {
    // Define sort priority for room names
    const sortPriority = {
        'GARUDA VIP': 1,
        'GARUDA 2': 2,
        'GARUDA 3 DEWASA': 3,
        'GARUDA 3 ANAK': 4,
        'RAJAWALI': 5,
        'CAMAR ( ISOLASI )': 6,
        'KASUARI 2': 7,
        'KASUARI 3': 8,
        'RUANG BAYI SAKIT': 9,
        'RUANG BAYI SEHAT': 10,
        'HCU': 11,
        'ICU': 12,
    };
    
    // Sort rooms by priority
    roomsData.sort((a, b) => {
        const priorityA = sortPriority[a.name] ?? 999;
        const priorityB = sortPriority[b.name] ?? 999;
        return priorityA - priorityB;
    });
    
    // Reset index to 0 after sorting
    currentRoomIndex = 0;
}

function displayRoom(index) {
    if (roomsData.length === 0) return;
    
    // Safety check: if index is out of bounds, reset to 0
    if (index >= roomsData.length) {
        currentRoomIndex = 0;
        index = 0;
    }
    
    const room = roomsData[index];
    const occupiedBeds = room.totalBeds - room.availableBeds;
    
    // Update header
    document.getElementById('detail-room-name').textContent = room.name;
    document.getElementById('detail-room-info').textContent = room.class;
    document.getElementById('detail-stats').innerHTML = `<span class="stat-total"><span class="stat-value">${room.totalBeds}</span> Tempat</span> | <span class="stat-available"><span class="stat-value">${room.availableBeds}</span> Tersedia</span> | <span class="stat-occupied"><span class="stat-value">${occupiedBeds}</span> Terisi</span>`;
    
    // Build bed details
    let contentHTML = '';
    room.classes.forEach(cls => {
        let bedsHTML = '';
        cls.beds.forEach((bed, idx) => {
            const isAvailable = cls.available[idx] === 1;
            const bedStatus = isAvailable ? 'Kosong' : 'Terisi';
            bedsHTML += `<div class="bed-item ${isAvailable ? 'available' : 'occupied'}" title="${bed} - ${bedStatus}">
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
    
    // Update active room in list
    document.querySelectorAll('.room-item').forEach((el, idx) => {
        el.classList.toggle('active', idx === index);
    });
}

function populateRoomsList() {
    const container = document.getElementById('rooms-container');
    let html = '';
    
    roomsData.forEach((room, idx) => {
        const occupiedBeds = room.totalBeds - room.availableBeds;
        const isActive = idx === currentRoomIndex ? 'active' : '';
        html += `<div class="room-item ${isActive}">
                    <div class="room-name">${room.name}</div>
                    <p class="room-class">${room.class}</p>
                    <div class="room-stats">
                        <div><span class="stat-label stat-total">Total:</span> <span class="stat-value stat-total">${room.totalBeds}</span></div>
                        <div><span class="stat-label stat-available">Tersedia:</span> <span class="stat-value stat-available">${room.availableBeds}</span></div>
                        <div><span class="stat-label stat-occupied">Terisi:</span> <span class="stat-value stat-occupied">${occupiedBeds}</span></div>
                    </div>
                </div>`;
    });
    
    container.innerHTML = html;
    
    // Add click listeners
    document.querySelectorAll('.room-item').forEach((el, idx) => {
        el.addEventListener('click', () => {
            clearInterval(rotationInterval);
            currentRoomIndex = idx;
            displayRoom(currentRoomIndex);
            // Check if refresh is needed (time-based consistency)
            checkAndRefreshData();
            rotationInterval = setInterval(rotateRooms, ROTATION_INTERVAL_MS);
        });
    });
}

function checkAndRefreshData() {
    const now = Date.now();
    // If 18 seconds have passed since last refresh, schedule a new refresh
    if (now - lastRefreshTime >= REFRESH_INTERVAL_MS) {
        lastRefreshTime = now;
        // Delay refresh by 2 seconds to avoid visual glitch
        setTimeout(refreshRoomsData, REFRESH_DELAY_MS);
    }
}

function rotateRooms() {
    displayRoom(currentRoomIndex);
    currentRoomIndex = (currentRoomIndex + 1) % roomsData.length;
    
    // Check if refresh is needed based on time elapsed (not rotation count)
    checkAndRefreshData();
}

function refreshRoomsData() {
    // Update refresh time
    lastRefreshTime = Date.now();
    
    // Save current room details before refresh
    const currentRoom = roomsData[currentRoomIndex];
    const currentRoomName = currentRoom ? currentRoom.name : null;
    
    const apiUrl = '<?= base_url('antrian/get_rooms_data_ajax') ?>';
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(result => {
            if (result.status && result.data && result.data.length > 0) {
                roomsData = result.data;
                sortRooms();  // Sort rooms after receiving data
                
                // Try to find the same room by name to maintain position
                if (currentRoomName) {
                    const newIndex = roomsData.findIndex(r => r.name === currentRoomName);
                    if (newIndex !== -1) {
                        currentRoomIndex = newIndex;
                        console.log('📍 Room position saved: ' + currentRoomName);
                    } else {
                        // Room not found, reset to 0
                        currentRoomIndex = 0;
                        console.log('⚠️ Current room not found, reset to room 0');
                    }
                } else {
                    currentRoomIndex = 0;
                }
                
                // Update room list without changing display
                populateRoomsList();
                console.log('✅ Room data refreshed:', roomsData.length, 'rooms');
            }
        })
        .catch(error => {
            console.error('❌ Error fetching room data:', error);
        });
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Display initialized, roomsData:', roomsData);
    console.log('⏱️ Rotation: every ' + (ROTATION_INTERVAL_MS / 1000) + 's | Refresh: every ' + (REFRESH_INTERVAL_MS / 1000) + 's (with ' + (REFRESH_DELAY_MS / 1000) + 's delay)');
    
    updateTime();
    setInterval(updateTime, 1000);
    
    sortRooms();  // Sort rooms on initial load
    populateRoomsList();
    
    if (roomsData.length > 0) {
        lastRefreshTime = Date.now();  // Initialize refresh timer
        rotateRooms();
        rotationInterval = setInterval(rotateRooms, ROTATION_INTERVAL_MS);
        console.log('✅ Auto-rotation started - every ' + (ROTATION_INTERVAL_MS / 1000) + ' seconds');
    } else {
        console.warn('⚠️ No rooms data available');
    }

    // Auto-reload full page every 10 minutes to ensure the display stays fresh
    const AUTO_RELOAD_MS = 10 * 60 * 1000; // 10 minutes
    setInterval(() => {
        console.log('🔁 Auto-reloading page to refresh full display');
        window.location.reload();
    }, AUTO_RELOAD_MS);

    // Fullscreen helper: best-effort automatic request, fallback to user button
    function isFullscreen() {
        return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
    }

    function requestFullscreen() {
        const el = document.documentElement;
        const request = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen;
        if (!request) return Promise.reject(new Error('Fullscreen API not supported'));
        return request.call(el);
    }

    function createFullscreenButton() {
        let btn = document.getElementById('enter-fullscreen-btn');
        if (btn) return btn;
        btn = document.createElement('button');
        btn.id = 'enter-fullscreen-btn';
        btn.textContent = 'Enter Fullscreen';
        btn.className = 'hide';
        btn.addEventListener('click', () => {
            requestFullscreen().then(() => {
                btn.classList.add('hide');
            }).catch(() => {
                // ignore
            });
        });
        document.body.appendChild(btn);
        return btn;
    }

    function tryAutoFullscreen() {
        // attempt twice: immediate and after a short delay
        requestFullscreen().catch(() => {
            // show button if blocked
            const btn = createFullscreenButton();
            btn.classList.remove('hide');
        });
    }

    // Try automatic fullscreen on load (may be blocked by browser). If blocked, show button.
    setTimeout(() => {
        tryAutoFullscreen();
    }, 800);

    // Also try when user interacts (click/tap) to satisfy gesture requirement
    function userGestureHandler() {
        if (!isFullscreen()) {
            requestFullscreen().then(() => {
                const btn = document.getElementById('enter-fullscreen-btn');
                if (btn) btn.classList.add('hide');
            }).catch(() => {
                const btn = createFullscreenButton();
                btn.classList.remove('hide');
            });
        }
        // remove the one-time listener
        window.removeEventListener('click', userGestureHandler);
        window.removeEventListener('touchstart', userGestureHandler);
    }

    window.addEventListener('click', userGestureHandler, { once: true });
    window.addEventListener('touchstart', userGestureHandler, { once: true });

    // Hide button when fullscreen state changes
    document.addEventListener('fullscreenchange', () => {
        const btn = document.getElementById('enter-fullscreen-btn');
        if (btn) btn.classList.toggle('hide', !!isFullscreen());
    });
});
</script>
</body>
</html>