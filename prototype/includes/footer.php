<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand brand-footer" href="<?= e(url('index.php')) ?>">
                <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="brand-copy"><strong>ΔΗΜΟΤΙΚΗ</strong><small>ΒΙΒΛΙΟΘΗΚΗ</small></span>
            </a>
            <p>Ένας ανοιχτός χώρος γνώσης, έμπνευσης και πολιτισμού.</p>
        </div>
        <div><strong>Πλοήγηση</strong><a href="<?= e(url('index.php#about')) ?>">Σχετικά με εμάς</a><a href="<?= e(url('index.php#location')) ?>">Επικοινωνία & τοποθεσία</a></div>
        <div><strong>Λογαριασμός</strong><a href="<?= e(url('login.php')) ?>">Σύνδεση</a><a href="<?= e(url('register.php')) ?>">Εγγραφή</a></div>
    </div>
    <div class="container footer-bottom"><span>© <?= date('Y') ?> Κεντρική Δημοτική Βιβλιοθήκη Αθήνας</span><span>CN5006 · Web & Mobile Applications Development</span></div>
</footer>
<script src="<?= e(url('assets/js/app.js')) ?>" defer></script>
<?php if (($useLeaflet ?? false) === true): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('library-map');
            if (!mapElement || typeof L === 'undefined') return;
            const latitude = Number(mapElement.dataset.latitude);
            const longitude = Number(mapElement.dataset.longitude);
            const map = L.map(mapElement).setView([latitude, longitude], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            L.marker([latitude, longitude]).addTo(map).bindPopup('Κεντρική Δημοτική Βιβλιοθήκη Αθήνας').openPopup();
        });
    </script>
<?php endif; ?>
</body>
</html>
