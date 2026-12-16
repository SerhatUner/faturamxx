<?php
namespace WISECP\Modules\Addons\Faturamax\CronJobs;

use WISECP\CronJobs\CronJobHandler;

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'FaturamaxLegacy.php';

class FaturamaxFormalize implements CronJobHandler
{
    public const TYPE = 'faturamax.invoice.formalize';

    public function handle(array $payload, array $job): bool|array
    {
        $invoiceId = (int) ($payload['invoice_id'] ?? 0);
        if ($invoiceId < 1) {
            return true;
        }

        $legacy = new \FaturamaxLegacy();
        $invoice = \Invoices::get($invoiceId);

        if (!$invoice || !is_array($invoice) || !empty($invoice['taxed_file'])) {
            return true;
        }

        $result = $legacy->formalizeInvoice($invoice);

        if (is_array($result) && isset($result['error'])) {
            // Legacy engine already records module-addon-error; do not endlessly replay it.
            return [
                'status' => 'completed_with_error',
                'invoice_id' => $invoiceId,
                'message' => (string) $result['error'],
            ];
        }

        return ['status' => 'success', 'invoice_id' => $invoiceId];
    }
}
