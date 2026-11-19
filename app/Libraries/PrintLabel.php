<?php
namespace App\Libraries;

class PrintLabel
{
    private $isNetwork = false;
    private $ip;
    private $port;
    private $printerName;

    public function __construct($config = [])
    {
        if (!empty($config['ip'])) {
            $this->isNetwork = true;
            $this->ip = $config['ip'];
            $this->port = $config['port'] ?? 9100;
        } else {
            $this->printerName = $config['printer'] ?? '\\\\localhost\\LabelObat';
        }
    }

    public function obat($data)
    {
        // Template TSPL
        $tspl  = "SIZE 40 mm,55 mm\r\n";
        $tspl .= "GAP 2 mm,0 mm\r\n";
        $tspl .= "CLS\r\n";
        $tspl .= "TEXT 20,20,\"3\",0,1,1,\"INSTALASI FARMASI\"\r\n";
        $tspl .= "TEXT 20,45,\"3\",0,1,1,\"RSKB HASTA HUSADA\"\r\n";
        $tspl .= "TEXT 20,70,\"3\",0,1,1,\"JL BROMO 98 KEPANJEN\"\r\n";
        $tspl .= "LINE 10,100,380,100,2\r\n";

        $tspl .= "TEXT 20,120,\"3\",0,1,1,\"NO RM : {$data['no_rm']}\"\r\n";
        $tspl .= "TEXT 20,145,\"3\",0,1,1,\"TGL LAHIR: {$data['tgl_lahir']}\"\r\n";
        $tspl .= "TEXT 20,175,\"3\",0,1,2,\"{$data['nama']}\"\r\n";   // agak besar, tinggi 2x
        $tspl .= "LINE 10,210,380,210,2\r\n";

        $tspl .= "TEXT 20,230,\"3\",0,1,1,\"TGL RESEP: {$data['tgl_resep']}\"\r\n";
        $tspl .= "TEXT 20,255,\"3\",0,1,1,\"POLI: {$data['poli']}\"\r\n";
        $tspl .= "TEXT 20,280,\"3\",0,1,2,\"{$data['obat']}\"\r\n";   // obat agak besar
        $tspl .= "TEXT 20,310,\"3\",0,1,1,\"JUMLAH: {$data['jumlah']}\"\r\n";
        $tspl .= "TEXT 20,335,\"3\",0,1,1,\"{$data['aturan1']}\"\r\n";
        $tspl .= "TEXT 20,360,\"3\",0,1,1,\"{$data['aturan2']}\"\r\n";

        $tspl .= "BOX 10,390,380,440,2\r\n";
        $tspl .= "TEXT 20,395,\"3\",0,1,1,\"OBAT INI TIDAK BOLEH\"\r\n";
        $tspl .= "TEXT 20,420,\"3\",0,1,1,\"DIBERIKAN TANPA RESEP\"\r\n";

        $tspl .= "PRINT 1\r\n";

        if ($this->isNetwork) {
            $fp = @fsockopen($this->ip, $this->port, $errno, $errstr, 10);
            if (!$fp) {
                return "Koneksi gagal: $errstr ($errno)";
            }
            fwrite($fp, $tspl);
            fclose($fp);
            return "Printed via network";
        } else {
            $fp = @fopen($this->printerName, "w");
            if (!$fp) {
                return "Tidak bisa buka printer: {$this->printerName}";
            }
            fwrite($fp, $tspl);
            fclose($fp);
            return "Printed via local printer";
        }
    }
}
