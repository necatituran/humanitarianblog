# Diğer Laptoptan Projeyi Kullanma

## 1. Projeyi İndir
```bash
git clone https://github.com/necatituran/humanitarianblog.git
cd humanitarianblog
```

## 2. Local by Flywheel Kurulumu
1. [Local by Flywheel](https://localwp.com/) indir ve kur
2. Local'i aç → "Create a new site" → "Use an existing site" yerine **yeni site oluştur**
3. Site adı: `humanitarian-blog`
4. PHP 7.4+, MySQL seç
5. Site oluşturulduktan sonra **siteyi durdur**

## 3. Tema Dosyalarını Yerleştir
Clone edilen repodan tema klasörünü Local sitesinin içine kopyala:

```bash
# Windows örnek yolu:
# Local site dizini: C:\Users\KULLANICI\Local Sites\humanitarian-blog\app\public\

# Tüm repo içeriğini public klasörüne kopyala
cp -r humanitarianblog/* "C:\Users\KULLANICI\Local Sites\humanitarian-blog\app\public\"
```

Veya doğrudan `app/public/` içine clone et:
```bash
cd "C:\Users\KULLANICI\Local Sites\humanitarian-blog\app\public"
git init
git remote add origin https://github.com/necatituran/humanitarianblog.git
git fetch origin
git checkout main
```

## 4. Local'i Başlat ve Kontrol Et
1. Local by Flywheel'de siteyi başlat
2. Tarayıcıda `humanitarian-blog.local` aç
3. Admin: `humanitarian-blog.local/wp-admin`
   - Kullanıcı: `admin`
   - Şifre: `humanitarian2025`

## 5. Tema Aktifleştir
Admin panelde: **Görünüm → Temalar → humanitarian-theme-new → Etkinleştir**

## 6. Değişiklik Yaptıktan Sonra Push
```bash
cd "C:\Users\KULLANICI\Local Sites\humanitarian-blog\app\public"
git add -A
git commit -m "açıklama yaz"
git push origin main
```

## Notlar
- Database clone'a dahil değil (her Local kurulumda kendi DB'si olur)
- `wp-content/uploads/` git'te yok, medya dosyalarını production'dan çek veya yeniden yükle
- Pluginler git'te yok, admin panelden yeniden kur
