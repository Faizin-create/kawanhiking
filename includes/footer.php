<?php
$js_tambahan = $js_tambahan ?? [];   // contoh: ['js/pendaftaran.js']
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
