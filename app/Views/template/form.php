<div id="template-app"></div>
<script id="template-data" type="application/json"><?= json_encode(['editor' => $editor, 'divisi' => $divisi, 'saveUrl' => url('template', 'simpan'), 'backUrl' => url('template'), 'csrf' => Csrf::token()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<?php $scripts = '<script src="' . e(asset('js/template.js')) . '"></script>'; ?>
