<?php $action ??= 'dashboard'; ?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🎓</div>
        <div class="sidebar-brand">
            <span class="brand-title">Student</span>
            <span class="brand-subtitle">Records System</span>
        </div>
    </div>

    <nav class="sidebar-links">
        <div class="sidebar-section-label">Menu</div>

        <a href="index.php?action=dashboard" class="<?= $action === 'dashboard' ? 'active' : '' ?>">
            <span class="icon">📊</span>
            <span>Dashboard</span>
        </a>
        <a href="index.php?action=index" class="<?= $action === 'index' ? 'active' : '' ?>">
            <span class="icon">🎓</span>
            <span>Student</span>
        </a>
        <a href="index.php?action=index&modal=create" class="<?= $action === 'create' ? 'active' : '' ?>">
            <span class="icon">➕</span>
            <span>Add Student</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['user'] ?? 'G', 0, 1)) ?></div>
            <div>
                <div class="sidebar-username"><?= htmlspecialchars($_SESSION['user'] ?? 'Guest') ?></div>
                <a href="index.php?action=logout" class="sidebar-logout">Logout</a>
            </div>
        </div>
    </div>
</aside>