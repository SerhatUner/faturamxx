<?php
/** @var bool $enabled */
/** @var array $settings */
?>
<div class="alert alert-info">
    <strong>Faturamax E-Fatura v<?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></strong><br>
    <?= $enabled ? 'Modül etkin.' : 'Modül devre dışı. Ayarlardan etkinleştirebilirsiniz.' ?>
</div>
<p>Faturamax bağlantı bilgilerini ve resmileştirme süresini modülün Ayarlar bölümünden yapılandırın.</p>
<p>Firma ID: <?= htmlspecialchars((string)($settings['company_id'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></p>
