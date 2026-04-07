<section class="faq" id="faq">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">FAQ</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      Pertanyaan yang<br>
      <span class="text-accent">Sering Ditanyakan</span>
    </h2>

    <div class="faq-grid">
      <div class="faq-list" data-animate="fadeUp" data-delay="200">
        <?php
$faqs = [
  [
    "q" => "Apakah saya benar-benar bisa mulai jualan setelah workshop?",
    "a" => "Ya. Setelah workshop, kamu akan mendapatkan akses ke platform Excamobile yang memungkinkan kamu langsung mulai menawarkan unit. Selain itu, tim kami juga memberikan bimbingan sampai kamu benar-benar memahami proses penjualan di industri alat berat."
  ],
  [
    "q" => "Apakah workshop ini membantu membuka peluang dan koneksi industri?",
    "a" => "Tentu. Selain materi, kamu juga masuk ke ekosistem penjualan melalui Excamobile serta komunitas peserta dan mentor yang sudah aktif di industri ini."
  ],
  [
    "q" => "Berapa lama biasanya peserta mulai melihat hasil?",
    "a" => "Setiap peserta berbeda, namun kami menyediakan support dan konsultasi 24/7 serta pendampingan setelah workshop agar kamu bisa segera mempraktikkan ilmu dan mulai mendapatkan peluang penjualan."
  ],
  [
    "q" => "Apakah cocok untuk yang belum pernah jualan B2B atau alat berat?",
    "a" => "Sangat cocok. Materi dimulai dari product knowledge dasar, cara memahami kebutuhan buyer perusahaan, hingga strategi closing yang digunakan di industri alat berat."
  ],
  [
    "q" => "Benarkah insentif penjualan alat berat bisa puluhan juta?",
    "a" => "Ya, karena nilai transaksi di industri alat berat sangat besar. Insentif biasanya mengikuti nilai unit yang terjual, sehingga potensi komisinya jauh lebih tinggi dibanding penjualan produk retail biasa."
  ],
  [
    "q" => "Apakah harus punya background teknik atau engineering?",
    "a" => "Tidak perlu. Kamu tidak dituntut menjadi teknisi. Workshop ini fokus mengajarkan cara memahami produk dari sisi bisnis dan bagaimana mengkomunikasikannya kepada pengambil keputusan."
  ],
  [
    "q" => "Apakah ada support setelah workshop selesai?",
    "a" => "Ada. Peserta tetap mendapatkan akses konsultasi, komunitas, serta pendampingan agar bisa terus berkembang dan mulai menjalankan aktivitas penjualan secara nyata."
  ],
  [
    "q" => "Bagaimana jika saya berhalangan hadir atau merasa workshop tidak cocok?",
    "a" => "Kami menyediakan kebijakan reschedule serta garansi kepuasan. Detail mekanisme akan dijelaskan saat proses pendaftaran sehingga peserta tetap merasa aman saat bergabung."
  ],
];

        foreach ($faqs as $i => $faq): ?>
        <div class="faq-item" data-animate="fadeUp" data-delay="<?= $i * 60 ?>">
          <button class="faq-question" aria-expanded="false">
            <span><?= $faq['q'] ?></span>
            <span class="faq-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </span>
          </button>
          <div class="faq-answer">
            <p><?= $faq['a'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="faq-cta" data-animate="fadeLeft" data-delay="300">
        <div class="faq-cta__card">
          <div class="faq-cta__icon">?</div>
          <h3>Masih ada pertanyaan?</h3>
          <p>Tim kami siap menjawab pertanyaan kamu kapanpun. Chat langsung via WhatsApp!</p>
          <a href="google.com"
             target="_blank" class="btn btn--primary btn--lg">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              <path d="M12 0C5.373 0 0 5.373 0 12c0 2.125.558 4.122 1.533 5.858L.057 23.571l5.865-1.539A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 0 1-5.016-1.375l-.36-.214-3.482.913.93-3.398-.235-.375A9.818 9.818 0 0 1 2.182 12C2.182 6.577 6.577 2.182 12 2.182S21.818 6.577 21.818 12 17.423 21.818 12 21.818z"/>
            </svg>
            Chat WhatsApp
          </a>
          <a href="mailto:info@eventname.com" class="btn btn--ghost btn--lg">Email Kami</a>
        </div>
      </div>
    </div>

  </div>
</section>
