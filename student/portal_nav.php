<?php
$portalFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
$portalName = $_SESSION['user_name'] ?? 'Student';
$portalInitial = strtoupper(substr($portalName, 0, 1));
?>
<header class="portal-nav">
    <a class="portal-brand" href="../" aria-label="Lost and Found dashboard">
        <span class="portal-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z"/><path d="m4.5 7.3 7.5 4 7.5-4M12 11.5V21"/></svg></span>
        <span>Lost &amp; Found<small>Campus portal</small></span>
    </a>
    <nav class="portal-nav-links" aria-label="Student navigation">
        <a class="<?= $portalFile === 'dashboard.php' ? 'is-current' : '' ?>" href="../">Overview</a>
        <a class="<?= $portalFile === 'search.php' || $portalFile === 'found_items.php' ? 'is-current' : '' ?>" href="search.php">Browse items</a>
        <a class="<?= $portalFile === 'my_reports.php' ? 'is-current' : '' ?>" href="my_reports.php">My reports</a>
        <a class="<?= $portalFile === 'my_claims.php' ? 'is-current' : '' ?>" href="my_claims.php">My claims</a>
    </nav>
    <div class="portal-user">
        <span class="portal-avatar" aria-hidden="true"><?= htmlspecialchars($portalInitial, ENT_QUOTES, 'UTF-8') ?></span>
        <span class="portal-user-name"><?= htmlspecialchars($portalName, ENT_QUOTES, 'UTF-8') ?></span>
        <a class="portal-logout" href="../logout.php" aria-label="Log out" title="Log out">↗</a>
    </div>
</header>
