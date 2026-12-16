<?php
// Daftar JS tambahan dari tiap halaman (contoh: ['js/pendaftaran.js'])
$js_tambahan = $js_tambahan ?? [];
?>

<footer>
    <p>&copy; <?= date('Y') ?> Kawan Hiking Indonesia</p>
</footer>

<script src="JS/main.js"></script>

<?php foreach ($js_tambahan as $js): ?>
    <script src="<?= htmlspecialchars($js) ?>"></script>
<?php endforeach; ?>

</body>
</html>