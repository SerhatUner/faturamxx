# Faturamax - WiseCP 5 port

WiseCP 5 için Faturamax e-fatura modülü uyarlaması.

Modül kimliği, PHP sınıfı, dosya adı ve klasör adı Faturamax olarak sabitlenmiştir.

Modül kaynak dizini:
coremio/modules/Addons/Faturamax/
Ana sınıf dosyası: Faturamax.php

## Güvenlik

Gerçek config.php ve authorization.php dosyaları depoda tutulmaz. İlk kurulumda modül
klasöründeki örnek dosyaları kopyalayın. Daha önce Git geçmişine gönderilmiş API anahtarları
ve OAuth tokenları, dosyalar silinse bile eski commitlerde kalabilir. Faturamax Client
Secret, hesap parolası ve OAuth oturum anahtarlarını yenileyin; gerekiyorsa Git geçmişini de
hassas veri içermeyecek şekilde temizleyin.

## WiseCP kurulumu

1. Modül klasörünü WiseCP kurulumunuza kopyalayın.
2. İlk kurulumda config.example.php dosyasını config.php, authorization.example.php
   dosyasını authorization.php olarak kopyalayın.
3. Mevcut kurulumda canlı config.php, authorization.php ve cronjobs.php dosyalarını
   örneklerle kesinlikle ezmeyin.
4. WISECP vergilendirme özelliğini etkinleştirin.
5. Modül ayarlarını kaydedip önce test ortamında uçtan uca deneyin.
