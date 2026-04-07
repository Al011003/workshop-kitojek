<section class="speakers" id="speakers">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">Instruktur</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      Belajar Langsung dari<br>
      <span class="text-accent">Praktisi Lapangan</span>
    </h2>
    <p class="section-subtitle" data-animate="fadeUp" data-delay="200">
      Bukan akademisi — mereka yang mengajar adalah orang yang setiap harinya ada di lapangan, closing deal alat berat nyata.
    </p>

    <div class="speakers-grid">
      <?php
      $speakers = [
        [
          "name"         => "Jeki Andrianza",
          "role"         => "CEO",
          "company"      => "PT Kitojek Distribusindo Sentosa Jaya Mandiri",
          "exp"          => "15+ Tahun",
          "bio"          => "Berpengalaman di industri alat berat dengan rekam jejak membangun tim sales dari nol hingga menghasilkan deal bernilai ratusan juta rupiah.",
          "achievements" => ["Rp 150M+ total deals closed", "100+ sales yang pernah ditraining", "Proyek nasional & internasional"],
          "photo"        => "assets/img/kitojek-2.png",
          "initial"      => "J",
        ],
        [
          "name"         => "Nama Instruktur 2",
          "role"         => "Business Development Manager",
          "company"      => "PT Nama Perusahaan 2",
          "exp"          => "12+ Tahun",
          "specialty"    => "Project & Infrastructure",
          "bio"          => "Spesialis pengembangan bisnis di sektor infrastruktur dan konstruksi. Expert dalam navigasi procurement proyek pemerintah dan swasta skala besar.",
          "achievements" => ["50+ proyek infrastruktur", "Rekanan resmi BUMN", "Speaker konferensi industri"],
          "photo"        => "",
          "initial"      => "N",
        ],
      ];
      foreach ($speakers as $i => $s): ?>
      <div class="speaker-card" data-animate="fadeUp" data-delay="<?= $i * 120 ?>">
        <div class="speaker-card__avatar">
          <?php if (!empty($s['photo'])): ?>
            <img src="<?= $s['photo'] ?>" alt="<?= $s['name'] ?>" class="avatar-photo">
          <?php else: ?>
            <div class="avatar-placeholder"><?= $s['initial'] ?></div>
          <?php endif; ?>
          <div class="speaker-card__exp"><?= $s['exp'] ?></div>
        </div>
        <div class="speaker-card__body">
          <h3 class="speaker-name"><?= $s['name'] ?></h3>
          <p class="speaker-role"><?= $s['role'] ?> · <?= $s['company'] ?></p>
          <p class="speaker-bio"><?= $s['bio'] ?></p>
          <ul class="speaker-achievements">
            <?php foreach ($s['achievements'] as $ach): ?>
            <li><span>✓</span><?= $ach ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>