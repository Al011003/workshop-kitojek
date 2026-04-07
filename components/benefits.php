<section class="benefits" id="benefits">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">Kurikulum</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      What Will You Learn
    </h2>
    <p class="section-subtitle" data-animate="fadeUp" data-delay="200">
      5 Materi intensif dengan modul yang dirancang langsung oleh praktisi industri — bukan akademisi.
    </p>

    <!-- Day tabs -->
    <div class="curriculum-tabs" data-animate="fadeUp" data-delay="300">
      <div class="tab-nav" id="tabNav">
        <button class="tab-btn active" data-tab="0">Materi 1</button>
        <button class="tab-btn" data-tab="1">Materi 2</button>
        <button class="tab-btn" data-tab="2">Materi 3</button>
        <button class="tab-btn" data-tab="3">Materi 4</button>
        <button class="tab-btn" data-tab="4">Materi 5</button>
      </div>

      <div class="tab-panels" id="tabPanels">
        <?php
        $curriculum = [
          [
            "day" => "Materi 1",
            "theme" => "Fondasi Industri",
            "icon" => "fa-building-columns",
            "desc" => "Memahami lanskap industri alat berat dan infrastruktur Indonesia dari sudut pandang sales.",
            "topics" => [
              "Overview industri alat berat di Indonesia",
              "Pemain utama: distributor, kontraktor, pemilik proyek",
              "Siklus proyek infrastruktur dan pola pembelian",
              "Perbedaan fundamental B2B industrial vs consumer sales",
              "Mindset shift: dari sales biasa ke industrial solution seller",
            ]
          ],
          [
            "day" => "Materi 2",
            "theme" => "Product Knowledge for Sales",
            "icon" => "fa-gears",
            "desc" => "Cukup tahu untuk berbicara dengan confidence kepada buyer teknis dan decision maker.",
            "topics" => [
              "Kategori alat berat dan use case di lapangan",
              "Cara membaca spec sheet dan proposal teknis",
              "Total Cost of Ownership (TCO) sebagai tools penjualan",
              "Simulasi diskusi teknis dengan buyer",
              "Cara menjawab pertanyaan teknis tanpa background engineering",
            ]
          ],
          [
            "day" => "Materi 3",
            "theme" => "Prospecting & Pipeline",
            "icon" => "fa-crosshairs",
            "desc" => "Menemukan dan mengkualifikasi prospek yang tepat di industri yang kompetitif.",
            "topics" => [
              "Mapping ekosistem buyer alat berat",
              "Strategi cold outreach ke kontraktor dan project owner",
              "LinkedIn dan platform khusus industri untuk prospecting",
              "Kualifikasi prospek: BANT framework untuk industrial deals",
              "Membangun pipeline yang sehat dan terukur",
            ]
          ],
          [
            "day" => "Materi 4",
            "theme" => "Negosiasi & Closing",
            "icon" => "fa-handshake",
            "desc" => "Teknik negosiasi untuk deal bernilai besar dengan multiple stakeholder.",
            "topics" => [
              "Memahami struktur keputusan di perusahaan besar",
              "Multi-stakeholder selling: dari user hingga direktur",
              "Teknik presentasi proposal untuk proyek besar",
              "Negosiasi harga, terms, dan after-sales",
              "Role play: simulasi closing deal miliaran",
            ]
          ],
          [
            "day" => "Materi 5",
            "theme" => "Karier & Networking",
            "icon" => "fa-rocket",
            "desc" => "Membangun personal brand dan roadmap karier di industri alat berat.",
            "topics" => [
              "Jalur karier di industri alat berat: distributor vs user company",
              "Membangun reputasi sebagai trusted advisor",
              "Personal branding untuk industrial sales professional",
              "Sesi networking dengan praktisi industri",
              "Action plan 90 Materi setelah workshop",
            ]
          ],
        ];
        foreach ($curriculum as $i => $day): ?>
        <div class="tab-panel <?= $i === 0 ? 'active' : '' ?>" data-panel="<?= $i ?>">
          <div class="panel-header">
            <span class="panel-icon"><i class="fa-solid <?= $day['icon'] ?>"></i></span>
            <div>
              <div class="panel-day"><?= $day['day'] ?></div>
              <h3 class="panel-theme"><?= $day['theme'] ?></h3>
              <p class="panel-desc"><?= $day['desc'] ?></p>
            </div>
          </div>
          <ul class="panel-topics">
            <?php foreach ($day['topics'] as $j => $topic): ?>
            <li class="panel-topic" style="animation-delay: <?= $j * 60 ?>ms">
              <span class="topic-num"><?= str_pad($j + 1, 2, '0', STR_PAD_LEFT) ?></span>
              <span><?= $topic ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Bonus section -->
    <div class="bonus-section" data-animate="fadeUp" data-delay="200">
  <div class="bonus-label"><i class="fa-solid fa-gift"></i> BONUS EKSKLUSIF</div>
  <div class="bonus-grid">
    <div class="bonus-card">
      <i class="fa-solid fa-file-lines"></i>
      <strong>Soft File Materi & Modul</strong>
      <small>Akses selamanya, bisa dipelajari ulang kapan saja</small>
    </div>
    <div class="bonus-card">
      <i class="fa-solid fa-shirt"></i>
      <strong>Merchandise Official</strong>
      <small>Merchandise eksklusif dari excamobile</small>
    </div>
    <div class="bonus-card">
      <i class="fa-solid fa-graduation-cap"></i>
      <strong>Sertifikat Digital</strong>
      <small>Diakui oleh mitra industri</small>
    </div>
    <div class="bonus-card">
      <i class="fa-solid fa-phone"></i>
      <strong>24/7 Customer Support</strong>
      <small>Siap membantu kendala belajarmu kapan pun</small>
    </div>
  </div>
</div>
    
  </div>
</section>
