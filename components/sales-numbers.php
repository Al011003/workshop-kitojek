<section class="sales-numbers" id="sales-numbers">

  <!-- Green particle canvas — sits BEHIND text -->
  <canvas class="sales-numbers__canvas" id="salesCanvas"></canvas>

  <!-- Floating logos — scattered freely like Mobbin -->
  <div class="sn-logos-field" id="snLogosField" aria-hidden="true">
    <?php
    $logos = [
      ["file" => "lovol.png", "alt" => "Brand 1"],
      ["file" => "zl.png", "alt" => "Brand 2"],
      ["file" => "kt.png", "alt" => "Brand 3"],
      ["file" => "sw.png", "alt" => "Brand 4"],
      ["file" => "cat.png", "alt" => "Brand 5"],
      ["file" => "tzco.png", "alt" => "Brand 6"],
      ["file" => "hitachi.png", "alt" => "Brand 7"],
      ["file" => "hw.jpg", "alt" => "Brand 8"],
      ["file" => "hyundai.jpg", "alt" => "Brand 9"],
      ["file" => "kom.png", "alt" => "Brand 10"],
      ["file" => "kt.png", "alt" => "Brand 11"],
      ["file" => "liu.jpg", "alt" => "Brand 12"],
      ["file" => "sany.png", "alt" => "Brand 13"],
      ["file" => "xcmg.png", "alt" => "Brand 14"],
    ];
    foreach ($logos as $i => $logo): ?>
    <div class="sn-logo" data-logo-index="<?= $i ?>">
      <img src="assets/img/<?= $logo['file'] ?>" alt="<?= $logo['alt'] ?>"
           onerror="this.parentElement.classList.add('sn-logo--fallback'); this.style.display='none';">
      <span class="sn-logo__fallback-icon">⚙</span>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Main centered content — z-index above canvas, below logos -->
  <div class="sn-center">
    <p class="sn-eyebrow">How many units</p>
    <div class="sn-stats-block">
      <div class="sn-stat" data-count="1200">
        <span class="sn-num"><span class="sn-count">0</span>+</span>
        <span class="sn-label">Unit Terjual</span>
      </div>
      <div class="sn-stat" data-count="85">
        <span class="sn-num"><span class="sn-count">0</span>+</span>
        <span class="sn-label">Klien Perusahaan</span>
      </div>
      <div class="sn-stat" data-count="12">
        <span class="sn-num"><span class="sn-count">0</span></span>
        <span class="sn-label">Provinsi</span>
      </div>
    </div>
    <p class="sn-sub">Angka nyata dari transaksi yang sudah terjadi di lapangan.</p>
  </div>

</section>