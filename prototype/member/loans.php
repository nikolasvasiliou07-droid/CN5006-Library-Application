<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['member']);
$pageTitle = 'Δανεισμοί';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-page"><section class="message-card"><span class="eyebrow">ΜΕΛΟΣ · PLACEHOLDER</span><h1>Δανεισμοί</h1><p>Η προβολή και διαχείριση δανεισμών θα υλοποιηθεί στο Β΄ Μέρος.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
