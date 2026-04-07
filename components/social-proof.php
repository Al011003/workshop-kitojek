<section class="social-proof" id="social-proof">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">Sudah Terbukti</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      Ratusan Sales Profesional<br>
      <span class="text-accent">Sudah Transformasi Karier</span>
    </h2>
    <p class="section-subtitle" data-animate="fadeUp" data-delay="200">
      Dari workshop sebelumnya — mereka yang hadir kini berkarier di industri alat berat &amp; infrastruktur berskala besar.
    </p>

    <!-- Photo gallery grid -->
    <div class="proof-gallery" data-animate="fadeUp" data-delay="300">
      <div class="proof-gallery__main">
        <div class="gallery-photo gallery-photo--large">
          <div class="photo-placeholder">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
              <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Foto Seminar 1</span>
          </div>
          <div class="photo-overlay">
            <span>Workshop Batch #01</span>
            <small>[Kota], [Tahun]</small>
          </div>
        </div>
      </div>
      <div class="proof-gallery__grid">
        <div class="gallery-photo">
          <div class="photo-placeholder">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
              <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Foto 2</span>
          </div>
        </div>
        <div class="gallery-photo">
          <div class="photo-placeholder">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
              <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Foto 3</span>
          </div>
        </div>
        <div class="gallery-photo">
          <div class="photo-placeholder">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
              <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Foto 4</span>
          </div>
        </div>
        <div class="gallery-photo">
          <div class="photo-placeholder">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
              <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <span>Foto 5</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Testimonial cards -->
    <div class="testimonials" data-animate="fadeUp" data-delay="200">
      <div class="testimonial-track" id="testimonialTrack">
        <?php
       $testimonials = [
  [
    "name" => "Budi Santoso",
    "role" => "Sales Executive, PT United Tractors Tbk",
    "text" => "Workshop ini ngebuka perspektif gw soal cara jual alat berat berbasis solusi, bukan sekadar produk. Setelah ikut, approach ke client jadi jauh lebih terstruktur.",
    "stars" => 5
  ],
  [
    "name" => "Rina Marlina",
    "role" => "Business Development, PT Trakindo Utama",
    "text" => "Materinya relevan banget sama real case di lapangan. Banyak strategi negotiation dan mapping kebutuhan client yang langsung bisa gw praktikkan.",
    "stars" => 5
  ],
  [
    "name" => "Andika Putra",
    "role" => "Account Manager, PT Petrosea Tbk",
    "text" => "Yang gw suka, workshop ini nggak teori doang. Banyak contoh deal nyata di industri tambang dan konstruksi yang relate sama pekerjaan gw sehari-hari.",
    "stars" => 5
  ],
  [
    "name" => "Siti Rahayu",
    "role" => "Sales Engineer, PT Waskita Karya (Persero) Tbk",
    "text" => "Sebagai orang non-sales murni, workshop ini bantu gw ngerti cara positioning alat berat sebagai solusi proyek, bukan sekadar spesifikasi teknis.",
    "stars" => 5
  ],
  [
    "name" => "Deni Firmansyah",
    "role" => "Independent Heavy Equipment Consultant",
    "text" => "Insight soal siklus pembelian alat berat dan cara bangun relasi jangka panjang dengan client itu valuable banget. Worth it buat yang mau naik level di industri ini.",
    "stars" => 5
  ],
  [
    "name" => "Arif Nugraha",
    "role" => "Freelance Project Procurement",
    "text" => "Gw bukan dari perusahaan besar, tapi materi workshop ini tetap applicable. Sekarang gw lebih pede negosiasi sama vendor dan kontraktor.",
    "stars" => 5
  ],
];
        foreach ($testimonials as $t): ?>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <?php for ($i = 0; $i < $t['stars']; $i++): ?>★<?php endfor; ?>
          </div>
          <p class="testimonial-card__text">"<?= $t['text'] ?>"</p>
          <div class="testimonial-card__author">
            <div class="author-avatar"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
            <div>
              <strong><?= $t['name'] ?></strong>
              <small><?= $t['role'] ?></small>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="testimonial-nav">
        <button class="testi-btn" id="testiPrev" aria-label="Previous">←</button>
        <div class="testi-dots" id="testiDots"></div>
        <button class="testi-btn" id="testiNext" aria-label="Next">→</button>
      </div>
    </div>

  </div>
</section>
