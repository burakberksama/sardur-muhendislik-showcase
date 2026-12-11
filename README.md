# Sardur Mühendislik — Kurumsal Site, Yönetim Paneli ve Müşteri Portalı

**Endüstriyel baca temizliği ve periyodik bakım yapan bir firma için tek Laravel kod
tabanında üç bileşenli bir uygulama.**

Firma otellerin bacalarını belirli aralıklarla temizliyor. Uygulama, dağınık kaynaklarda
tutulan operasyon kayıtlarını tek sisteme topluyor: her temizlik bir kayıt, öncesi ve
sonrası görselleri o kayda yükleniyor, müşteri tek tıkla bilgilendiriliyor ve bir
sonraki bakım tarihi otomatik hesaplanıyor.

🔗 **Canlı site:** <https://sardurmuhendislik.com>
📄 **Ayrıntılı anlatım:** <https://burakberksama.com/projeler/sardur-muhendislik>

> Bu bir vitrin deposudur: ürünün kaynak kodunun tamamı değil, mimariyi ve öne çıkan
> kararları gösteren seçilmiş dosyalar. Müşteriye ait veri, yapılandırma ve gizli
> anahtar içermez.

---

## Mimari

```mermaid
flowchart LR
    Z[Ziyaretçi] --> S["Kurumsal site<br/>Blade · Tailwind · Alpine.js"]
    A[Firma yöneticisi] --> P["Yönetim paneli<br/>Filament 4"]
    M[Otel yetkilisi] --> K["Müşteri portalı<br/>/musteri"]
    S --> DB[(MySQL)]
    P --> DB
    K --> DB
    P -- "Müşteriye Bildir" --> E[E-posta]
    E -- "Görselleri İncele" --> K
```

Üç bileşen aynı modelleri, aynı veritabanını ve aynı oturum altyapısını paylaşıyor ama
ayrı rota gruplarında yaşıyor:

| Bileşen | Kim kullanıyor | Ne yapıyor |
|---|---|---|
| Kurumsal site | Ziyaretçi | Hizmetler, referanslar, teklif formu |
| Yönetim paneli | Firma | Oteller, temizlik kayıtları, görsel/video yükleme, bakım hatırlatmaları |
| Müşteri portalı | Otel yetkilisi | Kendi otelinin temizlik geçmişi, öncesi/sonrası görselleri, toplu indirme |

## Öne çıkan kararlar

### 1. Müşteri yalnızca kendi otelini görür

Portaldaki her sorgu tek bir model kapsamından geçiyor. Liste, detay, tekli indirme,
toplu indirme ve panel sayacı aynı kuralı kullanıyor; kural bir yerde tanımlı olduğu
için bir uç noktada unutulma riski yok.

```php
// app/Models/Project.php
public function scopeForUser($query, User $user)
{
    return $query->where('hotel_id', $user->hotel_id)->whereNotNull('hotel_id');
}

// app/Http/Controllers/Musteri/ProjectController.php
$project = Project::forUser($user)->with('images')->findOrFail($id);
```

Başka otelin kaydı istendiğinde 403 değil **404** dönüyor: kaydın var olup olmadığı da
bilgi sızdırmıyor. Toplu indirme için oluşturulan ZIP dosyası herkese açık klasörde değil,
özel bir geçici klasörde ve tahmin edilemeyen bir adla oluşuyor, gönderimden sonra
siliniyor. Bu kurallar [`PortalAccessTest`](ornek-kod/tests/Feature/PortalAccessTest.php)
ile sınanıyor.

### 2. Tek tıkla müşteri bildirimi

Saha ekibi temizlikten sonra görselleri yükleyip **Müşteriye Bildir**'e basıyor. Eylem:

- Otelin yetkili kişileri arasından geçerli e-posta adresi olanları seçiyor, aynı adresi
  büyük/küçük harf farkıyla iki kez yazılmışsa tekilleştiriyor.
- Görsel yoksa ya da e-posta adresi yoksa düğme devre dışı; nedenini ipucu olarak söylüyor.
- Daha önce bildirim yapıldıysa onay penceresinde tarihiyle uyarıyor.
- Bir adrese gönderim başarısız olursa diğerlerine devam ediyor, hatayı kaydediyor ve
  hangi adreslerin kaldığını kalıcı bir uyarıyla gösteriyor.

Bkz. [`EditProject.php`](ornek-kod/app/Filament/Resources/Projects/Pages/EditProject.php)
ve [`NotifyCustomerTest`](ornek-kod/tests/Feature/NotifyCustomerTest.php).

### 3. Periyodik bakım takibi

Her temizlik kaydının bir sıklığı (gün) ve bir sonraki bakım tarihi var. Panelin ana
sayfasındaki gösterge gecikmiş, bugün, bu hafta ve bu ay yapılacak temizlikleri sayıyor.
**Temizlik Yapıldı** eylemi bir sonraki tarihi sıklığa göre yeniden hesaplıyor. Sorgular
model kapsamlarında (`overdueServices`, `dueToday`, `upcomingServices`) tanımlı.

### 4. Güvenlik başlıkları

Her yanıta tek bir ara katmandan CSP (`frame-ancestors`, `form-action`, `object-src`),
`X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` ve HTTPS üzerinde HSTS
ekleniyor; `X-Powered-By` kaldırılıyor. Bkz.
[`SecurityHeaders.php`](ornek-kod/app/Http/Middleware/SecurityHeaders.php).

## Teknolojiler

| Alan | Teknoloji |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Yönetim paneli | Filament 4 |
| Arayüz | Blade, Tailwind CSS, Alpine.js, Vite |
| Veritabanı | MySQL |
| Test | PHPUnit, Livewire test yardımcıları |

## Bu depoda ne var

```
ornek-kod/app/Models/Project.php                        erişim ve bakım kapsamları
ornek-kod/app/Http/Controllers/Musteri/                 müşteri portalı
ornek-kod/app/Filament/Resources/Projects/Pages/        "Müşteriye Bildir" eylemi
ornek-kod/app/Filament/Resources/Reminders/Tables/      "Temizlik Yapıldı" eylemi
ornek-kod/app/Filament/Widgets/                         bakım göstergesi
ornek-kod/app/Mail/ + resources/views/emails/           bildirim e-postası
ornek-kod/app/Http/Middleware/SecurityHeaders.php       güvenlik başlıkları
ornek-kod/routes/web.php                                rota grupları
ornek-kod/tests/Feature/                                portal erişimi ve bildirim testleri
```

**Ne yok:** modellerin ve Filament kaynaklarının tamamı, kimlik doğrulama ayrıntıları,
yapılandırma ve ortam dosyaları, müşteri verisi. Dosyalar tek başına çalıştırılabilir
bir proje oluşturmaz.

## Künye

Freelance proje, 2025–2026. Tasarım, geliştirme, yayına alma ve bakım: Burak Berk Şama.

[burakberksama.com](https://burakberksama.com) ·
[LinkedIn](https://www.linkedin.com/in/burakberksama/) · burakberksama@gmail.com

## Lisans

Kod inceleme amacıyla paylaşılmıştır; tüm hakları saklıdır.
