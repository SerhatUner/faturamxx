# Faturamax — WiseCP 5

WiseCP 5 eklentisinin tek modül kimliği ve ana dosya adı **Faturamax**'tır.

## Doğru modül yolu

`coremio/modules/Addons/Faturamax/Faturamax.php`

- Dizin: `Faturamax`
- Ana PHP dosyası: `Faturamax.php`
- PHP sınıfı: `WISECP\Modules\Addons\Faturamax`
- WiseCP modül kimliği: `Faturamax`

Eski V3 kaynak dosyası kökteki `Faturamax.php` adıyla bırakılmamıştır; yanlış dosyanın
yeni modül ana dosyası sanılmaması için `legacy-v3/Faturamax-v3-legacy.php` konumuna taşınmıştır.

## Kurulum

WiseCP ana dizininin altındaki `coremio/modules/Addons/` klasörüne yalnızca
`coremio/modules/Addons/Faturamax/` klasörünün içeriğini yerleştirin. GitHub arşivinin
tamamını doğrudan Addons klasörüne açmayın; arşivdeki `coremio/modules/Addons/Faturamax/`
dizinini kullanın.

İlk kurulumda:
- `config.example.php` dosyasını `config.php` olarak kopyalayın.
- `authorization.example.php` dosyasını `authorization.php` olarak kopyalayın.
- `cronjobs.example.php` dosyasını `cronjobs.php` olarak kopyalayın.

Mevcut kurulumda canlı `config.php`, `authorization.php` ve `cronjobs.php`
dosyalarını örnek dosyalarla ezmeyin.

## Güvenlik

Gerçek kimlik bilgileri depoda tutulmaz. Ancak daha önce Git geçmişine gönderilmiş
Client Secret, hesap parolası veya OAuth tokenları geçmiş commitlerde kalabilir.
Bunları yenileyin ve gerekiyorsa Git geçmişini hassas verilerden arındırın.
