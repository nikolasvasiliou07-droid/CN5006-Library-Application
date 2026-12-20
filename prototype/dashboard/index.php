<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pageTitle = 'Dashboard';
$roleKey = $_SESSION['role_key'] ?? 'member';
$stats = ['books' => '—', 'members' => '—', 'active_loans' => '—'];
$dbNotice = '';

try {
    $connection = db();
    $result = $connection->query('SELECT COUNT(*) AS total FROM books');
    $stats['books'] = (string) $result->fetch_assoc()['total'];
    $result = $connection->query("SELECT COUNT(*) AS total FROM users AS u INNER JOIN roles AS r ON r.role_id = u.role_id WHERE r.role_key = 'member'");
    $stats['members'] = (string) $result->fetch_assoc()['total'];
    $result = $connection->query("SELECT COUNT(*) AS total FROM loans WHERE status = 'active'");
    $stats['active_loans'] = (string) $result->fetch_assoc()['total'];
} catch (Throwable $exception) {
    error_log('Dashboard statistics error: ' . $exception->getMessage());
    $dbNotice = 'Τα στατιστικά θα εμφανιστούν μόλις συνδεθεί και εισαχθεί σωστά η βάση δεδομένων.';
}

require __DIR__ . '/../includes/header.php';
?>
<main class="dashboard-section">
    <div class="container">
        <div class="dashboard-top">
            <div><span class="eyebrow">Προσωπικός χώρος</span><h1>Καλώς ήρθες, <?= e((string) ($_SESSION['username'] ?? '')) ?>.</h1><p>Έχετε συνδεθεί ως <?= e(role_label($roleKey)) ?>.</p></div>
            <form class="dashboard-logout-form" method="post" action="<?= e(url('logout.php')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="button button-secondary" type="submit">Αποσύνδεση</button>
            </form>
        </div>
        <div class="dashboard-cards">
            <div class="dashboard-stat"><span>Αντίτυπα στον κατάλογο</span><strong><?= e($stats['books']) ?></strong></div>
            <div class="dashboard-stat"><span>Εγγεγραμμένα μέλη</span><strong><?= e($stats['members']) ?></strong></div>
            <div class="dashboard-stat"><span>Ενεργοί δανεισμοί</span><strong><?= e($stats['active_loans']) ?></strong></div>
        </div>
        <section class="dashboard-panel">
            <span class="eyebrow">Μενού εφαρμογής</span>
            <h2><?= $roleKey === 'librarian' ? 'Εργαλεία βιβλιοθηκονόμου' : 'Οι υπηρεσίες μου' ?></h2>
            <div class="dashboard-links">
                <?php if ($roleKey === 'member'): ?>
                    <a class="dashboard-link" href="<?= e(url('member/catalog.php')) ?>"><strong>Κατάλογος βιβλίων</strong><small>Περιήγηση στη συλλογή</small></a>
                    <a class="dashboard-link" href="<?= e(url('member/reservations.php')) ?>"><strong>Οι κρατήσεις μου</strong><small>Προβολή κρατήσεων</small></a>
                    <a class="dashboard-link" href="<?= e(url('member/loans.php')) ?>"><strong>Οι δανεισμοί μου</strong><small>Προβολή δανεισμών</small></a>
                <?php else: ?>
                    <a class="dashboard-link" href="<?= e(url('librarian/books.php')) ?>"><strong>Διαχείριση βιβλίων</strong><small>Κατάλογος και αντίτυπα</small></a>
                    <a class="dashboard-link" href="<?= e(url('librarian/reservations.php')) ?>"><strong>Διαχείριση κρατήσεων</strong><small>Έλεγχος αιτημάτων</small></a>
                    <a class="dashboard-link" href="<?= e(url('librarian/loans.php')) ?>"><strong>Διαχείριση δανεισμών</strong><small>Δανεισμοί και επιστροφές</small></a>
                <?php endif; ?>
            </div>
            <?php if ($dbNotice): ?><div class="notice"><?= e($dbNotice) ?></div><?php endif; ?>
            <div class="notice">Το dashboard και οι σελίδες των μενού αποτελούν τον σκελετό του Α΄ Μέρους. Οι λειτουργίες καταλόγου, κράτησης και δανεισμού θα αναπτυχθούν στο επόμενο μέρος της εργασίας.</div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
