<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . url('dashboard/index.php'));
    exit;
}

$pageTitle = 'Εγγραφή';
$errors = [];
$username = '';
$email = '';
$roleKey = 'member';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $roleKey = (string) ($_POST['role'] ?? '');
    $registrationCode = trim((string) ($_POST['registration_code'] ?? ''));

    if (!verify_csrf_token()) {
        $errors[] = 'Η φόρμα έληξε ή δεν είναι έγκυρη. Ανανεώστε τη σελίδα και δοκιμάστε ξανά.';
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Το username πρέπει να έχει 3–50 λατινικούς χαρακτήρες, αριθμούς ή κάτω παύλα.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errors[] = 'Πληκτρολογήστε μια έγκυρη διεύθυνση email.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Οι δύο κωδικοί δεν ταιριάζουν.';
    }
    if (!in_array($roleKey, ['member', 'librarian'], true)) {
        $errors[] = 'Επιλέξτε έναν έγκυρο ρόλο χρήστη.';
    }

    $expectedCode = $roleKey === 'member' ? MEMBER_REGISTRATION_CODE : LIBRARIAN_REGISTRATION_CODE;
    if (!hash_equals($expectedCode, $registrationCode)) {
        $errors[] = 'Ο ειδικός κωδικός εγγραφής δεν είναι σωστός για τον επιλεγμένο ρόλο.';
    }

    if (!$errors) {
        try {
            $connection = db();
            $check = $connection->prepare('SELECT user_id FROM users WHERE email = ? OR username = ? LIMIT 1');
            $check->bind_param('ss', $email, $username);
            $check->execute();
            $existingUser = $check->get_result()->fetch_assoc();
            $check->close();

            if ($existingUser) {
                $errors[] = 'Το email ή το username χρησιμοποιείται ήδη.';
            } else {
                $roleQuery = $connection->prepare('SELECT role_id FROM roles WHERE role_key = ? LIMIT 1');
                $roleQuery->bind_param('s', $roleKey);
                $roleQuery->execute();
                $role = $roleQuery->get_result()->fetch_assoc();
                $roleQuery->close();

                if (!$role) {
                    $errors[] = 'Ο ρόλος δεν υπάρχει στη βάση δεδομένων. Εισαγάγετε πρώτα το SQL export.';
                } else {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $roleId = (int) $role['role_id'];
                    $insert = $connection->prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
                    $insert->bind_param('sssi', $username, $email, $passwordHash, $roleId);
                    $insert->execute();
                    $insert->close();

                    set_flash('success', 'Η εγγραφή ολοκληρώθηκε. Μπορείτε τώρα να συνδεθείτε.');
                    header('Location: ' . url('login.php'));
                    exit;
                }
            }
        } catch (Throwable $exception) {
            error_log('Registration error: ' . $exception->getMessage());
            $errors[] = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Παρουσιάστηκε σφάλμα κατά την εγγραφή. Ελέγξτε τη βάση δεδομένων και δοκιμάστε ξανά.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main class="auth-section">
    <div class="container auth-grid">
        <div class="auth-intro">
            <span class="eyebrow">Γίνετε μέλος της κοινότητας</span>
            <h1>Η επόμενη ιστορία σας ξεκινά εδώ.</h1>
            <p>Δημιουργήστε λογαριασμό για να αποκτήσετε πρόσβαση στις υπηρεσίες της βιβλιοθήκης. Επιλέξτε τον ρόλο σας και χρησιμοποιήστε τον αντίστοιχο ειδικό κωδικό εγγραφής.</p>
            <ul class="auth-points"><li>Ασφαλής αποθήκευση κωδικού με hash.</li><li>Ξεχωριστή πρόσβαση για μέλη και βιβλιοθηκονόμους.</li><li>Έλεγχος των στοιχείων και στον browser και στον server.</li></ul>
        </div>
        <section class="form-card">
            <h2>Δημιουργία λογαριασμού</h2>
            <p class="form-subtitle">Συμπληρώστε τα στοιχεία σας παρακάτω.</p>
            <?php if ($errors): ?><div class="form-error" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
            <form method="post" action="<?= e(url('register.php')) ?>" data-validate-form novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group"><label for="username">Username</label><input class="form-control" id="username" name="username" type="text" minlength="3" maxlength="50" autocomplete="username" value="<?= e($username) ?>" required></div>
                <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" maxlength="120" autocomplete="email" value="<?= e($email) ?>" required></div>
                <div class="form-group"><label for="role">Ρόλος χρήστη</label><select class="form-control" id="role" name="role" required><option value="member" <?= $roleKey === 'member' ? 'selected' : '' ?>>Μέλος</option><option value="librarian" <?= $roleKey === 'librarian' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option></select></div>
                <div class="form-group"><label for="registration_code">Ειδικός κωδικός εγγραφής</label><input class="form-control" id="registration_code" name="registration_code" type="password" autocomplete="off" required><small class="form-help">Ο κωδικός πρέπει να αντιστοιχεί στον ρόλο που επιλέξατε.</small></div>
                <div class="form-group"><label for="password">Password</label><div class="password-wrap"><input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><button type="button" data-password-toggle="password">Εμφάνιση</button></div></div>
                <div class="form-group"><label for="confirm_password">Επιβεβαίωση password</label><div class="password-wrap"><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required><button type="button" data-password-toggle="confirm_password">Εμφάνιση</button></div></div>
                <button class="button button-primary form-submit" type="submit">Εγγραφή</button>
            </form>
            <p class="form-bottom">Έχετε ήδη λογαριασμό; <a href="<?= e(url('login.php')) ?>">Συνδεθείτε</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
