<?php
class FacilityController extends Controller {

    public function index(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Facility.php';
        $model = new Facility();
        $search = trim($_GET['search'] ?? '');
        $facilities = $search ? $model->search($search) : $model->findAll('facility_name');
        $this->view('facilities.index', [
            'facilities' => $facilities,
            'search'     => $search,
            'flash_success' => $this->session->getFlash('success'),
        ]);
    }

    public function details(string $id): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Facility.php';
        $model    = new Facility();
        $facility = $model->getWithImages((int)$id);
        if (!$facility) { $this->redirect('/facilities'); }
        $this->view('facilities.details', compact('facility'));
    }

    public function createPage(): void {
        $this->requireAdmin();
        $this->view('facilities.create', [
            'error' => $this->session->getFlash('error'),
        ]);
    }

    public function create(): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/FacilityImage.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $data = [
            'facility_name'      => trim($_POST['facility_name'] ?? ''),
            'description'        => trim($_POST['description'] ?? ''),
            'capacity'           => (int)($_POST['capacity'] ?? 0),
            'availability_start' => $_POST['availability_start'] ?? '08:00',
            'availability_end'   => $_POST['availability_end'] ?? '17:00',
            'status'             => $_POST['status'] ?? 'available',
        ];

        if (!$data['facility_name']) {
            $this->flash('error', 'Facility name is required.');
            $this->redirect('/facilities/create');
        }

        // Handle main image upload
        if (!empty($_FILES['image']['name'])) {
            $data['image'] = $this->uploadImage($_FILES['image']);
        }

        $id = (new Facility())->create($data);

        // Handle gallery images
        if (!empty($_FILES['gallery']['name'][0])) {
            $imgModel = new FacilityImage();
            foreach ($_FILES['gallery']['tmp_name'] as $k => $tmp) {
                if ($_FILES['gallery']['error'][$k] === 0) {
                    $file = ['name'=>$_FILES['gallery']['name'][$k],'tmp_name'=>$tmp,'size'=>$_FILES['gallery']['size'][$k],'error'=>0,'type'=>$_FILES['gallery']['type'][$k]];
                    $path = $this->uploadImage($file);
                    if ($path) $imgModel->addImage($id, $path);
                }
            }
        }

        // Handle rules
        if (!empty($_POST['rules'])) {
            require_once APP_PATH . '/models/FacilityRule.php';
            $ruleModel = new FacilityRule();
            foreach (explode("\n", $_POST['rules']) as $rule) {
                $rule = trim($rule);
                if ($rule) $ruleModel->addRule($id, $rule);
            }
        }

        (new AuditLog())->log($this->session->getUserId(), "Created facility: {$data['facility_name']}");
        $this->flash('success', 'Facility created successfully!');
        $this->redirect('/facilities');
    }

    public function editPage(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Facility.php';
        $facility = (new Facility())->getWithImages((int)$id);
        if (!$facility) { $this->redirect('/facilities'); }
        $this->view('facilities.edit', [
            'facility' => $facility,
            'error'    => $this->session->getFlash('error'),
        ]);
    }

    public function update(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/AuditLog.php';

        $fid  = (int)$id;
        $data = [
            'facility_name'      => trim($_POST['facility_name'] ?? ''),
            'description'        => trim($_POST['description'] ?? ''),
            'capacity'           => (int)($_POST['capacity'] ?? 0),
            'availability_start' => $_POST['availability_start'] ?? '08:00',
            'availability_end'   => $_POST['availability_end'] ?? '17:00',
            'status'             => $_POST['status'] ?? 'available',
        ];

        if (!empty($_FILES['image']['name'])) {
            $data['image'] = $this->uploadImage($_FILES['image']);
        }

        (new Facility())->update($fid, $data);
        (new AuditLog())->log($this->session->getUserId(), "Updated facility ID: {$fid}");
        $this->flash('success', 'Facility updated successfully!');
        $this->redirect('/facilities');
    }

    public function delete(string $id): void {
        $this->requireAdmin();
        require_once APP_PATH . '/models/Facility.php';
        require_once APP_PATH . '/models/AuditLog.php';
        (new Facility())->delete((int)$id);
        (new AuditLog())->log($this->session->getUserId(), "Deleted facility ID: {$id}");
        $this->json(['success' => true]);
    }

    private function uploadImage(array $file): string {
        if ($file['error'] !== 0) return '';
        if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) return '';
        if ($file['size'] > MAX_FILE_SIZE) return '';
        $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $name = uniqid('facility_', true) . '.' . $ext;
        $dest = UPLOAD_PATH . '/' . $name;
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);
        move_uploaded_file($file['tmp_name'], $dest);
        return $name;
    }
}
