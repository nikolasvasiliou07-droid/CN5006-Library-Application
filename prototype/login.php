<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . url('dashboard/index.php'));
    exit;
}

$pageTitle = 'Σύνδεση';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf_token()) {
        $errors[] = 'Η φόρμα έληξε ή δεν είναι έγκυρη. Ανανεώστε τη σελίδα και δοκιμάστε ξανά.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Πληκτρολογήστε μια έγκυρη διεύθυνση email.';
    }
    if ($password === '') {
        $errors[] = 'Συμπληρώστε τον κωδικό πρόσβασης.';
    }

    if (!$errors) {
        try {
            $connection = db();
            $statement = $connection->prepare(
                'SELECT u.user_id, u.username, u.email, u.password_hash, r.role_id, r.role_key
                 FROM users AS u INNER JOIN roles AS r ON r.role_id = u.role_id
                 WHERE u.email = ? LIMIT 1'
            );
            $statement->bind_param('s', $email);
            $statement->execute();
            $user = $statement->get_result()->fetch_assoc();
            $statement->close();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role_id'] = (int) $user['role_id'];
                $_SESSION['role_key'] = $user['role_key'];
                header('Location: ' . url('dashboard/index.php'));
                exit;
            }

            $errors[] = 'Το email ή ο κωδικός πρόσβασης δεν είναι σωστός.';
        } catch (Throwable $exception) {
            error_log('Login error: ' . $exception->getMessage());
            $errors[] = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Δεν ήταν δυνατή η ολοκλήρωση της σύνδεσης. Ελέγξτε τη βάση δεδομένων.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main class="auth-section">
    <div class="container auth-grid">
        <div class="auth-intro">
            <span class="eyebrow">Καλώς ήρθατε ξανά</span>
            <h1>Η γνώση είναι πάντα ένα βήμα μακριά.</h1>
            <p>Συνδεθείτε στον λογαριασμό σας για να μεταβείτε στο προσωπικό περιβάλλον της βιβλιοθήκης.</p>
            <ul class="auth-points"><li>Προσωπική πρόσβαση με βάση τον ρόλο σας.</li><li>Προστατευμένες σελίδες μέσω PHP sessions.</li><li>Ασφαλής επαλήθευση κωδικού πρόσβασης.</li></ul>
        </div>
        <section class="form-card">
            <h2>Σύνδεση</h2>
            <p class="form-subtitle">Εισαγάγετε το email και το password σας.</p>
            <?php if ($errors): ?><div class="form-error" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
            <form method="post" action="<?= e(url('login.php')) ?>" data-validate-form novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="120" value="<?= e($email) ?>" required></div>
                <div class="form-group"><label for="password">Password</label><div class="password-wrap"><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="password">Εμφάνιση</button></div></div>
                <button class="button button-primary form-submit" type="submit">Σύνδεση</button>
            </form>
            <p class="form-bottom">Δεν έχετε λογαριασμό; <a href="<?= e(url('register.php')) ?>">Κάντε εγγραφή</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
