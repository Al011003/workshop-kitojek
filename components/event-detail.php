<section class="event-detail" id="event-detail">
  <div class="container">

    <div class="section-label" data-animate="fadeUp">Detail Acara</div>
    <h2 class="section-title" data-animate="fadeUp" data-delay="100">
      Semua yang Perlu<br>
      <span class="text-accent">Kamu Tahu</span>
    </h2>

    <div class="event-grid">
      <div class="event-info" data-animate="fadeUp" data-delay="100">
        <div class="event-card">
          <ul class="event-list">
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
              </div>
              <div>
                <strong>Tanggal</strong>
                <span>19 APRIL 2026</span>
              </div>
            </li>
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
              </div>
              <div>
                <strong>Waktu</strong>
                <span>10.00 – 17.00 WIB</span>
              </div>
            </li>
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                </svg>
              </div>
              <div>
                <strong>Lokasi</strong>
                <span>Fika Rooms Tangcity, Jl. Jendral Sudirman, Babakan, Tanggerang, Kota Tanggerang Banten</span>
              </div>
            </li>
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
              </div>
              <div>
                <strong>Kapasitas</strong>
                <span>Tanpa batas</span>
              </div>
            </li>
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
              </div>
              <div>
                <strong>Format</strong>
                <span>Workshop tatap muka</span>
              </div>
            </li>
            <li class="event-list__item">
              <div class="event-list__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2">
                  <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
              </div>
              <div>
                <strong>Sertifikat</strong>
                <span>Digital certificate</span>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <div class="event-visual" data-animate="fadeLeft" data-delay="200">
        <div class="event-timeline">
          <h3 class="timeline-title">Rundown Harian</h3>
          <?php
          $schedule = [
            ["time" => "08:00", "activity" => "Registrasi & Coffee Morning"],
            ["time" => "08:30", "activity" => "Sesi Pagi — Materi Inti"],
            ["time" => "12:00", "activity" => "Ishoma"],
            ["time" => "13:00", "activity" => "Sesi Siang — Workshop Praktik"],
            ["time" => "15:30", "activity" => "Coffee Break"],
            ["time" => "15:45", "activity" => "Sesi Sore — Case Study & Diskusi"],
            ["time" => "17:00", "activity" => "Wrap Up & Networking"],
          ];
          foreach ($schedule as $s): ?>
          <div class="timeline-item">
            <div class="timeline-time"><?= $s['time'] ?></div>
            <div class="timeline-dot"></div>
            <div class="timeline-activity"><?= $s['activity'] ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="event-includes">
          <h3>Sudah Termasuk:</h3>
          <ul>
            <li> Modul &amp; materi</li>
          <li> Coffee Break & Lunch </li>
          <li> Sertifikat</li>
          <li> Marchendise (T-shirt & Topi)</li>
          <li> Pendaftaran Login Marketing di Platform Excamobile</li>
          <li> Konsultasi Support 24/7</li>
          <li> Dibimbing Sampai Bisa Jualan</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>
