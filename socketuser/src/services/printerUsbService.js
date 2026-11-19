import { Printer } from "@node-escpos/core";
import USBAdapter from "@node-escpos/usb-adapter";
import { formatDate } from "../utils/date.js";

/**
 * Ambil list printer USB ESC/POS
 * @returns {Array} Array device dengan info VID, PID, serialNumber
 */
export function listUSBPrinters() {
    const devices = USBAdapter.findPrinter();

    return devices.map((device) => ({
        vendorId: device.deviceDescriptor.idVendor.toString(16),
        productId: device.deviceDescriptor.idProduct.toString(16),
        serialNumber: device.serialNumber || null,
    }));
}

export async function printAntrean(data) {
    const devices = USBAdapter.findPrinter();
    if (!devices.length) {
        throw new Error("Tidak ada printer USB ESC/POS terdeteksi!");
    }

    const device = new USBAdapter();

    return new Promise((resolve, reject) => {
        device.open((err) => {
            if (err) {
                return reject(new Error("Gagal membuka printer: " + err.message));
            }

            try {
                // ✅ pastikan device sudah open
                const printer = new Printer(device, {
                    encoding: "GB18030", // default encoding yang support banyak printer
                });

                // Header RS
                printer.align("CT").size(2, 2).text("RS KHUSUS BEDAH\nHASTA HUSADA");
                printer.size(1, 1).feed();

                // Channel & Poli
                if (data.channel) printer.style("B").text(data.channel).style("NORMAL");
                if (data.poli) printer.text(data.poli);
                printer.feed();

                // Nomor antrean
                if (data.antrean) printer.size(4, 4).text(data.antrean).size(1, 1).feed();

                // Tanggal
                printer.text(formatDate(new Date())).feed();

                // Estimasi
                if (data.estimasi.estmulai) {
                    printer.style("B").text("Estimasi Waktu Pelayanan").style("NORMAL");
                    if (data.id == '1') {
                        printer.text(`Pelayanan Dokter : ${data.estimasi.estmulai} - ${data.estimasi.estselesai}`);
                        // Parse jam:menit (contoh "11:21")
                        const [h, m] = data.estimasi.estselesai.split(":").map(Number);
                        const selesai = new Date();
                        selesai.setHours(h, m, 0, 0);

                        // Tambah 5 & 15 menit
                        const start = new Date(selesai.getTime() + 5 * 60000);
                        const end = new Date(selesai.getTime() + 15 * 60000);
                        const formatTime = (d) =>
                            d.getHours().toString().padStart(2, "0") +
                            ":" +
                            d.getMinutes().toString().padStart(2, "0");
                        printer.text(
                            "Pelayanan Farmasi/Lab/Radiologi : " +
                            formatTime(start) +
                            " - " +
                            formatTime(end)
                        );
                    } else if (data.id == '2') {
                        printer.text(`Pelayanan Penunjang : ${data.estimasi.estmulai} - ${data.estimasi.estselesai}`);
                    }
                    printer.feed();
                }

                // Footer
                printer.text("Harap menunggu nomor dipanggil");
                printer.text("di layar antrian").feed(2);

                printer.cut().close();

                resolve("Print success");
            } catch (e) {
                reject(e);
            }
        });
    });
}
