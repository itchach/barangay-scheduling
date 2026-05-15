<?php
class AuthController extends Controller {

    public function loginPage(): void {
        if ($this->session->isLoggedIn()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth.login', [
            'error'   => $this->session->getFlash('error'),
            'success' => $this->session->getFlash('success'),
        ]);
    }

    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $this->flash('error', 'Please fill in all fields.');
            $this->redirect('/auth/login');
        }

        require_once APP_PATH . '/models/User.php';
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !$userModel->verifyPassword($password, $user['password'])) {
            $this->flash('error', 'Invalid email or password.');
            $this->redirect('/auth/login');
        }

        $this->session->regenerate();
        $this->session->set('user_id',  $user['user_id']);
        $this->session->set('name',     $user['first_name'] . ' ' . $user['last_name']);
        $this->session->set('email',    $user['email']);
        $this->session->set('role',     $user['role']);

        require_once APP_PATH . '/models/AuditLog.php';
        (new AuditLog())->log($user['user_id'], 'User logged in');

        $this->redirect('/dashboard');
    }

    public function registerPage(): void {
        if ($this->session->isLoggedIn()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth.register', [
            'error' => $this->session->getFlash('error'),
        ]);
    }

    public function register(): void {
        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name'  => trim($_POST['last_name']  ?? ''),
            'email'      => trim($_POST['email']      ?? ''),
            'password'   => $_POST['password']        ?? '',
            'phone'      => trim($_POST['phone']      ?? ''),
            'address'    => trim($_POST['address']    ?? ''),
        ];

        foreach (['first_name','last_name','email','password'] as $f) {
            if (!$data[$f]) {
                $this->flash('error', 'Please fill in all required fields.');
                $this->redirect('/auth/register');
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Invalid email address.');
            $this->redirect('/auth/register');
        }

        if (strlen($data['password']) < 6) {
            $this->flash('error', 'Password must be at least 6 characters.');
            $this->redirect('/auth/register');
        }

        require_once APP_PATH . '/models/User.php';
        $userModel = new User();

        if ($userModel->emailExists($data['email'])) {
            $this->flash('error', 'Email already registered.');
            $this->redirect('/auth/register');
        }

        $id = $userModel->create($data);

        require_once APP_PATH . '/models/AuditLog.php';
        (new AuditLog())->log($id, 'New user registered');

        $this->flash('success', 'Account created! Please log in.');
        $this->redirect('/auth/login');
    }

    public function logout(): void {
        if ($this->session->isLoggedIn()) {
            require_once APP_PATH . '/models/AuditLog.php';
            (new AuditLog())->log($this->session->getUserId(), 'User logged out');
        }
        $this->session->destroy();
        $this->redirect('/auth/login');
    }
}
