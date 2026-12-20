<?php
require_once __DIR__ . '/bootstrap.php';

/** Redirect visitors who have not signed in. */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        set_flash('warning', 'Συνδεθείτε για να συνεχίσετε.');
        header('Location: ' . url('login.php'));
        exit;
    }
}

/** Permit only the listed roles; show the required Forbidden Action message otherwise. */
function require_role(array $allowedRoles): void
{
    require_login();

    $currentRole = $_SESSION['role_key'] ?? '';
    if (!in_array($currentRole, $allowedRoles, true)) {
        http_response_code(403);
        $pageTitle = 'Forbidden Action';
        require __DIR__ . '/header.php';
        ?>
        <main class="container narrow-page">
            <section class="message-card error-card">
                <span class="eyebrow">403 · ACCESS DENIED</span>
                <h1>Forbidden Action</h1>
                <p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον τρέχοντα ρόλο χρήστη.</p>
                <a class="button button-primary" href="<?= e(url('dashboard/index.php')) ?>">Επιστροφή στο dashboard</a>
            </section>
        </main>
        <?php
        require __DIR__ . '/footer.php';
        exit;
    }
}
