<?php
$search ??= '';
$loggedInUser ??= ($_SESSION['user'] ?? 'Guest');
?>
<header class="topbar">
    <form method="GET" action="index.php" class="topbar-search">
        <input type="hidden" name="action" value="index">
        <input type="text" name="search" placeholder="Search student by name..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <div class="topbar-user">
        <span>👤 <?= htmlspecialchars($loggedInUser) ?></span>
        <a href="index.php?action=logout" class="logout-link">Logout</a>
    </div>
</header>