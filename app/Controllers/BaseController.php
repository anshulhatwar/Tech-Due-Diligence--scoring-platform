<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }
        /**
     * Save admin activity in audit logs.
     */
    protected function logAdminAction(
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null
    ): void {

        // Only Admin actions should be recorded.
        if (session()->get('role') !== 'Admin') {
            return;
        }

        $adminId = session()->get('user_id');

        if (!$adminId) {
            return;
        }

        try {

            $auditModel = new \App\Models\AdminAuditLogModel();

            $auditModel->insert([
                'admin_user_id' => $adminId,
                'action'         => $action,
                'entity_type'    => $entityType,
                'entity_id'      => $entityId,
                'description'    => $description,
                'ip_address'     => $this->request->getIPAddress(),
            ]);

        } catch (\Throwable $e) {

            log_message(
                'error',
                'Admin audit log failed: ' . $e->getMessage()
            );
        }
    }
}
