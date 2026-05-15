<?php
class ReservationController extends Controller {

    public function list(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Reservation.php';
        $userId = $this->session->getUserId();
        $status = $_GET['status'] ?? '';
        $reservations = (new Reservation())->getByUser($userId, $status);
        $this->view('reservations.list', [
            'reservations' => $reservations,
            'status'       => $status,
            'flash_success' => $this->session->getFlash('success'),
            'flash_error'   => $this->session->getFlash('error'),
        ]);
    }

    public function createPage(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Facility.php';
        $facilities = (new Facility())->getAllAvailable();
        $facilityId = (int)($_GET['facility'] ?? 0);
        $this->view('reservations.create', [
            'facilities' => $facilities,
            'facilityId' => $facilityId,
            'date'       => $_GET['date'] ?? '',
            'error'      => $this->session->getFlash('error'),
        ]);
    }

    public function create(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Reservation.php';
        require_once APP_PATH . '/models/Notification.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $userId = $this->session->getUserId();
        $data = [
            'user_id'          => $userId,
            'facility_id'      => (int)($_POST['facility_id'] ?? 0),
            'event_name'       => trim($_POST['event_name'] ?? ''),
            'reservation_date' => $_POST['reservation_date'] ?? '',
            'start_time'       => $_POST['start_time'] ?? '',
            'end_time'         => $_POST['end_time'] ?? '',
            'participants'     => (int)($_POST['participants'] ?? 0),
            'purpose'          => trim($_POST['purpose'] ?? ''),
        ];

        foreach (['facility_id','event_name','reservation_date','start_time','end_time'] as $f) {
            if (!$data[$f]) {
                $this->flash('error', 'Please fill in all required fields.');
                $this->redirect('/reservations/create');
            }
        }

        if ($data['start_time'] >= $data['end_time']) {
            $this->flash('error', 'End time must be after start time.');
            $this->redirect('/reservations/create');
        }

        if ($data['reservation_date'] < date('Y-m-d')) {
            $this->flash('error', 'Reservation date cannot be in the past.');
            $this->redirect('/reservations/create');
        }

        $resModel = new Reservation();
        if ($resModel->hasConflict($data['facility_id'], $data['reservation_date'], $data['start_time'], $data['end_time'])) {
            $this->flash('error', 'This time slot is already booked. Please choose another time.');
            $this->redirect('/reservations/create');
        }

        $id = $resModel->create($data);
        (new Notification())->createForUser($userId, "Your reservation for \"{$data['event_name']}\" has been submitted and is pending approval.");
        (new AuditLog())->log($userId, "Created reservation ID: {$id}");

        $this->flash('success', 'Reservation submitted! Awaiting approval.');
        $this->redirect('/reservations');
    }

    public function calendar(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/Reservation.php';
        $facilityId = (int)($_GET['facility'] ?? 0);
        $month      = $_GET['month'] ?? date('Y-m');
        $facilities = (new Facility())->getAllAvailable();
        $calData    = [];
        if ($facilityId) {
            $calData = (new Reservation())->getCalendarData($facilityId, $month);
        }
        if ($this->isAjax()) {
            $this->json($calData);
        }
        $this->view('reservations.calendar', [
            'facilities' => $facilities,
            'facilityId' => $facilityId,
            'month'      => $month,
            'calData'    => $calData,
        ]);
    }

    public function history(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Reservation.php';
        $userId = $this->session->getUserId();
        $reservations = (new Reservation())->getByUser($userId);
        $this->view('reservations.history', compact('reservations'));
    }

    public function cancel(string $id): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Reservation.php';
        require_once APP_PATH . '/models/Notification.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $resId  = (int)$id;
        $userId = $this->session->getUserId();
        $res    = (new Reservation())->getWithDetails($resId);

        if (!$res || $res['user_id'] != $userId) {
            $this->flash('error', 'Reservation not found.');
            $this->redirect('/reservations');
        }

        if (!in_array($res['status'], ['pending','approved'])) {
            $this->flash('error', 'Cannot cancel this reservation.');
            $this->redirect('/reservations');
        }

        (new Reservation())->updateStatus($resId, 'cancelled');
        (new Notification())->createForUser($userId, "Your reservation \"{$res['event_name']}\" has been cancelled.");
        (new AuditLog())->log($userId, "Cancelled reservation ID: {$resId}");

        $this->flash('success', 'Reservation cancelled.');
        $this->redirect('/reservations');
    }

    public function checkAvailability(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Reservation.php';

        $facilityId = (int)($_GET['facility_id'] ?? 0);
        $date       = $_GET['date'] ?? '';
        $startTime  = $_GET['start_time'] ?? '';
        $endTime    = $_GET['end_time'] ?? '';

        if (!$facilityId || !$date || !$startTime || !$endTime) {
            $this->json(['available' => false, 'message' => 'Missing parameters']);
        }

        $conflict = (new Reservation())->hasConflict($facilityId, $date, $startTime, $endTime);
        $this->json(['available' => !$conflict, 'message' => $conflict ? 'Time slot is taken' : 'Available']);
    }
}
