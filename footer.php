    </main>
    <footer class="site-footer">
        <div class="site-footer__inner">
            <p class="site-footer__text">&copy; 2026 ICE QUIZ. All rights reserved.</p>
        </div>
    </footer>
    <script src="main.js" defer></script>
<?php if (!empty($extraScripts) && is_array($extraScripts)): ?>
<?php foreach ($extraScripts as $src): ?>
    <script src="<?= htmlspecialchars((string) $src, ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php endforeach; ?>
<?php endif; ?>
</body>
</html>
