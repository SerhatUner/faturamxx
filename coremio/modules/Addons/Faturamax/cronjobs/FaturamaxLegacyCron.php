<?php
namespace WISECP\Modules\Addons\Faturamax\CronJobs;

use WISECP\CronJobs\CronJobHandler;

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'FaturamaxLegacy.php';

class FaturamaxLegacyCron implements CronJobHandler
{
    public const TYPE = 'faturamax.legacy.cron';

    public function handle(array $payload, array $job): bool|array
    {
        $config = \Modules::Config('Addons', 'Faturamax') ?: [];
        if (empty($config['status'])) {
            return true;
        }

        $legacy = new \FaturamaxLegacy();
        $result = $legacy->cronjobs();

        if (is_array($result) && isset($result['error'])) {
            return ['status' => 'completed_with_error', 'message' => (string) $result['error']];
        }

        return true;
    }
}
