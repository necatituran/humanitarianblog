Production yükleme ve cache temizleme tamamlandı. Aşağıda sitenin tüm taxonomy yapısı:

---

1. Taxonomy'ler (Kayıtlı Türler)
   ┌─────────────────┬──────────────────┬──────────────┬────────┐
   │ Taxonomy │ Etiket │ Bağlı Olduğu │ Public │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ category │ Categories │ post │ Evet │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ post_tag │ Tags │ post │ Evet │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ article_type │ Article Types │ post │ Evet │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ region │ Regions │ post │ Evet │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ language │ Languages │ post, page │ Evet │
   ├─────────────────┼──────────────────┼──────────────┼────────┤
   │ submission_type │ Submission Types │ submission │ Evet │
   └─────────────────┴──────────────────┴──────────────┴────────┘

---

2. Categories (4 adet)
   ┌──────┬────────────────────────┬────────────────────────┬─────────────┐
   │ ID │ Kategori │ Slug │ Yazı Sayısı │
   ├──────┼────────────────────────┼────────────────────────┼─────────────┤
   │ 1701 │ Aid and Policy │ aid-and-policy │ 8 │
   ├──────┼────────────────────────┼────────────────────────┼─────────────┤
   │ 1703 │ Conflict │ conflict │ 5 │
   ├──────┼────────────────────────┼────────────────────────┼─────────────┤
   │ 1715 │ Stories from the Field │ stories-from-the-field │ 8 │
   ├──────┼────────────────────────┼────────────────────────┼─────────────┤
   │ 1691 │ Technical Guides │ technical-guides │ 12 │
   └──────┴────────────────────────┴────────────────────────┴─────────────┘

---


3. Tags (Sadece yazı atanmış olanlar - 129 toplam, 28 aktif)
   ┌──────┬───────────────────────────────────┬───────────────────────┬──────┐
   │ ID │ Tag │ Slug │ Yazı │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 2235 │ Aid │ aid │ 8 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 56 │ Climate │ climate │ 6 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 57 │ Conflict │ conflict │ 10 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 2248 │ Coordination │ coordination │ 7 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 2233 │ Culture │ culture │ 2 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 45 │ Emergency │ emergency │ 3 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 3615 │ Health and Nutrition in Emergency │ health-and-nutrition │ 6 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 58 │ Localization │ localization │ 4 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 3619 │ Monitoring and Evaluation │ monitoring-evaluation │ 2 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 2237 │ Nutrition │ nutrition │ 4 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 62 │ Policy │ policy │ 2 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 2227 │ Project Management Techniques │ project-management │ 2 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 98 │ Protection │ protection │ 4 │
   ├──────┼───────────────────────────────────┼───────────────────────┼──────┤
   │ 23 │ Syria │ syria │ 5 │
   └──────┴───────────────────────────────────┴───────────────────────┴──────┘
   Ayrıca 101 adet yazı atanmamış (count=0) tag var - bunların büyük kısmı:

- Ülke isimleri: Afghanistan, Bangladesh, Colombia, Gaza, Haiti, Kenya, Lebanon, Myanmar, Pakistan, Sudan, Ukraine,  
  Yemen...
- Arapça/Fransızca çeviri tag'ları (ör. aid-ar, climate-fr, conflict-ar...)
- Tematik konular: Arms Trade, Corruption, Digital Humanitarianism, War Crimes...

---

4. Article Types (2 adet)
   ┌──────┬───────────────────┬───────────────────┬──────┐
   │ ID │ Tür │ Slug │ Yazı │
   ├──────┼───────────────────┼───────────────────┼──────┤
   │ 3613 │ Featured │ featured │ 0 │
   ├──────┼───────────────────┼───────────────────┼──────┤
   │ 5 │ In-Depth Analysis │ in-depth-analysis │ 1 │
   └──────┴───────────────────┴───────────────────┴──────┘

---

5. Regions (6 adet)
   ┌─────┬─────────────┬─────────────┬──────┐
   │ ID │ Bölge │ Slug │ Yazı │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 8 │ Africa │ africa │ 0 │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 12 │ Americas │ americas │ 0 │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 10 │ Asia │ asia │ 0 │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 11 │ Europe │ europe │ 0 │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 13 │ Global │ global │ 34 │
   ├─────┼─────────────┼─────────────┼──────┤
   │ 9 │ Middle East │ middle-east │ 5 │
   └─────┴─────────────┴─────────────┴──────┘

---

6. Languages (3 adet)
   ┌──────┬──────────┬──────┬──────┐
   │ ID │ Dil │ Slug │ Yazı │
   ├──────┼──────────┼──────┼──────┤
   │ 3540 │ English │ en │ 55 │
   ├──────┼──────────┼──────┼──────┤
   │ 118 │ Français │ fr │ 43 │
   ├──────┼──────────┼──────┼──────┤
   │ 115 │ العربية │ ar │ 25 │
   └──────┴──────────┴──────┴──────┘

---

7. Submission Types (2 adet)
   ┌──────┬──────────────┬─────────┬──────┐
   │ ID │ Tür │ Slug │ Yazı │
   ├──────┼──────────────┼─────────┼──────┤
   │ 3610 │ Contact Form │ contact │ 0 │
   ├──────┼──────────────┼─────────┼──────┤
   │ 3611 │ User Message │ message │ 0 │
   └──────┴──────────────┴─────────┴──────┘

---

Dikkat çeken noktalar:

- Tag'ların çoğu (101/129) hiçbir yazıya atanmamış
- Arapça/Fransızca çeviri tag'ları ayrı slug'larla oluşturulmuş (-ar, -fr suffix'li) ama hiçbirine yazı atanmamış
- Region'ların çoğu boş, neredeyse tüm yazılar "Global" olarak işaretli
- Article Types taxonomy'si neredeyse kullanılmıyor (toplam 1 yazı)
