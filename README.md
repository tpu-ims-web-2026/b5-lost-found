# B5 — Kampüs Kayıp & Buluntu Eşya Sistemi (Campus Lost & Found)

Üniversite kampüsü içinde kaybolan veya bulunan eşyaların tek merkezden ilan edilebildiği, filtrelenebildiği ve doğrulanmış teslim talepleriyle (claims) sahiplerine ulaştırılabildiği tam kapsamlı web uygulaması.

## Canlı Uygulama ve Depo Bağlantıları
- **Canlı Site (Live URL):** http://b5lostfound.ct.ws
- **GitHub Deposu:** https://github.com/tpu-ims-web-2026/b5-lost-found

## Test Hesapları
- **Yönetici (Admin):** `gozukaraismailkerem@gmail.com` / `20022006`
- **Yeni Üye Kaydı:** Sağ üstteki **Kayıt Ol** sayfasından yeni üyelik oluşturularak tüm ilan ve talep özellikleri test edilebilir.

## Özellikler ve Mimari
- **Üyelik ve Rol Yönetimi:** `password_hash` / `password_verify` ile güvenli kayıt/giriş, `member` ve `admin` yetkilendirmesi.
- **İlan Yönetimi (CRUD) & Fotoğraf Yükleme:** Kayıp/buluntu ilanı ekleme, düzenleme, silme ve JPG/PNG/WEBP formatında (maks. 1 MB) görsel yükleme.
- **Arama ve Filtreleme:** Başlık/açıklama anahtar kelimesi, kategori ve tür (`lost` / `found`) bazlı çoklu filtreleme.
- **Signature Feature (Teslim Talebi İş Akışı):** Bir eşya için gönderilen teslim taleplerinden biri ilan sahibi tarafından onaylandığında, sunucu tarafında eşyanın durumu otomatik olarak `returned` yapılır, diğer bekleyen talepler `rejected` durumuna çekilir ve eşyaya yeni talep gönderilmesi engellenir.

## Ekip Görev Dağılımı (Grup B5)
- **İsmail Kerem Gözükara:** Veritabanı şeması (`database.sql`), PDO bağlantısı (`config.php`), kimlik doğrulama (`register.php`, `login.php`, `logout.php`), yönetim paneli (`admin.php`) ve canlı sunucu kurulumu.
- **Mert Ali Şenyıldız:** İlan listeleme (`index.php`), arama/filtreleme (`search.php`), ilan ekleme/düzenleme/silme (`add-item.php`, `edit-item.php`, `delete-item.php`) ve fotoğraf yükleme doğrulaması.
- **Musab Kaba:** Ortak şablon (`header.php`, `footer.php`), saf CSS responsive tasarım (`style.css`), talep yönetimi (`item.php`, `claims.php`) ve istemci tarafı JS doğrulaması (`main.js`).