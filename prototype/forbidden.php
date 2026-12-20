<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(403);
$pageTitle = 'Forbidden Action';
require __DIR__ . '/includes/header.php';
?>
<main class="container narrow-page"><section class="message-card error-card"><span class="eyebrow">403 · ACCESS DENIED</span><h1>Forbidden Action</h1><p>Η ενέργεια δεν επιτρέπεται για τον συγκεκριμένο ρόλο χρήστη.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
