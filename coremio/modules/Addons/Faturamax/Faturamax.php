<?php
namespace WISECP\Modules\Addons;

use AddonModule;
use Exception;

require_once __DIR__ . DS . 'src' . DS . 'FaturamaxLegacy.php';

class Faturamax extends AddonModule
{
    // Pin the WiseCP module identity and filesystem directory to this exact name.
    public string $_name = 'Faturamax';
    public string $version = '2.0.2';

    private function getFormalizeDay(): int
    {
        $settings = $this->config['settings'] ?? [];
        if (isset($settings['formalize_day']) && is_numeric($settings['formalize_day'])) {
            return max(0, min(30, (int) $settings['formalize_day']));
        }

        $cronFile = $this->dir . 'cronjobs.php';
        if (is_file($cronFile)) {
            $cron = include $cronFile;
            $day = $cron['tasks']['invoices-to-be-formalized']['settings']['day'] ?? 7;
            if (is_numeric($day)) {
                return max(0, min(30, (int) $day));
            }
        }

        return 7;
    }

    public function fields(): array
    {
        $s = $this->config['settings'] ?? [];

        return [
            'company_id' => ['name' => 'Faturamax Firma ID', 'type' => 'text', 'value' => $s['company_id'] ?? ''],
            'client_id' => ['name' => 'Client ID', 'type' => 'text', 'value' => $s['client_id'] ?? ''],
            'client_secret' => ['name' => 'Client Secret', 'type' => 'password', 'value' => !empty($s['client_secret']) ? '********' : ''],
            'callback_urls' => ['name' => 'Callback URL', 'type' => 'text', 'value' => $s['callback_urls'] ?? 'urn:ietf:wg:oauth:2.0:oob'],
            'username' => ['name' => 'Faturamax E-posta', 'type' => 'text', 'value' => $s['username'] ?? ''],
            'password' => ['name' => 'Faturamax Parola', 'type' => 'password', 'value' => !empty($s['password']) ? '********' : ''],
            'formalize_day' => ['name' => 'Faturayı kaç gün sonra resmileştir?', 'type' => 'text', 'value' => (string) $this->getFormalizeDay()],
            'vat_exemption_reason_code' => ['name' => 'KDV Muafiyet Kodu', 'type' => 'text', 'value' => $s['vat_exemption_reason_code'] ?? '302'],
            'vat_exemption_reason' => ['name' => 'KDV Muafiyet Açıklaması', 'type' => 'text', 'value' => $s['vat_exemption_reason'] ?? '11/1-a Hizmet İhracatı'],
        ];
    }

    public function save_fields($fields = []): array|bool
    {
        $old = $this->config['settings'] ?? [];

        foreach ([
            'company_id',
            'client_id',
            'callback_urls',
            'username',
            'vat_exemption_reason_code',
            'vat_exemption_reason',
        ] as $key) {
            $fields[$key] = trim((string) ($fields[$key] ?? ($old[$key] ?? '')));
        }

        $fields['formalize_day'] = trim((string) (
            $fields['formalize_day'] ?? ($old['formalize_day'] ?? $this->getFormalizeDay())
        ));

        foreach (['client_secret', 'password'] as $key) {
            $value = trim((string) ($fields[$key] ?? ''));
            if ($value === '********' || $value === '') {
                // Keep the current encrypted value if the masked field is unchanged.
                $fields[$key] = $old[$key] ?? '';
            } else {
                // The legacy engine uses the same crypt/system encryption key.
                $fields[$key] = $this->encode_str($value);
            }
        }

        if (!is_numeric($fields['company_id']) || (int) $fields['company_id'] < 1) {
            throw new Exception('Faturamax Firma ID zorunludur.');
        }

        if ($fields['client_id'] === '' || $fields['callback_urls'] === '' || $fields['username'] === '') {
            throw new Exception('Client ID, Callback URL ve e-posta alanları zorunludur.');
        }

        if (empty($fields['client_secret']) || empty($fields['password'])) {
            throw new Exception('Client Secret ve Faturamax parolası girilmelidir.');
        }

        if (!is_numeric($fields['formalize_day']) || (int) $fields['formalize_day'] < 0 || (int) $fields['formalize_day'] > 30) {
            throw new Exception('Resmileştirme günü 0 ile 30 arasında olmalıdır.');
        }

        $fields['company_id'] = (int) $fields['company_id'];
        $fields['formalize_day'] = (int) $fields['formalize_day'];
        $fields['valid_currencies'] = $old['valid_currencies'] ?? [147, 4, 5, 27];

        return $fields;
    }

    /**
     * AddonModule::save_settings() calls this override.
     * The legacy engine reads the same config.php; only the cron day needs mirroring.
     */
    public function save_config($data = []): bool
    {
        if (!parent::save_config($data)) {
            return false;
        }

        $day = $data['settings']['formalize_day'] ?? null;
        if (!is_numeric($day)) {
            return true;
        }

        $cronFile = $this->dir . 'cronjobs.php';
        if (!is_file($cronFile)) {
            return true;
        }

        $cron = include $cronFile;
        if (!is_array($cron) || !isset($cron['tasks']['invoices-to-be-formalized'])) {
            return true;
        }

        $cron['tasks']['invoices-to-be-formalized']['settings']['day'] = (int) $day;
        return (bool) FileManager::file_write($cronFile, Utility::array_export($cron, ['pwith' => true]));
    }

    public function enable(): bool
    {
        if (!\Config::get('options/taxation')) {
            throw new Exception('Önce WISECP fatura vergilendirme özelliğini etkinleştirin.');
        }

        $settings = $this->config['settings'] ?? [];
        foreach (['company_id', 'client_id', 'client_secret', 'username', 'password'] as $key) {
            if (empty($settings[$key])) {
                throw new Exception('Modülü etkinleştirmeden önce Faturamax bağlantı ayarlarını kaydedin.');
            }
        }

        if (empty($settings['first-active-date'])) {
            $settings['first-active-date'] = DateManager::Now('Y-m-d');
            $config = $this->config;
            $config['settings'] = $settings;
            if (!$this->save_config($config)) {
                throw new Exception('Faturamax etkinleştirme tarihi kaydedilemedi.');
            }
        }

        return true;
    }

    public function disable(): bool
    {
        $config = $this->config;
        $config['settings']['first-active-date'] = '';
        return $this->save_config($config);
    }

    public function adminArea(): array
    {
        return [
            'page_title' => 'Faturamax E-Fatura',
            'breadcrumbs' => [['link' => '', 'title' => 'Faturamax E-Fatura']],
            'content' => $this->view('index.php', [
                'enabled' => $this->isEnabled(),
                'version' => $this->version,
                'settings' => $this->config['settings'] ?? [],
            ]),
        ];
    }

    /**
     * Compatibility entry point. Invoice events use the V5 queue in hooks.php.
     */
    public function handle_formalized_invoice($invoice): array|string
    {
        if (!$this->isEnabled() || !is_array($invoice) || empty($invoice['id'])) {
            return ['status' => 'skipped'];
        }

        $legacy = new \FaturamaxLegacy();
        $result = $legacy->formalizeInvoice($invoice);

        if (is_array($result) && isset($result['error'])) {
            throw new Exception((string) $result['error']);
        }

        return is_string($result) && $result !== '' ? $result : 'successful';
    }
}
