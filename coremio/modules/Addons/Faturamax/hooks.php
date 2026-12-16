<?php
Modules::Load('Addons', 'Faturamax', true);
$faturamaxConfig = Modules::Config('Addons', 'Faturamax') ?: [];

if ($faturamaxConfig['status'] ?? false) {
    Hook::add('action:invoice.formalized', 1, function ($invoice, $userId = 0) {
        $module = Modules::getInstance('Addons', 'Faturamax');
        if (!$module || !is_array($invoice)) return;
        $module->handle_formalized_invoice($invoice);
    });
}
