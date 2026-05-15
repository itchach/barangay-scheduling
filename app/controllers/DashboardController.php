<?php
class DashboardController extends Controller {

    public function index(): void {
        $this->requireAuth();

        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/Reservation.php';
        require_once APP_PATH . '/models/Notification.php';

        $facilityModel     = new Facility();
        $reservationModel  = new Reservation();
        $notificationModel = new Notification();

        $userId  = $this->session->getUserId();
        $role    = $this->session->get('role');

        $facilities = $facilityModel->findAll('facility_name');

        if (in_array($role, ['admin', 'staff'])) {
            $stats = [
                'counts'      => $reservationModel->getCountByStatus(),
                'pending'     => $reservationModel->getTodaysPending(),
                'monthly'     => $reservationModel->getMonthlyStats(),
                'popular'     => $facilityModel->getPopular(),
                'total_users' => (new \stdClass()),
            ];
            require_once APP_PATH . '/models/User.php';
            $stats['total_users'] = (new User())->count();
        } else {
            $stats = [
                'my_reservations' => $reservationModel->getByUser($userId),
                'upcoming'        => $reservationModel->getByUser($userId, 'approved'),
            ];
        }

        $unreadCount = $notificationModel->getUnreadCount($userId);

        $this->view('dashboard.index', [
            'facilities'  => $facilities,
            'stats'       => $stats,
            'role'        => $role,
            'unreadCount' => $unreadCount,
            'flash_success' => $this->session->getFlash('success'),
            'flash_error'   => $this->session->getFlash('error'),
        ]);
    }
}
