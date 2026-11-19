<?php

namespace App\Libraries;

use Config\Services;

class Lsocket
{
    protected $url, $js, $token;
    public function __construct()
    {
        // $this->url = 'https://192.168.20.10';
        $this->url = rtrim((string) (env('SOCKET_SERVER_URL') ?: 'http://localhost:3012'), '/');
        $this->js = '<script src="' . JS_URL . 'socket.io.min.js"></script>';
        // $this->js = '<script src="https://cdn.socket.io/4.8.1/socket.io.min.js"></script>';
        $this->token = (string) (env('SOCKET_AUTH_TOKEN') ?: 'VmYA4mMum4yaU6lTnWPASZudNV6xcpfQ');
    }

    public function sendSocket(array $data, string $function)
    {
        $socketUrl = $this->url;
        try {
            $client = Services::curlrequest();

            $response = $client->post($socketUrl . '/' . $function, [
                'headers' => [
                    'Content-Type'  => 'application/json',
                    'x-auth-token'  => $this->token,
                ],
                'json' => $data, // otomatis json_encode
                'timeout' => 5,
                'verify'  => false,

            ]);

            return $response->getBody();
        } catch (\Throwable $e) {
            return json_encode([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function js_fingerprint(): string
    {
        return '<script>
        window.apmFingerprint = {
            baseUrl: "http://127.0.0.1:5000",
            async callLocal(path) {
                const response = await fetch(this.baseUrl + path, {method: "GET", cache: "no-store"});
                if (!response.ok) throw new Error("AutoBiometrik merespons HTTP " + response.status);
                return true;
            },
            startFingerprint(noKartu) {
                return this.callLocal("/run_finger_exe?no_peserta=" + encodeURIComponent(noKartu));
            },
            stopFingerprint() {
                return this.callLocal("/stop_finger_exe");
            },
            startFace(noKartu) {
                return this.callLocal("/run_exe?no_peserta=" + encodeURIComponent(noKartu));
            },
            stopFace() {
                return this.callLocal("/stop_exe");
            },
            start(noKartu) {
                return this.startFingerprint(noKartu);
            },
            stop() {
                return this.stopFingerprint();
            },
            waitForValidation(statusUrl, kodeBooking, onStatus, timeoutMs = 60000, intervalMs = 10000, biometricLabel = "fingerprint") {
                return this.pollValidation(statusUrl, {kodebooking: kodeBooking}, onStatus, timeoutMs, intervalMs, biometricLabel);
            },
            waitForCardValidation(statusUrl, noKartu, onStatus, timeoutMs = 60000, intervalMs = 10000, biometricLabel = "fingerprint") {
                return this.pollValidation(statusUrl, {noKartu: noKartu}, onStatus, timeoutMs, intervalMs, biometricLabel);
            },
            async pollValidation(statusUrl, parameters, onStatus, timeoutMs, intervalMs, biometricLabel) {
                const deadline = Date.now() + timeoutMs;
                while (Date.now() < deadline) {
                    const response = await fetch(statusUrl, {
                        method: "POST",
                        headers: {"Content-Type":"application/x-www-form-urlencoded", "X-Requested-With":"XMLHttpRequest"},
                        body: new URLSearchParams(parameters),
                        cache: "no-store"
                    });
                    const result = await response.json();
                    if (!response.ok || result.success !== true) throw new Error(result.error || "Status fingerprint gagal diperiksa");
                    if (typeof onStatus === "function") onStatus(result.status || "Menunggu fingerprint pasien...");
                    if (result.valid === true) return result;
                    await new Promise(resolve => setTimeout(resolve, Math.min(intervalMs, Math.max(0, deadline - Date.now()))));
                }
                const totalSeconds = Math.max(1, Math.round(timeoutMs / 1000));
                const duration = totalSeconds >= 60 && totalSeconds % 60 === 0
                    ? (totalSeconds / 60) + " menit"
                    : totalSeconds + " detik";
                throw new Error("Validasi " + biometricLabel + " belum terdeteksi dalam " + duration);
            }
        };
        </script>';
    }

    public function js_wait_fingerprint(): string
    {
        return '<script>
        window.waitFingerprintSocket = function(noKartu, timeoutMs = 60000) {
            return new Promise((resolve, reject) => {
                let timer;
                const handler = (data) => {
                    if (data && (data.noKartu === noKartu || !data.noKartu)) {
                        clearTimeout(timer);
                        if (typeof socket !== "undefined") socket.off("fingerprintResult", handler);
                        if (data.result && data.result.success) {
                            resolve(data.result);
                        } else {
                            reject(new Error(data.result?.message || "Gagal membaca sidik jari dari sensor USB."));
                        }
                    }
                };

                if (typeof socket !== "undefined") {
                    socket.on("fingerprintResult", handler);
                } else {
                    reject(new Error("Koneksi Socket.io belum terhubung."));
                    return;
                }

                timer = setTimeout(() => {
                    if (typeof socket !== "undefined") socket.off("fingerprintResult", handler);
                    const totalSeconds = Math.max(1, Math.round(timeoutMs / 1000));
                    const duration = totalSeconds >= 60 && totalSeconds % 60 === 0
                        ? (totalSeconds / 60) + " menit"
                        : totalSeconds + " detik";
                    reject(new Error("Waktu pemindaian sidik jari habis (" + duration + "). Pastikan sidik jari sudah ditempelkan pada sensor."));
                }, timeoutMs);
            });
        };
        </script>';
    }

    public function requestFingerprintSocket(string $noKartu, string $deviceId = '')
    {
        try {
            $data = [
                'action'   => 'fingerprint',
                'noKartu'  => $noKartu,
                'deviceId' => $deviceId,
                'queueId'  => uniqid('finger_', true),
                'datetime' => date('Y-m-d H:i:s')
            ];
            $send = $this->sendSocket($data, 'fingerprint');
            $result = json_decode((string) $send, true);
            if (isset($result['status']) && $result['status'] == false) {
                throw new \Exception($result['message'] ?? 'Perintah fingerprint gagal dikirim ke socket');
            }
            return [
                'status' => true,
                'message' => 'Permintaan fingerprint berhasil dikirim ke perangkat',
                'data' => $result
            ];
        } catch (\Throwable $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function notification($kode = null, $modul = 'farmasi', $to = '', $type = 'info')
    {
        try {
            $data = [
                'queue_id'  => uniqid('notif_', true),
                'modul'     => $modul,
                'to'        => $to,
                'type'      => $type,
                'kode'      => $kode,
                'datetime'  => date('Y-m-d H:i:s')
            ];
            $send = $this->sendSocket($data, 'notification');
            $result = json_decode($send, true);
            if (isset($result['status']) && $result['status'] == false) {
                throw new \Exception($result['message'] ?? 'Notifikasi gagal dikirim');
            }
            return [
                'status' => true,
                'message' => 'Notifikasi berhasil dikirim'
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function js_connection()
    {
        $output = $this->js . '
            <script>
            const socket = io("' . $this->url . '", {
                transports: ["websocket", "polling"] // aman untuk fallback
            });
            socket.on("connect", () => {
                console.log("Connected: ", socket.id);
            });
            socket.on("disconnect", () => {
                console.log("Disconnected: ",);
            });
            socket.on("connect_error", (err) => {
                console.error("Socket connect error: ", err);
            });
            </script>';
        return $output;
    }

    public function js_waiting_socket()
    {
        $output = $this->js_connection() . '
            <script>
            function waitSocketEvent(eventName, queueId = null, deviceId = null, timeout = 10000) {
                return new Promise((resolve, reject) => {
                    let timer;
                    const handler = (data) => {
                        if (queueId != null && data.queueId != queueId) return;
                        if (deviceId != null && data.deviceId != deviceId) return;
                        clearTimeout(timer);
                        socket.off(eventName, handler); // penting! hapus listener
                        resolve(data);
                    };
                    socket.on(eventName, handler);
                    timer = setTimeout(() => {
                        socket.off(eventName, handler); // hapus listener kalau timeout
                        reject(new Error("SOCKET_TIMEOUT"));
                    }, timeout);
                });
            }
            </script>';
        return $output;
    }

    public function js_notif($modul = 'farmasi', $pendingUrl = null, $storageKey = null, $interval = 60000, $voicePrefix = null)
    {
        if ($pendingUrl === null && $modul === 'farmasi') {
            $pendingUrl = base_url('farmasilogistik/list_resep_khash_pending');
        }
        $storageKey = $storageKey ?: 'pendingNotif_' . $modul;
        $voicePrefix = $voicePrefix ?: ($modul === 'farmasi' ? 'resep' : 'permintaan');
        $modulJson = json_encode($modul);
        $pendingUrlJson = json_encode($pendingUrl);
        $storageKeyJson = json_encode($storageKey);
        $voicePrefixJson = json_encode($voicePrefix);
        $interval = (int) $interval;

        $output = $this->js_connection() . '
            <script>
            (() => {
            const notifModul = ' . $modulJson . ';
            const audioNotif = new Audio("' . base_url('assets/audio/notif.mp3') . '");
            const notifBellUrl = "' . base_url('assets/audio/notif.mp3') . '";
            const notifVoiceBaseUrl = "' . base_url('assets/audio/antrian') . '/";
            const notifPendingUrl = ' . $pendingUrlJson . ';
            const pendingNotifKey = ' . $storageKeyJson . ';
            const notifVoicePrefix = ' . $voicePrefixJson . ';
            const notifInterval = ' . $interval . ';
            const notifAudioOverlap = 180;
            let notifTimer = null;
            let notifRequest = null;
            let notifAudioAllowed = false;
            let notifAudioBlocked = false;
            let notifAudioQueue = Promise.resolve();

            function getPendingNotif() {
                try {
                    return JSON.parse(localStorage.getItem(pendingNotifKey) || "[]");
                } catch (err) {
                    return [];
                }
            }

            function savePendingNotif(kode) {
                const items = getPendingNotif();
                if (!items.includes(kode)) {
                    items.push(kode);
                    localStorage.setItem(pendingNotifKey, JSON.stringify(items));
                }
            }

            function savePendingNotifList(kodes) {
                localStorage.setItem(pendingNotifKey, JSON.stringify(kodes));
            }

            function playNotif() {
                audioNotif.currentTime = 0;
                audioNotif.play().catch(err => {
                    notifAudioAllowed = false;
                    notifAudioBlocked = true;
                    if (err.name !== "NotAllowedError") {
                        console.warn("Audio tidak bisa diputar: ", err);
                    }
                });
            }

            function pecahAngkaNotif(n) {
                const list = [];
                n = parseInt(n || 0, 10);

                if (n <= 0) {
                    return list;
                }
                if (n < 10) {
                    list.push(n + ".mp3");
                    return list;
                }
                if (n === 10) {
                    list.push("sepuluh.mp3");
                    return list;
                }
                if (n === 11) {
                    list.push("sebelas.mp3");
                    return list;
                }
                if (n < 20) {
                    list.push((n - 10) + ".mp3");
                    list.push("belas.mp3");
                    return list;
                }
                if (n < 100) {
                    let puluh = Math.floor(n / 10);
                    let satuan = n % 10;
                    list.push(puluh + ".mp3");
                    list.push("puluh.mp3");
                    if (satuan > 0) list.push(satuan + ".mp3");
                    return list;
                }
                if (n === 100) {
                    list.push("seratus.mp3");
                    return list;
                }
                if (n < 200) {
                    list.push("seratus.mp3");
                    return list.concat(pecahAngkaNotif(n - 100));
                }
                if (n < 1000) {
                    let ratus = Math.floor(n / 100);
                    let sisa = n % 100;
                    list.push(ratus + ".mp3");
                    list.push("ratus.mp3");
                    return list.concat(pecahAngkaNotif(sisa));
                }

                n.toString().split("").forEach(angka => {
                    if (angka !== "0") list.push(angka + ".mp3");
                });
                return list;
            }

            function playAudioUrl(url) {
                return new Promise(resolve => {
                    const audio = new Audio(url);
                    let resolved = false;
                    const done = () => {
                        if (resolved) return;
                        resolved = true;
                        resolve();
                    };
                    audio.onloadedmetadata = () => {
                        const duration = (audio.duration || 0) * 1000;
                        if (duration > notifAudioOverlap) {
                            setTimeout(done, duration - notifAudioOverlap);
                        }
                    };
                    audio.onended = done;
                    audio.onerror = done;
                    audio.play().catch(err => {
                        notifAudioAllowed = false;
                        notifAudioBlocked = true;
                        if (err.name !== "NotAllowedError") {
                            console.warn("Audio notif tidak bisa diputar: ", err);
                        }
                        done();
                    });
                });
            }

            function playNotifAudioList(files) {
                notifAudioQueue = notifAudioQueue.then(() => {
                    return files.reduce((promise, file) => {
                        return promise.then(() => playAudioUrl(file));
                    }, Promise.resolve());
                });
                return notifAudioQueue;
            }

            function playNotifSummary(summary) {
                const rajal = parseInt((summary && summary.rajal) || 0, 10);
                const ranap = parseInt((summary && summary.ranap) || 0, 10);
                const files = [notifBellUrl];

                if (rajal > 0) {
                    pecahAngkaNotif(rajal).forEach(file => files.push(notifVoiceBaseUrl + file));
                    files.push(notifVoiceBaseUrl + notifVoicePrefix + "-rajal.mp3");
                }
                if (rajal > 0 && ranap > 0) {
                    files.push(notifVoiceBaseUrl + "dan.mp3");
                }
                if (ranap > 0) {
                    pecahAngkaNotif(ranap).forEach(file => files.push(notifVoiceBaseUrl + file));
                    files.push(notifVoiceBaseUrl + notifVoicePrefix + "-ranap.mp3");
                }
                if (rajal > 0 || ranap > 0) {
                    files.push(notifVoiceBaseUrl + "belum-dilayani.mp3");
                    playNotifAudioList(files);
                    return;
                }

                playNotif();
            }

            function unlockNotifAudio() {
                audioNotif.muted = true;
                audioNotif.play()
                    .then(() => {
                        audioNotif.pause();
                        audioNotif.currentTime = 0;
                        audioNotif.muted = false;
                        notifAudioAllowed = true;

                        if (notifAudioBlocked && getPendingNotif().length > 0) {
                            notifAudioBlocked = false;
                            playNotif();
                        }
                    })
                    .catch(() => {
                        audioNotif.muted = false;
                    });
            }

            ["click", "keydown", "touchstart"].forEach(eventName => {
                document.addEventListener(eventName, unlockNotifAudio, { once: true, passive: true });
            });

            function refreshNotifTable() {
                if (!$.fn.DataTable) return;

                $("table").each(function() {
                    if ($.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable().draw(false);
                    }
                });
            }

            function pollPendingNotif(forceSound = false) {
                if (!notifPendingUrl) return Promise.resolve();
                if (notifRequest) return notifRequest;

                notifRequest = fetch(notifPendingUrl, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(response => response.json())
                .then(result => {
                    const pending = result.data || [];
                    const summary = result.summary || null;
                    savePendingNotifList(pending);

                    if (pending.length > 0 || (forceSound && getPendingNotif().length > 0)) {
                        playNotifSummary(summary);
                        refreshNotifTable();
                    }
                })
                .catch(err => {
                    console.warn("Gagal mengambil daftar pending notif " + notifModul + ": ", err);
                    if (getPendingNotif().length > 0) {
                        playNotif();
                    }
                })
                .finally(() => {
                    notifRequest = null;
                });

                return notifRequest;
            }

            function startNotif(kode) {
                if (!kode) {
                    pollPendingNotif(true);
                    return;
                }

                savePendingNotif(kode);
                playNotif();
            }

            function startPendingPolling() {
                if (!notifPendingUrl) return;

                pollPendingNotif();

                if (notifTimer) return;

                notifTimer = setInterval(() => {
                    pollPendingNotif();
                }, notifInterval);
            }

            startPendingPolling();

            socket.on("notification", (data) => {
                console.log("Data received from server: ", data);
                if(data.modul == notifModul) {
                    const kode = data.kode || "";
                    startNotif(kode);
                    refreshNotifTable();
                }
            });
            })();
            </script>';
        return $output;
    }
}
