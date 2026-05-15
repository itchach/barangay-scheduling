<?php
class AdminController extends Controller {

    public function users(): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/User.php';
        $users = (new User())->getAllWithStats();
        $this->view('admin.users', [
            'users' => $users,
            'flash_success' => $this->session->getFlash('success'),
            'flash_error'   => $this->session->getFlash('error'),
        ]);
    }

    public function updateUser(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/User.php';
        require_once APP_PATH . '/models/AuditLog.php';
        $uid  = (int)$id;
        $data = ['role' => $_POST['role'] ?? 'resident'];
        (new User())->update($uid, $data);
        (new AuditLog())->log($this->session->getUserId(), "Updated user ID: {$uid}");
        $this->json(['success' => true]);
    }

    public function deleteUser(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/User.php';
        require_once APP_PATH . '/models/AuditLog.php';
        $uid = (int)$id;
        if ($uid === $this->session->getUserId()) {
            $this->json(['success'=>false,'message'=>'Cannot delete yourself'], 400);
        }
        (new User())->delete($uid);
        (new AuditLog())->log($this->session->getUserId(), "Deleted user ID: {$uid}");
        $this->json(['success' => true]);
    }

    public function reports(): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Reservation.php';
        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/User.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $resModel = new Reservation();
        $this->view('admin.reports', [
            'counts'    => $resModel->getCountByStatus(),
            'monthly'   => $resModel->getMonthlyStats(),
            'popular'   => (new Facility())->getPopular(),
            'totalUsers'=> (new User())->count(),
            'logs'      => (new AuditLog())->getRecent(20),
        ]);
    }
}
