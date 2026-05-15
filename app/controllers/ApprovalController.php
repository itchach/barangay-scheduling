<?php
class ApprovalController extends Controller {

    public function index(): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Reservation.php';
        $status = $_GET['status'] ?? '';
        $facilityId = (int)($_GET['facility'] ?? 0);
        $reservations = (new Reservation())->getAllWithDetails($status, $facilityId);
        require_once APP_PATH . '/models/Facility.php';
        $facilities = (new Facility())->findAll('facility_name');
        $this->view('admin.approvals', [
            'reservations' => $reservations,
            'facilities'   => $facilities,
            'status'       => $status,
            'facilityId'   => $facilityId,
            'flash_success' => $this->session->getFlash('success'),
            'flash_error'   => $this->session->getFlash('error'),
        ]);
    }

    public function decide(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Reservation.php';
        require_once APP_PATH . '/models/Approval.php';
        require_once APP_PATH . '/models/Notification.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $resId    = (int)$id;
        $adminId  = $this->session->getUserId();
        $decision = $_POST['decision'] ?? '';
        $remarks  = trim($_POST['remarks'] ?? '');

        if (!in_array($decision, ['approved', 'rejected'])) {
            $this->json(['success'=>false,'message'=>'Invalid decision'], 400);
        }

        $res = (new Reservation())->getWithDetails($resId);
        if (!$res) {
            $this->json(['success'=>false,'message'=>'Reservation not found'], 404);
        }

        (new Reservation())->updateStatus($resId, $decision);
        (new Approval())->create($resId, $adminId, $decision, $remarks);

        $msg = $decision === 'approved'
            ? "✅ Your reservation \"{$res['event_name']}\" on {$res['reservation_date']} has been APPROVED!"
            : "❌ Your reservation \"{$res['event_name']}\" on {$res['reservation_date']} has been REJECTED." . ($remarks ? " Reason: {$remarks}" : '');

        (new Notification())->createForUser($res['user_id'], $msg);
        (new AuditLog())->log($adminId, "Reservation ID {$resId} {$decision}" . ($remarks ? " - Remarks: {$remarks}" : ''));

        if ($this->isAjax()) {
            $this->json(['success'=>true,'decision'=>$decision]);
        }

        $this->flash('success', "Reservation {$decision} successfully.");
        $this->redirect('/admin/approvals');
    }
}
