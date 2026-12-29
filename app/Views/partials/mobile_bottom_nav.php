<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$role = user_role();
$isSupreme = is_supreme_leader();
$isSupportMode = (bool) \App\Services\Session::get('support_mode', false);

if ($isSupreme && !$isSupportMode) {
    $items = [
        ['label' => 'Console', 'icon' => 'bi-cpu-fill', 'url' => url('admin/system'), 'key' => 'admin/system'],
        ['label' => 'Logs', 'icon' => 'bi-journal-code', 'url' => url('admin/logs'), 'key' => 'admin/logs'],
        ['label' => 'Owner', 'icon' => 'bi-person-plus-fill', 'url' => url('admin/provision-owner'), 'key' => 'admin/provision-owner'],
        ['label' => 'Profile', 'icon' => 'bi-person-circle', 'url' => url('profile'), 'key' => 'profile'],
    ];
} elseif ($role === 'trainer') {
    $items = [
        ['label' => 'Home', 'icon' => 'bi-grid-fill', 'url' => url('trainer/dashboard'), 'key' => 'trainer/dashboard'],
        ['label' => 'Attendance', 'icon' => 'bi-calendar-check-fill', 'url' => url('trainer/attendance'), 'key' => 'trainer/attendance'],
        trainer_can_register_members()
            ? ['label' => 'Add Member', 'icon' => 'bi-person-plus-fill', 'url' => url('trainer/members/create'), 'key' => 'trainer/members/create']
            : ['label' => 'Members', 'icon' => 'bi-people-fill', 'url' => url('trainer/members'), 'key' => 'trainer/members'],
        ['label' => 'Profile', 'icon' => 'bi-person-circle', 'url' => url('profile'), 'key' => 'profile'],
    ];
} elseif ($role === 'member') {
    $items = [
        ['label' => 'Home', 'icon' => 'bi-grid-fill', 'url' => url('portal/dashboard'), 'key' => 'portal/dashboard'],
        ['label' => 'Pass', 'icon' => 'bi-card-heading', 'url' => url('portal/membership'), 'key' => 'portal/membership'],
        ['label' => 'Payments', 'icon' => 'bi-receipt', 'url' => url('portal/payments'), 'key' => 'portal/payments'],
        ['label' => 'Profile', 'icon' => 'bi-person-circle', 'url' => url('profile'), 'key' => 'profile'],
    ];
} else {
    $items = [
        ['label' => 'Dashboard', 'icon' => 'bi-grid-fill', 'url' => url('dashboard'), 'key' => 'dashboard'],
        ['label' => 'Members', 'icon' => 'bi-people-fill', 'url' => url('members'), 'key' => 'members'],
        ['label' => 'Attendance', 'icon' => 'bi-calendar-check-fill', 'url' => url('attendance'), 'key' => 'attendance'],
        ['label' => 'Payments', 'icon' => 'bi-credit-card-fill', 'url' => url('payments'), 'key' => 'payments'],
    ];
}
$activeColor = $role === 'trainer' ? '#16a34a' : '#2563eb';
?>
<nav class="gf-mobile-bottom-nav d-lg-none" aria-label="Mobile Navigation">
    <?php foreach ($items as $it): ?>
        <?php $isActive = str_contains($currentUri, $it['key']); ?>
        <a href="<?= $it['url'] ?>"
           class="gf-mobile-nav-item <?= $isActive ? 'active' : '' ?>"
           style="<?= $isActive ? "color: {$activeColor};" : '' ?>">
            <i class="bi <?= e($it['icon']) ?>"></i>
            <span><?= e($it['label']) ?></span>
        </a>
    <?php endforeach; ?>
</nav>
