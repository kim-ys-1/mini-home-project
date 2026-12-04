<?php
// 성공·오류 안내 영역 (세션에 저장된 flash 메시지를 한 번만 출력)
$flashes = pull_flashes();
?>
<div id="toast" class="toast-area" aria-live="polite">
<?php foreach ($flashes as $f): ?>
  <div class="toast toast-<?= e($f['type']) ?>" role="status">
    <?= icon($f['type'] === 'success' ? 'check-circle' : 'alert-circle', 18) ?>
    <span><?= e($f['msg']) ?></span>
  </div>
<?php endforeach; ?>
</div>
