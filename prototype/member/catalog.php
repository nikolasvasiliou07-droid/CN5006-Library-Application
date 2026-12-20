<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['member']);
$pageTitle = 'Κατάλογος βιβλίων';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-page"><section class="message-card"><span class="eyebrow">ΜΕΛΟΣ · PLACEHOLDER</span><h1>Κατάλογος βιβλίων</h1><p>Η αναζήτηση και προβολή βιβλίων θα υλοποιηθεί στο Β΄ Μέρος.</p><a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
