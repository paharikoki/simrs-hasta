<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter ini otomatis mencatat audit trail untuk SEMUA method controller
 * yang polanya save_* atau *_save (sesuai konvensi penamaan di codebase ini),
 * tanpa perlu edit satu-satu tiap fungsi.
 *
 * Dipasang di rute rawatjalan/* dan rawatinap/* (lihat Filters.php),
 * lalu filter ini sendiri yang menyaring: hanya method yang match pola
 * save_ / _save yang benar-benar di-log.
 */
class AuditTrailFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Tidak perlu apa-apa di before(); kita log di after()
        // supaya kita tahu request benar-benar diproses (bukan 404/redirect gagal, dll)
        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Hanya proses request POST (form submit), abaikan GET (buka halaman biasa)
        if (strtoupper($request->getMethod()) !== 'POST') {
            return $response;
        }

        $router = service('router');
        $controllerClass = $router->controllerName(); // contoh: App\Controllers\Rawatjalan
        $methodName = $router->methodName();           // contoh: save_asmedis_rajal

        // Hanya log kalau nama method sesuai pola save_* atau *_save
        $isSaveAction = (strpos($methodName, 'save_') === 0) || (substr($methodName, -5) === '_save');

        if (!$isSaveAction) {
            return $response;
        }

        // Ambil nama controller sederhana, mis. "Rawatjalan"
        $controllerShort = is_string($controllerClass)
            ? substr(strrchr($controllerClass, '\\'), 1)
            : (string) $controllerClass;

        $session = session();

        // Ambil payload POST, buang field sensitif/tidak perlu (password, csrf, dsb)
        $post = $request->getPost();
        unset($post['csrf_test_name'], $post['password'], $post['txtpassword']);

        // Tentukan CREATE vs UPDATE: konvensi umum di form ini,
        // kalau ada txtid/ID yang tidak kosong berarti UPDATE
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

        // Insert langsung ke tabel, pakai query builder supaya tidak butuh Model tambahan
        try {
            $db = \Config\Database::connect();
            $db->table('audit_logs')->insert($data);
        } catch (\Throwable $e) {
            // Jangan sampai kegagalan logging bikin transaksi utama gagal.
            // Cukup catat ke error log server.
            log_message('error', 'AuditTrailFilter gagal insert: ' . $e->getMessage());
        }

        return $response;
    }
}
