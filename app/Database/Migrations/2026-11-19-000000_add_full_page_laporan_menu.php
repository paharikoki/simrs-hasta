<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFullPageLaporanMenu extends Migration
{
    public function up()
    {
        $this->db->query("
            INSERT INTO menu (MENUID, NAME, PARENTID, LINKPAGE, SEQ, STATUSID, ISMAINMENU, ICON, TARGET, LINEAGE) VALUES
            (746, 'Laporan Harian Rawat Jalan (Full Page)', 745, 'pembayaran/laporan_harian_rajal_full', 10, 1, 1, 'fa-file-alt', '_self', '.745.'),
            (747, 'Laporan Harian Rawat Inap (Full Page)', 745, 'pembayaran/laporan_harian_ranap_full', 20, 1, 1, 'fa-file-alt', '_self', '.745.'),
            (748, 'Laporan Harian per Petugas Rawat Jalan (Full Page)', 745, 'pembayaran/laporan_harian_perpetugas_rajal_full', 30, 1, 1, 'fa-user', '_self', '.745.'),
            (749, 'Laporan Harian per Petugas Rawat Inap (Full Page)', 745, 'pembayaran/laporan_harian_perpetugas_ranap_full', 40, 1, 1, 'fa-user', '_self', '.745.');
        ");

        // Grant access to super admin level (levelid = 1)
        foreach ([746, 747, 748, 749] as $menuid) {
            $this->db->table('level_x_menu')->insert([
                'LEVELID' => 1,
                'MENUID' => $menuid,
                'TYPEID' => 1,
            ]);
        }
    }

    public function down()
    {
        foreach ([746, 747, 748, 749] as $menuid) {
            $this->db->table('level_x_menu')->where('MENUID', $menuid)->delete();
            $this->db->table('menu')->where('MENUID', $menuid)->delete();
        }
    }
}
