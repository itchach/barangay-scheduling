<?php
// =========================================
// Auth Helper Functions
// =========================================

function isLoggedIn(): bool {
    return Session::getInstance()->isLoggedIn();
}

function currentUser(): ?array {
    $s = Session::getInstance();
    if (!$s->isLoggedIn()) return null;
    return [
        'user_id' => $s->get('user_id'),
        'name'    => $s->get('name'),
        'email'   => $s->get('email'),
        'role'    => $s->get('role'),
    ];
}

function isAdmin(): bool {
    return in_array(Session::getInstance()->get('role'), ['admin', 'staff']);
}

function isResident(): bool {
    return Session::getInstance()->get('role') === 'resident';
}

function csrfToken(): string {
    $s = Session::getInstance();
    if (!$s->has('csrf_token')) {
        $s->set('csrf_token', bin2hex(random_bytes(32)));
    }
    return $s->get('csrf_token');
}

function verifyCsrf(): bool {
    $token = $_POST['_token'] ?? '';
    return hash_equals(Session::getInstance()->get('csrf_token', ''), $token);
}
