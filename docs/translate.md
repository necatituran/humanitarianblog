---

1. Amazon Polly - Voice Article

Mevcut durum: Browser'ın yerleşik Web Speech API'si kullanılıyor (tamamen ücretsiz, API key yok). Kalitesi düşük ve  
 tarayıcıya bağlı.

Amazon Polly'ye geçiş için gerekenler:

- AWS hesabı aç (zaten varsa giriş yap)
- IAM kullanıcısı oluştur - Polly erişimi olan (AmazonPollyReadOnlyAccess policy)
- Access Key + Secret Key al - IAM'den
- wp-config.php'ye ekle:
  define('AWS_POLLY_ACCESS_KEY', 'xxx');
  define('AWS_POLLY_SECRET_KEY', 'xxx');
  define('AWS_POLLY_REGION', 'eu-west-1');
- Ben PHP + JS kodunu yazacağım - Polly API'ye istek atar, MP3 döner, player'da oynatır

Ücretsiz kota: İlk 12 ay, ayda 5 milyon karakter (Standard) veya 1 milyon karakter (Neural) ücretsiz. Bir makale  
 ortalama 5-10K karakter olduğunu düşünürsek, ayda yüzlerce makale ücretsiz okunabilir.

Senin yapman gerekenler: Sadece AWS hesabı + IAM key oluştur, bana key'leri ver. Geri kalanını ben yazarım.

---

2. Çeviri Sistemi - DeepL Alternatifi

Mevcut durum: auto-translate.php ve deepl-translation.php kodları yazılmış ama:

- DeepL API key yok (verilmemiş)
- Auto-translate sonsuz döngüye girdiği için devre dışı
- Polylang yerine kendi simple-language.php sisteminiz var (taxonomy tabanlı)

Ücretsiz alternatifler:
┌──────────────────────────┬──────────────────────────────┬────────┬───────────┬────────────┐
│ Servis │ Ücretsiz Kota │ Arapça │ Fransızca │ Kalite │
├──────────────────────────┼──────────────────────────────┼────────┼───────────┼────────────┤
│ Amazon Translate │ İlk 12 ay, ayda 2M karakter │ Evet │ Evet │ Yüksek │
├──────────────────────────┼──────────────────────────────┼────────┼───────────┼────────────┤
│ Google Cloud Translation │ Ayda 500K karakter (süresiz) │ Evet │ Evet │ Çok yüksek │
├──────────────────────────┼──────────────────────────────┼────────┼───────────┼────────────┤
│ DeepL Free │ Ayda 500K karakter │ Evet │ Evet │ En yüksek │
├──────────────────────────┼──────────────────────────────┼────────┼───────────┼────────────┤
│ LibreTranslate │ Sınırsız (self-host) │ Evet │ Evet │ Orta │
└──────────────────────────┴──────────────────────────────┴────────┴───────────┴────────────┘
Tavsiyem: Zaten AWS hesabı Polly için açılacaksa, Amazon Translate de aynı hesaptan kullanılabilir. Tek hesap, tek  
 fatura, 12 ay ücretsiz. Ya da DeepL Free API key al (ücretsiz, anında) - mevcut kod zaten DeepL için yazılmış, sadece  
 key lazım.

Senin yapman gerekenler:

- Opsiyon A (en kolay): https://www.deepl.com/pro-api adresinden ücretsiz API key al. Mevcut kod hazır, sadece key'i  
  wp-config.php'ye koyarız, döngü bugını düzeltirim.
- Opsiyon B: AWS hesabından Amazon Translate aktif et, ben yeni modül yazarım.

---

3. Akademik Site İçin Geliştirme Önerileri

Sitenin mevcut yapısını (makaleler, kategoriler, yazarlar, çoklu dil) inceledim. Akademik bir makale platformu için  
 pratik ve fazla karmaşık olmayan öneriler:

Yüksek Etkili / Kolay:

- Makale içi referans/kaynak bölümü - Her makalenin sonunda standart akademik kaynak listesi (footnote zaten eklendi,  
  ama ayrı bir "References" section template'i yapılabilir)
- Okuma süresi göstergesi - Makale başında "8 min read" gibi (akademik okuyucu için faydalı)
- İlgili makaleler bölümü - Makale sonunda aynı kategorideki diğer makaleler (şu an yok)
- Arama geliştirmesi - Kategoriye, yazara, tarihe göre filtreleme

Orta Etkili:

- Newsletter/Bülten aboneliği - Ana sayfada ve makale sonlarında email toplama formu (Mailchimp entegrasyonu)
- Makale PDF indirme - Düzgün formatlı PDF (şu an sadece browser print var, gerçek PDF template yapılabilir)
- Sitemap & SEO iyileştirmeleri - Akademik arama motorlarında (Google Scholar) indekslenmek için
  schema.org/ScholarlyArticle markup

Uzun Vadeli:

- DOI benzeri kalıcı makale referans numarası - Akademik atıf için
- Makale versiyon takibi - "Güncelleme tarihi" ve değişiklik notu gösterimi
- Yazar ORCID entegrasyonu - Akademik kimlik doğrulama

Hangilerine öncelik vermek istersen söyle, hemen başlayalım.
