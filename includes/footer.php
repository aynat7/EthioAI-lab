<?php
$layoutScript = isset($pageKey) ? match ($pageKey) {
    'text-annotation', 'sentiment-analysis', 'named-entity' => 'assets/js/annotation.js',
    'evaluation' => 'assets/js/evaluation.js',
    'audio-transcription' => 'assets/js/transcription.js',
    default => null,
} : null;
?>
<?php if (isset($pageKey)): ?></div></div><?php endif; ?>
<script src="<?= e(asset_url('assets/js/main.js')) ?>" defer></script>
<?php if ($layoutScript): ?><script src="<?= e(asset_url($layoutScript)) ?>" defer></script><?php endif; ?>
</body>
</html>
