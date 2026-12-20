<?php
$pageTitle = $pageTitle ?? APP_NAME;
$currentUser = $_SESSION['username'] ?? null;
$currentRole = $_SESSION['role_key'] ?? null;
$flashMessage = get_flash();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Κεντρική Δημοτική Βιβλιοθήκη Αθήνας — γνώση, ανάγνωση και πολιτισμός για όλους.">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <?php if (($useLeaflet ?? false) === true): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <?php endif; ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="Αρχική σελίδα βιβλιοθήκης">
            <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
            <span class="brand-copy"><strong>ΚΕΝΤΡΙΚΗ ΔΗΜΟΤΙΚΗ</strong><small>ΒΙΒΛΙΟΘΗΚΗ ΑΘΗΝΑΣ</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Άνοιγμα μενού" aria-expanded="false" data-nav-toggle><span></span><span></span><span></span></button>
        <nav class="main-nav" data-main-nav>
            <a href="<?= e(url('index.php#about')) ?>">Η βιβλιοθήκη</a>
            <a href="<?= e(url('index.php#services')) ?>">Υπηρεσίες</a>
            <a href="<?= e(url('index.php#location')) ?>">Τοποθεσία</a>
            <?php if ($currentUser): ?>
                <a href="<?= e(url('dashboard/index.php')) ?>">Dashboard</a>
                <span class="nav-user"><?= e($currentUser) ?> · <?= e(role_label($currentRole)) ?></span>
                <form class="nav-logout-form" method="post" action="<?= e(url('logout.php')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="nav-cta" type="submit">Αποσύνδεση</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Σύνδεση</a>
                <a class="nav-cta" href="<?= e(url('register.php')) ?>">Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php if ($flashMessage): ?>
    <div class="container flash-wrap">
        <div class="flash flash-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></div>
    </div>
<?php endif; ?>
