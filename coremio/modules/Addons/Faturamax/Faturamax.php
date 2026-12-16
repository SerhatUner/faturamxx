<?php
namespace WISECP\\Modules\\Addons;

use AddonModule;
use Exception;
use Filter;

require_once __DIR__ . DS . 'src' . DS . 'FaturamaxLegacy.php';

class Faturamax extends AddonModule
{
    public string $version = '2.0.0';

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
            'formalize_day' => ['name' => 'Faturayı kaç gün sonra resmileştir?', 'type' => 'text', 'value' => (string)($s['formalize_day'] ?? 7)],
            'vat_exemption_reason_code' => ['name' => 'KDV Muafiyet Kodu', 'type' => 'text', 'value' => $s['vat_exemption_reason_code'] ?? '302'],
            'vat_exemption_reason' => ['name' => 'KDV Muafiyet Açıklaması', 'type' => 'text', 'value' => $s['vat_exemption_reason'] ?? '11/1-a Hizmet İhracatı'],
        ];
    }

    public function save_fields($fields = []): array|bool
    {
        $old = $this->config['settings'] ?? [];
        foreach (['company_id','client_id','callback_urls','username','formalize_day','vat_exemption_reason_code','vat_exemption_reason'] as $key) {
            $fields[$key] = trim((string)($fields[$key] ?? ($old[$key] ?? '')));
        }
        foreach (['client_secret','password'] as $key) {
            $value = (string)($fields[$key] ?? '');
            if ($value === '********' || $value === '') $fields[$key] = $old[$key] ?? '';
            else $fields[$key] = $this->encode_str($value);
        }
        if ((int)$fields['company_id'] < 1) throw new Exception('Faturamax Firma ID zorunludur.');
        if ($fields['client_id'] === '' || $fields['callback_urls'] === '' || $fields['username'] === '') {
            throw new Exception('Client ID, Callback URL ve e-posta alanları zorunludur.');
        }
        if (empty($fields['client_secret']) || empty($fields['password'])) {
            throw new Exception('Client Secret ve Faturamax parolası girilmelidir.');
        }
        if (!is_numeric($fields['formalize_day']) || (int)$fields['formalize_day'] < 0 || (int)$fields['formalize_day'] > 30) {
            throw new Exception('Resmileştirme günü 0 ile 30 arasında olmalıdır.');
        }
        $fields['company_id'] = (int)$fields['company_id'];
        $fields['formalize_day'] = (int)$fields['formalize_day'];
        $fields['valid_currencies'] = $old['valid_currencies'] ?? [147,4,5,27];
        return $fields;
    }

    public function enable(): bool
    {
        if (!\\Config::get('options/taxation')) throw new Exception('Önce WISECP fatura vergilendirme özelliğini etkinleştirin.');
        return true;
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

    public function handle_formalized_invoice($invoice): array|string
    {
        if (!$this->isEnabled()) return ['status' => 'skipped'];
        $legacy = new \\FaturamaxLegacy();
        $result = $legacy->formalizeInvoice($invoice);
        if (is_array($result) && isset($result['error'])) throw new Exception((string)$result['error']);
        return is_string($result) && $result !== '' ? $result : 'successful';
    }
}
