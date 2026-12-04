<?php
// 공통 푸터: 푸터 문구 + 토스트 + JS + </body>
?>
<footer class="site-footer">
  <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
</footer>
<?php require __DIR__ . '/toast.php'; ?>
<script src="<?= e(asset('js/common.js')) ?>" defer></script>
</body>
</html>
