Faturamax - WiseCP v5

KANONİK MODÜL KİMLİĞİ
---------------------
Dizin: coremio/modules/Addons/Faturamax/
Ana dosya: Faturamax.php
PHP sınıfı: WISECP\Modules\Addons\Faturamax
WiseCP $_name: Faturamax
Yapılandırma meta.name: Faturamax

KURULUM
-------
WiseCP ana dizininde coremio/modules/Addons/Faturamax/ dizini olarak konumlandırın.

İlk kurulumda:
- config.example.php dosyasını config.php olarak kopyalayın.
- authorization.example.php dosyasını authorization.php olarak kopyalayın.
- cronjobs.example.php dosyasını cronjobs.php olarak kopyalayın.

Mevcut kurulumda canlı config.php, authorization.php ve cronjobs.php dosyalarını
örnek dosyalarla ASLA ezmeyin. Canlı OAuth tokenı ve mevcut ayarlar korunmalıdır.

GÜVENLİK
--------
Gerçek config.php ve authorization.php dosyaları Git deposunda tutulmaz.
Daha önce herkese açık Git geçmişine gönderilmiş Client Secret, hesap parolası veya
OAuth tokenları eski commitlerde kalabilir. Bunları yenileyin.

WISECP 5
--------
- Eski Faturamax API/fatura motoru src/FaturamaxLegacy.php içinde korunur.
- action:invoice.formalized olayı V5 CronJobQueue üzerinden işlenir.
- Eski periyodik görevler V5 kuyruğundan tetiklenir; cronjobs.php zamanlamayı yönetir.
- Resmileştirme günü kaydedildiğinde cronjobs.php ile senkronize edilir.
- Modül kimliği, sınıf adı, dosya adı ve klasör adı Faturamax olarak sabitlenmiştir.

Sürüm: 2.0.2
