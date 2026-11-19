<?php

namespace App\Traits;

/**
 * MaintenanceTrait
 * 
 * Trait untuk mengaktifkan maintenance mode pada satu controller secara instan.
 * 
 * Contoh Penggunaan pada Controller:
 * -------------------------------------------------------------
 * namespace App\Controllers;
 * 
 * use App\Traits\MaintenanceTrait;
 * 
 * class Farmasilogistik extends SimrsController
 * {
 *     use MaintenanceTrait;
 * 
 *     // Aktifkan / nonaktifkan maintenance mode:
 *     protected bool $isMaintenance = true;
 * 
 *     // (Opsional) Kustomisasi pesan / estimasi:
 *     protected ?string $maintenanceModule = 'Farmasi & Logistik';
 *     protected ?string $maintenanceMessage = 'Sedang dilakukan sinkronisasi data transaksi farmasi.';
 *     protected ?string $maintenanceEstimatedTime = '15 - 30 Menit';
 *     ...
 * }
 * -------------------------------------------------------------
 */
trait MaintenanceTrait
{
    public function _remap($method, ...$params)
    {
        if (isset($this->isMaintenance) && $this->isMaintenance === true) {
            return view('maintenance_view', [
                'module'         => $this->maintenanceModule ?? null,
                'message'        => $this->maintenanceMessage ?? null,
                'estimated_time' => $this->maintenanceEstimatedTime ?? null,
                'start_time'     => $this->maintenanceStartTime ?? null,
                'layout'         => $this->maintenanceLayout ?? 'standalone',
            ]);
        }

        if (method_exists($this, $method)) {
            return $this->$method(...$params);
        }

        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
}
