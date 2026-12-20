<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Αρχική';
$useLeaflet = true;
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Γνώση · Έμπνευση · Κοινότητα</span>
                <h1>Κάθε βιβλίο ανοίγει <em>έναν νέο κόσμο.</em></h1>
                <p>Καλωσορίσατε στην Κεντρική Δημοτική Βιβλιοθήκη Αθήνας. Ένας φιλόξενος χώρος για αναγνώστες κάθε ηλικίας, με βιβλία, εκπαιδευτικές δράσεις και πρόσβαση στη γνώση.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?= e(url('register.php')) ?>">Γίνε μέλος <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="#about">Ανακάλυψε τη βιβλιοθήκη</a>
                </div>
                <div class="hero-note"><span></span> Ένας χώρος ανοιχτός σε όλους</div>
            </div>
            <div class="hero-art"><img src="<?= e(url('assets/img/library-illustration.svg')) ?>" alt="Εικονογράφηση με βιβλία και ράφια βιβλιοθήκης"></div>
        </div>
    </section>
    <section class="stats-strip" aria-label="Υπηρεσίες βιβλιοθήκης">
        <div class="container stats-grid">
            <div class="stat"><strong>01</strong><span>Χώρος ανάγνωσης</span></div>
            <div class="stat"><strong>02</strong><span>Εκπαιδευτικές δράσεις</span></div>
            <div class="stat"><strong>03</strong><span>Ψηφιακή πρόσβαση</span></div>
        </div>
    </section>
    <section class="section" id="about">
        <div class="container about-grid">
            <aside class="about-aside"><p>«Η βιβλιοθήκη είναι το μέρος όπου οι ιδέες συναντούν τους ανθρώπους.»</p><small>Η αποστολή μας</small></aside>
            <div class="about-copy">
                <div class="section-heading"><span class="eyebrow">Σχετικά με εμάς</span><h2>Ένας σύγχρονος χώρος μάθησης και πολιτισμού.</h2></div>
                <p>Η Κεντρική Δημοτική Βιβλιοθήκη Αθήνας έχει ως στόχο να προσφέρει ισότιμη πρόσβαση στην πληροφορία και να ενθαρρύνει τη φιλαναγνωσία. Ο χώρος απευθύνεται σε παιδιά, φοιτητές, οικογένειες και κάθε πολίτη που θέλει να ανακαλύψει κάτι καινούργιο.</p>
                <div class="feature-list">
                    <div class="feature"><span class="feature-icon">01</span><div><strong>Πλούσια συλλογή</strong><small>Λογοτεχνία, γνώση και παιδικά βιβλία.</small></div></div>
                    <div class="feature"><span class="feature-icon">02</span><div><strong>Ήσυχος χώρος</strong><small>Άνετο περιβάλλον για μελέτη.</small></div></div>
                    <div class="feature"><span class="feature-icon">03</span><div><strong>Για όλους</strong><small>Δράσεις και δραστηριότητες για κάθε ηλικία.</small></div></div>
                    <div class="feature"><span class="feature-icon">04</span><div><strong>Εύκολη πρόσβαση</strong><small>Ενημέρωση για υπηρεσίες και συλλογή online.</small></div></div>
                </div>
            </div>
        </div>
    </section>
    <section class="section services-section" id="services">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Τι προσφέρουμε</span><h2>Υπηρεσίες της βιβλιοθήκης</h2><p>Οι βασικές υπηρεσίες που υποστηρίζει η εφαρμογή και ο φυσικός χώρος της βιβλιοθήκης.</p></div>
            <div class="services-grid">
                <article class="service-card"><span class="service-number">01</span><h3>Αναζήτηση βιβλίων</h3><p>Εξερεύνηση του καταλόγου και ενημέρωση για τα διαθέσιμα αντίτυπα.</p></article>
                <article class="service-card"><span class="service-number">02</span><h3>Κρατήσεις</h3><p>Δυνατότητα αίτησης κράτησης για αντίτυπα που είναι διαθέσιμα.</p></article>
                <article class="service-card"><span class="service-number">03</span><h3>Δανεισμοί</h3><p>Παρακολούθηση δανεισμών και ημερομηνιών επιστροφής από το προσωπικό.</p></article>
            </div>
        </div>
    </section>
    <section class="section" id="location">
        <div class="container location-grid">
            <div>
                <div class="section-heading"><span class="eyebrow">Επισκεφθείτε μας</span><h2>Βρείτε τη βιβλιοθήκη.</h2><p>Χρησιμοποιήστε τον χάρτη για να εντοπίσετε τη βιβλιοθήκη στη Δομοκού 2.</p></div>
                <div class="location-details">
                    <div class="detail-row"><span class="feature-icon">⌖</span><div><b>Διεύθυνση</b><span><?= e(LIBRARY_ADDRESS) ?></span></div></div>
                    <div class="detail-row"><span class="feature-icon">◷</span><div><b>Ωράριο λειτουργίας</b><span><?= e(LIBRARY_HOURS) ?></span></div></div>
                    <div class="detail-row"><span class="feature-icon">✉</span><div><b>Επικοινωνία</b><span><?= e(LIBRARY_PHONE) ?></span></div></div>
                </div>
                <p class="map-note">Οι πληροφορίες διεύθυνσης, τηλεφώνου και ωραρίου βασίζονται στα δημοσιευμένα στοιχεία της Κεντρικής Δημοτικής Βιβλιοθήκης Αθήνας. Επιβεβαιώστε τυχόν αλλαγές πριν από επίσκεψη.</p>
            </div>
            <div class="map-shell"><div id="library-map" data-latitude="<?= e((string) LIBRARY_LATITUDE) ?>" data-longitude="<?= e((string) LIBRARY_LONGITUDE) ?>"><div class="map-placeholder">Ο χάρτης θα εμφανιστεί όταν υπάρχει σύνδεση στο διαδίκτυο.</div></div></div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
