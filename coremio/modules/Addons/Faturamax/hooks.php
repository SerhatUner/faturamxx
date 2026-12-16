<?php
/**
 * WiseCP 5 bridge for Faturamax.
 * API credentials and OAuth tokens are never stored in this file.
 */

Modules::Load('Addons', 'Faturamax', true);

$faturamaxConfig = Modules::Config('Addons', 'Faturamax') ?: [];

if (!empty($faturamaxConfig['status'])) {
    require_once __DIR__ . DS . 'cronjobs' . DS . 'FaturamaxFormalize.php';
    require_once __DIR__ . DS . 'cronjobs' . DS . 'FaturamaxLegacyCron.php';

    $faturamaxQueueClass = null;
    if (class_exists('CronJobQueue')) {
        $faturamaxQueueClass = 'CronJobQueue';
    } elseif (class_exists('WISECP\\CronJobs\\CronJobQueue')) {
        $faturamaxQueueClass = 'WISECP\\CronJobs\\CronJobQueue';
    }

    Hook::add('register:cronjobs', 1, function () use (&$faturamaxQueueClass) {
        if (!$faturamaxQueueClass) {
            if (class_exists('CronJobQueue')) {
                $faturamaxQueueClass = 'CronJobQueue';
            } elseif (class_exists('WISECP\\CronJobs\\CronJobQueue')) {
                $faturamaxQueueClass = 'WISECP\\CronJobs\\CronJobQueue';
            }
        }

        if (!$faturamaxQueueClass) {
            return;
        }

        $faturamaxQueueClass::register(
            \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxFormalize::TYPE,
            \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxFormalize::class
        );
        $faturamaxQueueClass::register(
            \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxLegacyCron::TYPE,
            \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxLegacyCron::class
        );

        // The old runner reads its own next-run-time and lock values.
        $faturamaxQueueClass::dispatch(
            \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxLegacyCron::TYPE,
            [],
            ['idempotency_key' => 'faturamax.legacy-cron.' . intdiv(time(), 60)]
        );
    });

    Hook::add('action:invoice.formalized', 1, function ($invoice, $userId = 0) use (&$faturamaxQueueClass) {
        if (!is_array($invoice) || empty($invoice['id'])) {
            return;
        }

        if (!$faturamaxQueueClass) {
            if (class_exists('CronJobQueue')) {
                $faturamaxQueueClass = 'CronJobQueue';
            } elseif (class_exists('WISECP\\CronJobs\\CronJobQueue')) {
                $faturamaxQueueClass = 'WISECP\\CronJobs\\CronJobQueue';
            }
        }

        if ($faturamaxQueueClass) {
            $invoiceId = (int) $invoice['id'];
            $faturamaxQueueClass::dispatch(
                \WISECP\Modules\Addons\Faturamax\CronJobs\FaturamaxFormalize::TYPE,
                ['invoice_id' => $invoiceId],
                ['idempotency_key' => 'faturamax.formalize.' . $invoiceId]
            );
            return;
        }

        // Compatibility fallback if this WISECP install does not expose CronJobQueue.
        $module = Modules::getInstance('Addons', 'Faturamax');
        if ($module) {
            $module->handle_formalized_invoice($invoice);
        }
    });
}
