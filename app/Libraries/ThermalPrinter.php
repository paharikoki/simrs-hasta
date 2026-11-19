<?php

namespace App\Libraries;

use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class ThermalPrinter
{
    private $printer;

    public function __construct()
    {
        try {
            // 🔹 Jika pakai printer USB di Windows (nama share printer)
            $connector = new WindowsPrintConnector("Antrean");

            // 🔹 Jika pakai Network printer
            // $connector = new NetworkPrintConnector("192.168.0.100", 9100);

            // 🔹 Jika pakai Linux (USB)
            // $connector = new FilePrintConnector("/dev/usb/lp0");

            $this->printer = new Printer($connector);
        } catch (\Exception $e) {
            log_message('error', "Tidak bisa konek ke printer: " . $e->getMessage());
        }
    }

    public function printAntrian($id, $antrean, $poli, $channel, $estimasi)
    {
        if (!$this->printer) {
            return false;
        }

        $this->printer->setJustification(Printer::JUSTIFY_CENTER);
        $this->printer->setTextSize(2, 2);
        $this->printer->text("RS KHUSUS BEDAH\n");
        $this->printer->text("HASTA HUSADA\n");
        $this->printer->setTextSize(1, 1);
        $this->printer->feed();

        $this->printer->setEmphasis(true);
        $this->printer->text($channel . "\n");
        if($poli != '') {
            $this->printer->text($poli . "\n");
        }
        $this->printer->setEmphasis(false);
        $this->printer->feed();

        $this->printer->setTextSize(4, 4);
        $this->printer->text($antrean . "\n");
        $this->printer->setTextSize(1, 1);
        $this->printer->feed();

        $tanggal = dateformatindo(date('Y-m-d H:i:s'));
        $this->printer->text($tanggal . "\n");
        $this->printer->feed();

        if(!empty($estimasi)) {
            $this->printer->setEmphasis(true);
            $this->printer->text("Estimasi Waktu Pelayanan\n");
            $this->printer->setEmphasis(false);
            if($id == 1) {
                $this->printer->text("Pelayaan Dokter : " . $estimasi['estmulai'] . " - " . $estimasi['estselesai'] . "\n");
                $this->printer->text("Pelayaan Farmasi / Lab / Radiologi : " . date('H:i', strtotime($estimasi['estselesai'] . ' +5 minutes')) . " - " . date('H:i', strtotime($estimasi['estselesai'] . ' +15 minutes')) . "\n");
            } elseif($id == 2) {
                $this->printer->text("Pelayaan Penunjang : " . $estimasi['estmulai'] . " - " . $estimasi['estselesai'] . "\n");
            }
            $this->printer->feed();
        }

        $this->printer->text("Harap menunggu nomor dipanggil\n");
        $this->printer->text("di layar antrian.\n");
        $this->printer->feed(2);

        $this->printer->cut();
        $this->printer->close();
        return true;
    }
}
