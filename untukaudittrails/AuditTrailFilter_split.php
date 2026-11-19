<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Versi terpisah: log PPA (Rawatjalan/Rawatinap) dan Penunjang
 * (Radiologi/Laboratorium) ditulis ke tabel FISIK berbeda.
 *
 * Cara kerja sama seperti AuditTrailFilter sebelumnya (nangkep semua
 * method save_* / *_save otomatis), bedanya cuma nentuin tabel tujuan
 * berdasarkan nama controller.
 */
class AuditTrailFilter implements FilterInterface
{
    /**
     * Peta controller -> tabel audit tujuan.
     * Tinggal tambah baris di sini kalau nanti ada controller/modul baru
     * yang perlu masuk kategori PPA atau Penunjang.
     */
    private array $moduleMap = [
        // === PPA ===
        'Rawatjalan'    => 'audit_logs_ppa',
        'Rawatinap'     => 'audit_logs_ppa',

        // === Penunjang ===
        'Radiologi'     => 'audit_logs_penunjang',
        'Laboratorium'  => 'audit_logs_penunjang',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return $response;
        }

        $router = service('router');
        $controllerClass = $router->controllerName();
        $methodName = $router->methodName();

        $controllerShort = is_string($controllerClass)
            ? substr(strrchr($controllerClass, '\\'), 1)
            : (string) $controllerClass;

        // Controller tidak terdaftar di peta -> bukan modul PPA/Penunjang, skip
        if (!isset($this->moduleMap[$controllerShort])) {
            return $response;
        }

        $isSaveAction = (strpos($methodName, 'save_') === 0) || (substr($methodName, -5) === '_save');
        if (!$isSaveAction) {
            return $response;
        }

        $targetTable = $this->moduleMap[$controllerShort];

        $session = session();
        $post = $request->getPost();
        unset($post['csrf_test_name'], $post['password'], $post['txtpassword']);

        $isUpdate = !empty($post['txtid']) || !empty($post['id']);

        $data = [
            'USER_ID'     => $session->get('idp'),
            'USERNAME'    => $session->get('username') ?? $session->get('nama') ?? null,
            'ACTION'      => $isUpdate ? 'UPDATE' : 'CREATE',
            'CONTROLLER'  => $controllerShort,
            'METHOD_NAME' => $methodName,
            'IDXPASIEN'   => $post['txtidxpasien'] ?? null,
            'IDXDAFTAR'   => $post['txtidxdaftar'] ?? null,
            'PAYLOAD'     => json_encode($post),
            'IP_ADDRESS'  => $request->getIPAddress(),
            'URL'         => (string) $request->getUri(),
            'CREATED_AT'  => date('Y-m-d H:i:s'),
        ];

        try {
            $db = \Config\Database::connect();
            $db->table($targetTable)->insert($data);
        } catch (\Throwable $e) {
            log_message('error', 'AuditTrailFilter gagal insert ke '.$targetTable.': ' . $e->getMessage());
        }

        return $response;
    }
}
