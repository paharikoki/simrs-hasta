import { io } from "socket.io-client";
import { printAntrean, listUSBPrinters } from "../services/printerUsbService.js";
import { DEVICE_ID, SOCKET_URL } from "../config/index.js";

export default function initSocket() {
    const socket = io(SOCKET_URL, {
        transports: ["websocket", "polling"],
        reconnection: true
    });
    console.log("Connecting to socket server:", SOCKET_URL);


    socket.on("connect", () => {
        console.log("Connected to server with id:", socket.id);
    }).on("connect_error", (error) => {
        console.error("Connection error:", error);
    }).on("connect_failed", (error) => {
        console.error("Connection failed:", error);
    });

    socket.on("disconnect", () => {
        console.log("Disconnected from server");
    });

    socket.on("trigger", async (data) => {
        console.log("Trigger:", data);
        if(data.action == "deviceId") {
            let dataPush = {
                queueId: data.queueId,
                deviceId: DEVICE_ID
            };
            socket.emit("deviceId", dataPush);
        } else if(data.action == "print") {
            if(data.deviceId == DEVICE_ID) {
                let dataPush = {
                    deviceId: data.deviceId,
                    printer: data.printer,
                    data: data.data
                };
                socket.emit("print", dataPush);
            }
        } else if(data.action == "listprinter") {
            if(data.deviceId == DEVICE_ID) {
                try {
                    // Request USB permission first
                    if (navigator.usb) {
                        await navigator.usb.requestDevice({
                            filters: [] // Empty array to show all devices
                        }).then(async () => {
                            const printers = await listUSBPrinters();
                            let dataPush = {
                                deviceId: data.deviceId,
                                printers: printers,
                                action: data.action
                            };
                            socket.emit("getData", dataPush);
                        });
                    } else {
                        throw new Error("WebUSB not supported in this browser");
                    }
                } catch (err) {
                    console.error("Error listUSBPrinters:", err);
                    socket.emit("error", {
                        action: "listprinter",
                        error: err.message,
                        deviceId: data.deviceId
                    });
                }
            }
        }
    });

    // Event request print
    socket.on("updateAntreanChannel", async (data) => {
        console.log("Print data:", data);
        try {
            // Check USB permission before printing
            if (navigator.usb) {
                await navigator.usb.requestDevice({
                    filters: [] // Empty array to show all devices
                });
            }
            await printAntrean(data.data);

            let dataPush = {
                success: true,
                id: data.data.id,
                antrean: data.data.antrean,
                poli: data.data.poli,
                channel: data.data.channel,
                estimasi: data.data.estimasi
            };
            socket.emit("printantrean", dataPush);
            console.log("Print success");
        } catch (err) {
            let dataPush = {
                success: false,
                idreg: data.data.idreg,
                error: err.message
            };
            socket.emit("printantrean", dataPush);
            console.error("Print failed:", err.message);
        }
    });
}
