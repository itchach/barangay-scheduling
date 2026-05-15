<?php
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function facilityImage(?string $filename): string {
    if (!$filename) return asset('images/facility-placeholder.svg');
    return UPLOAD_URL . '/' . $filename;
}

function statusBadge(string $status): string {
    $map = [
        'pending'   => ['label' => 'Pending',   'class' => 'badge-pending'],
        'approved'  => ['label' => 'Approved',  'class' => 'badge-approved'],
        'rejected'  => ['label' => 'Rejected',  'class' => 'badge-rejected'],
        'completed' => ['label' => 'Completed', 'class' => 'badge-completed'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'badge-cancelled'],
        'available' => ['label' => 'Available', 'class' => 'badge-available'],
        'maintenance'=> ['label'=> 'Maintenance','class'=> 'badge-maintenance'],
        'closed'    => ['label' => 'Closed',    'class' => 'badge-rejected'],
    ];
    $b = $map[$status] ?? ['label'=>$status,'class'=>'badge-default'];
    return "<span class=\"badge {$b['class']}\">{$b['label']}</span>";
}

function formatDate(string $date): string {
    return date('F j, Y', strtotime($date));
}

function formatTime(string $time): string {
    return date('g:i A', strtotime($time));
}

function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)   return 'just now';
    if ($diff < 3600) return floor($diff/60).'m ago';
    if ($diff < 86400)return floor($diff/3600).'h ago';
    return floor($diff/86400).'d ago';
}

function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}
