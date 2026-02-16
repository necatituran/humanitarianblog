npx create-video@latest humanitarian-videos
cd humanitarian-videos
npm install

```

---

## Claude Code Prompt
```

Remotion projesi: humanitarian-videos klasöründe 2 video composition oluştur.

**Görseller (public/images/ klasörüne indirilecek):**

- technical-guides.png: https://humanitarianblog.org/wp-content/uploads/2026/01/Technical-Guides-800x600.png
- conflict.png: https://humanitarianblog.org/wp-content/uploads/2026/01/Syria-conflict-banner-2-800x600.png
- aid-policy.jpg: https://humanitarianblog.org/wp-content/uploads/2025/12/featured-51-8299.jpg
- stories-field.jpg: https://humanitarianblog.org/wp-content/uploads/2025/12/featured-54-7093.jpg
- logo.png: https://humanitarianblog.org/wp-content/themes/humanitarian-theme-new/assets/images/humanitarianblog_logo.png

Önce görselleri indir, sonra composition'ları yap.

---

**Video 1: CinematicReveal.tsx (20 saniye, 30fps, 1920x1080)**

Her kategori 4 saniye sürecek, sırayla:

0-4sn: Technical Guides banner tam ekran

- Görsel yavaşça zoom in (scale 1 → 1.1)
- 1. saniyede kategori ismi "Technical Guides" fade in (beyaz, bold, alt ortada)
- Altında kısa açıklama: "Practical knowledge for the field"

4-8sn: Conflict banner (aynı efekt)

- "Conflict" + "Analysis from crisis zones"

8-12sn: Aid and Policy banner

- "Aid and Policy" + "Insights on humanitarian sector"

12-16sn: Stories from the Field banner

- "Stories from the Field" + "First-hand accounts"

16-20sn: Logo Reveal

- 4 görsel küçülüp 2x2 grid oluşturuyor (köşelerde, blur efekti ile)
- Ortada logo fade in + scale animasyonu
- Altta: "humanitarianblog.org"
- En altta tagline: "Knowledge from humanitarians to everyone"

**Stil:**

- Overlay: koyu gradient (alt kısımda text okunabilirliği için)
- Font: serif (Georgia) başlıklar için, sans-serif açıklamalar için
- Text renkleri: beyaz başlık, #b8945f (altın) tagline
- Geçişler: crossfade

---

**Video 2: SplitScreenMontage.tsx (15 saniye, 30fps, 1920x1080)**

0-6sn: Ekran 4'e bölünüyor, her çeyrek sırayla açılıyor

- Her 1.5 saniyede bir bölüm wipe efektiyle açılıyor
- Sıra: sol üst → sağ üst → sol alt → sağ alt
- Her bölümde ilgili banner + kategori ismi overlay

6-10sn: 4 bölüm yerinde, üzerlerinde hafif parallax/pulse efekti

- Her bölümün üzerinde kategori ismi görünür

10-15sn: Bölümler merkeze doğru kayarak kapanıyor

- Arkada blur efekti
- Logo ortada beliriyor (spring animasyonu)
- "HUMANITARIAN BLOG" text üstte
- "humanitarianblog.org" altta

**Stil:**

- Bölümler arası 2px beyaz çizgi
- Her bölümde koyu overlay + beyaz text
- Modern, dinamik his

---

**Root.tsx:** Her iki composition'ı da ekle.

**Not:** Görselleri staticFile() ile import et. Tüm animasyonlarda spring() veya interpolate() kullan.
