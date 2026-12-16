Faturamax - WiseCP v5 port

KURULUM
-------
Modül dizini:
coremio/modules/Addons/Faturamax/

İlk kurulumda:
- config.example.php dosyasını config.php adıyla kopyalayın.
- authorization.example.php dosyasını authorization.php adıyla kopyalayın.
- Ardından WISECP modül ayarlarından Faturamax bilgilerini kaydedin.

Mevcut kurulumda config.php, authorization.php ve cronjobs.php dosyalarını
örnek dosyalarla ASLA ezmeyin. Canlı OAuth tokenı ve mevcut ayarlar korunmalıdır.

GÜVENLİK
--------
Gerçek config.php ve authorization.php dosyaları Git deposunda tutulmaz.
Daha önce herkese açık Git geçmişine gönderilmiş Client Secret, hesap parolası veya
OAuth tokenları silme commitinden sonra da eski commitlerde kalabilir. Bunları yenileyin.
Gerekirse Git geçmişini hassas verilerden arındırın.

WISECP 5 UYARLAMASI
-------------------
- Eski Faturamax API/fatura motoru src/FaturamaxLegacy.php içinde korunur.
- action:invoice.formalized olayı V5 CronJobQueue üzerinden işlenir.
- Eski periyodik CronTasks işleri register:cronjobs üzerinden dakikalık kuyruk
  tetiklemesiyle çalıştırılır; görev zamanlarını cronjobs.php yönetir.
- Resmileştirme günü ayarı kaydedildiğinde cronjobs.php ile senkronize edilir.
- Client Secret ve parola maskeli gösterilir; boş/maskeli gönderimde şifreli mevcut
  değer korunur. Şifreleme anahtarı crypt/system olarak kalır.

Modül kimliği: Faturamax
Dosya: Faturamax.php
Klasör: coremio/modules/Addons/Faturamax/
Sürüm: WiseCP 5 uyumluluk yaması 2.0.2
