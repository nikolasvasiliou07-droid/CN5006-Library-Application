<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['member']);
$pageTitle = 'Κρατήσεις';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-page"><section class="message-card"><span class="eyebrow">ΜΕΛΟΣ · PLACEHOLDER</span><h1>Κρατήσεις</h1><p>Η δημιουργία και διαχείριση κρατήσεων θα υλοποιηθεί στο Β΄ Μέρος.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
