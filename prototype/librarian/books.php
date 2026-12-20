<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['librarian']);
$pageTitle = 'Διαχείριση βιβλίων';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-page"><section class="message-card"><span class="eyebrow">ΒΙΒΛΙΟΘΗΚΟΝΟΜΟΣ · PLACEHOLDER</span><h1>Διαχείριση βιβλίων</h1><p>Η καταχώρηση, ενημέρωση και διαγραφή αντιτύπων θα υλοποιηθεί στο Β΄ Μέρος.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
