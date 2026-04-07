<section class="problem" id="problem">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">Masalah Nyata</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      Kamu Masih di Sini?<br>
      <span class="text-accent">Saatnya Berubah.</span>
    </h2>

    <div class="problem-grid" data-animate="fadeUp" data-delay="200">
      <?php
      $problems = [
        ["icon" => "fa-box-open", "title" => "Still selling low-ticket products?", "desc" => "Capek jualan produk dengan margin kecil dan persaingan ketat yang nggak ada habisnya?"],
        ["icon" => "fa-money-bill-trend-up", "title" => "Commission feels limited?", "desc" => "Komisi kamu stagnan meskipun effort sudah maksimal? Ada ceiling yang nggak bisa kamu tembus?"],
        ["icon" => "fa-chart-line", "title" => "Hard to move up in sales career?", "desc" => "Sudah bertahun-tahun di posisi yang sama? Susah naik level karena nggak punya akses ke industri yang lebih besar?"],
        ["icon" => "fa-industry", "title" => "Unsure how to enter industrial markets?", "desc" => "Mau masuk industri alat berat atau infrastruktur tapi nggak tahu harus mulai dari mana?"],
        ["icon" => "fa-handshake", "title" => "Nggak punya network di industri yang tepat?", "desc" => "Koneksimu terbatas di industri consumer, sementara proyek-proyek besar jalan tanpa kamu tahu siapa yang terlibat."],
        ["icon" => "fa-arrow-trend-up", "title" => "Skill sales kamu belum relevan?", "desc" => "Teknik jualan yang kamu pakai sekarang nggak dirancang untuk deal bernilai miliaran rupiah di sektor B2B industrial."],
    ];
      foreach ($problems as $i => $p): ?>
      <div class="problem-card" data-animate="fadeUp" data-delay="<?= $i * 80 ?>">
        <div class="problem-card__icon">
          <i class="fa-solid <?= $p['icon'] ?>"></i>
        </div>
        <div class="problem-card__content">
          <h3><?= $p['title'] ?></h3>
          <p><?= $p['desc'] ?></p>
        </div>
        <div class="problem-card__no"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Bridge line -->
    <div class="problem-bridge" data-animate="fadeUp" data-delay="500">
      <div class="bridge-line"></div>
      <p>Kalau kamu relate dengan salah satu di atas — <strong>kamu ada di tempat yang tepat.</strong></p>
      <div class="bridge-line"></div>
    </div>

  </div>
</section>
