Faturamax E-Fatura - WiseCP v5 port

Kurulum yolu:
coremio/modules/Addons/Faturamax/

ÖNEMLİ:
- Bu paket temiz kimlik bilgileriyle gelir. Eski depodaki API anahtarları ve OAuth tokenları taşınmamıştır.
- Yönetim panelinden Client ID, Client Secret, Firma ID, e-posta ve parolayı yeniden girin.
- Faturamax API anahtarları daha önce herkese açık GitHub deposunda bulunduğu için eski anahtarları iptal edip yenileyin.
- Vergilendirme özelliği WISECP'de açık olmalıdır.

Uyarlama:
- Eski API/fatura işleme motoru src/FaturamaxLegacy.php içinde korunmuştur.
- Eski Hook::add('formalizeInvoice') ve CronTasks kayıtları kaldırılmıştır.
- Fatura resmileştirme olayı WISECP v5 action:invoice.formalized kancasına bağlanmıştır.
- Eski özel CronTasks akışının WISECP v5 kuyruk/cronjob sistemine taşınması ve gerçek WISECP v5 kurulumunda entegrasyon testi gereklidir.

Bu ilk port denemesidir; canlıya almadan önce test ortamında denemeden kullanmayın.
