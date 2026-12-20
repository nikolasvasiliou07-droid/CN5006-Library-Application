<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['librarian']);
$pageTitle = 'Διαχείριση κρατήσεων';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-page"><section class="message-card"><span class="eyebrow">ΒΙΒΛΙΟΘΗΚΟΝΟΜΟΣ · PLACEHOLDER</span><h1>Διαχείριση κρατήσεων</h1><p>Η διαχείριση και έγκριση κρατήσεων θα υλοποιηθεί στο Β΄ Μέρος.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
