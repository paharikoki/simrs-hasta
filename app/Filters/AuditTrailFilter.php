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
 * Dipasang di rute Rawatjalan, Rawatinap, Radiologi, dan Laboratorium
 * (lihat Filters.php), lalu filter ini sendiri yang menyaring: hanya method
 * yang match pola save_ / _save yang benar-benar di-log.
 */
class AuditTrailFilter implements FilterInterface
{
    /**
     * PPA dan Penunjang disimpan pada tabel fisik yang berbeda.
     */
    private array $moduleMap = [
        'Rawatjalan'   => 'audit_logs_ppa',
        'Rawatinap'    => 'audit_logs_ppa',
        'Radiologi'    => 'audit_logs_penunjang',
        'Laboratorium' => 'audit_logs_penunjang',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return $request;
        }

        $router = service('router');
        $controllerClass = $router->controllerName();
        $methodName = $router->methodName();
        $isSaveAction = strpos($methodName, 'save_') === 0 || substr($methodName, -5) === '_save';
        $isDeleteAction = preg_match('/(^|_)(del|delete|hapus|batal|cancel)(_|$)/i', $methodName) === 1;
        if (!$isSaveAction && !$isDeleteAction) {
            return $request;
        }

        $auditAction = null;
        if (preg_match('/(^|_)(batal|cancel)(_|$)/i', $methodName) === 1) {
            $auditAction = 'CANCEL';
        } elseif (preg_match('/(^|_)(del|delete|hapus)(_|$)/i', $methodName) === 1) {
            $auditAction = 'DELETE';
        }

        $controllerShort = is_string($controllerClass)
            ? substr(strrchr($controllerClass, '\\'), 1)
            : (string) $controllerClass;

        if (!isset($this->moduleMap[$controllerShort])) {
            return $request;
        }

        $post = $request->getPost();
        $session = session();
        $db = \Config\Database::connect();
        $db->query('SET @audit_enabled = 1, @audit_category = ?, @audit_action = ?, @audit_user_id = ?, @audit_controller = ?, @audit_method = ?, @audit_patient = ?, @audit_registration = ?, @audit_ip = ?, @audit_url = ?', [
            $this->moduleMap[$controllerShort] === 'audit_logs_ppa' ? 'PPA' : 'PENUNJANG',
            $auditAction,
            $session->get('idp'),
            $controllerShort,
            $methodName,
            $post['txtidxpasien'] ?? null,
            $post['txtidxdaftar'] ?? null,
            $request->getIPAddress(),
            (string) $request->getUri(),
        ]);

        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $db = \Config\Database::connect();
        $db->query('SET @audit_enabled = NULL, @audit_category = NULL, @audit_action = NULL, @audit_user_id = NULL, @audit_controller = NULL, @audit_method = NULL, @audit_patient = NULL, @audit_registration = NULL, @audit_ip = NULL, @audit_url = NULL');

        return $response;
    }
}
