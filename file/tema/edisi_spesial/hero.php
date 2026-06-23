<?php if ($page === ''): ?>
<?php
$namasekolah=mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='8'");
$ns=mysql_fetch_array($namasekolah);
?>
<section class="de-hero">
  <div class="de-hero-bg"></div>
  <div class="de-hero-mesh"></div>
  <div class="de-hero-noise"></div>

  <div class="container de-hero-inner">
    <div class="row align-items-center g-5">

      <!-- LEFT: Copy -->
      <div class="col-lg-6">
        <div class="gz-badge">
          <span class="gz-badge-dot"></span>
          PSB 2024/2025 Sudah Dibuka!
        </div>
        <h1 class="de-hero-title">
          Sekolah <span class="de-hero-accent-text">Keren</span>,<br>
          Masa Depan<br>
          <span class="de-hero-accent-text">Gemilang.</span>
        </h1>
        <p class="de-hero-text">
          Selamat datang di <strong style="color:#fff;font-weight:900;"><?php echo htmlspecialchars($ns['isi_pengaturan']); ?></strong> — tempatmu berkembang, berprestasi, dan menjadi yang terbaik.
        </p>
        <div class="de-hero-actions">
          <a href="?p=psb" class="de-btn-primary">
            <i class="bi bi-pencil-square"></i> Daftar PSB Online
          </a>
          <a href="?p=info&id=1" class="de-btn-outline">
            <i class="bi bi-info-circle"></i> Profil Sekolah
          </a>
        </div>

        <!-- Stats -->
        <div class="de-hero-stats">
          <div>
            <div class="de-hero-stat-num">850<span>+</span></div>
            <div class="de-hero-stat-lbl">Siswa Aktif</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.12);align-self:stretch;"></div>
          <div>
            <div class="de-hero-stat-num">65</div>
            <div class="de-hero-stat-lbl">Pengajar</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.12);align-self:stretch;"></div>
          <div>
            <div class="de-hero-stat-num">32</div>
            <div class="de-hero-stat-lbl">Kelas</div>
          </div>
          <div style="width:1px;background:rgba(255,255,255,.12);align-self:stretch;"></div>
          <div>
            <div class="de-hero-stat-num">124<span>+</span></div>
            <div class="de-hero-stat-lbl">Penghargaan</div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Bento Cards -->
      <div class="col-lg-6 d-none d-lg-block">
        <!-- Stats strip bento top -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
          <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:20px;backdrop-filter:blur(16px);">
            <div style="font-size:11px;color:rgba(34,211,238,.8);font-weight:800;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px;">E-Learning</div>
            <div style="font-size:28px;font-weight:900;color:#fff;line-height:1;">24/7</div>
            <div style="font-size:12px;color:rgba(255,255,255,.5);margin-top:4px;">Akses kapan saja</div>
            <a href="elearningku/index.php" style="display:inline-flex;align-items:center;gap:5px;margin-top:12px;background:rgba(34,211,238,.15);border:1px solid rgba(34,211,238,.25);color:#22D3EE;font-size:11px;font-weight:800;padding:5px 12px;border-radius:999px;text-decoration:none;">
              Buka <i class="bi bi-arrow-right"></i>
            </a>
          </div>
          <div style="background:linear-gradient(135deg,rgba(34,211,238,.12),rgba(129,140,248,.12));border:1px solid rgba(129,140,248,.2);border-radius:14px;padding:20px;backdrop-filter:blur(16px);">
            <div style="font-size:11px;color:rgba(129,140,248,.9);font-weight:800;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px;">Prestasi</div>
            <div style="font-size:28px;font-weight:900;color:#fff;line-height:1;">Top 3</div>
            <div style="font-size:12px;color:rgba(255,255,255,.5);margin-top:4px;">Kota Binjai 2024</div>
          </div>
        </div>

        <!-- Menu Cepat -->
        <div class="gz-bento">
          <a href="?p=berita" class="gz-bento-card">
            <div class="gz-bento-card-icon"><i class="bi bi-newspaper"></i></div>
            <span>Berita</span>
          </a>
          <a href="?p=galeri" class="gz-bento-card">
            <div class="gz-bento-card-icon"><i class="bi bi-images"></i></div>
            <span>Galeri</span>
          </a>
          <a href="?p=agenda" class="gz-bento-card">
            <div class="gz-bento-card-icon"><i class="bi bi-calendar-event"></i></div>
            <span>Agenda</span>
          </a>
          <a href="?p=pengumuman" class="gz-bento-card">
            <div class="gz-bento-card-icon"><i class="bi bi-megaphone"></i></div>
            <span>Pengumuman</span>
          </a>
        </div>

        <!-- Latest announcement pill -->
        <?php
        $peng_hero = mysql_query("SELECT judul_pengumuman FROM sh_pengumuman ORDER BY id_pengumuman DESC LIMIT 1");
        $ph = mysql_fetch_array($peng_hero);
        if ($ph):
        ?>
        <div class="gz-ann-card" style="margin-top:12px;">
          <div class="gz-ann-label">
            <i class="bi bi-megaphone-fill"></i> Pengumuman Terbaru
            <span style="margin-left:auto;background:rgba(14,165,233,.1);color:var(--electric,#0EA5E9);font-size:10px;padding:2px 8px;border-radius:99px;font-weight:800;">BARU</span>
          </div>
          <div class="gz-ann-text"><?php echo htmlspecialchars(mb_strimwidth($ph['judul_pengumuman'], 0, 75, '...')); ?></div>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <!-- Bottom wave -->
  <div style="position:relative;z-index:3;line-height:0;margin-top:auto;">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" style="width:100%;height:60px;display:block;" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,30 C240,60 480,0 720,30 C960,60 1200,0 1440,30 L1440,60 L0,60 Z" fill="#F0F7FF"/>
    </svg>
  </div>
</section>

<!-- Mini stats bar -->
<div style="background:#fff;border-bottom:1px solid rgba(14,165,233,.10);padding:0;">
  <div class="container">
    <div style="display:flex;overflow-x:auto;gap:0;scrollbar-width:none;">
      <?php
      $stats_data = [
        ['850+','Siswa Aktif','bi-people-fill'],
        ['65','Tenaga Pendidik','bi-mortarboard-fill'],
        ['32','Ruang Kelas','bi-door-open-fill'],
        ['124+','Penghargaan','bi-trophy-fill'],
        ['100%','Akreditasi A','bi-patch-check-fill'],
      ];
      foreach ($stats_data as $i => $s):
      ?>
      <div style="display:flex;align-items:center;gap:12px;padding:16px 24px;border-right:1px solid rgba(14,165,233,.08);white-space:nowrap;flex-shrink:0;<?php echo $i===0?'border-left:1px solid rgba(14,165,233,.08);':''; ?>">
        <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,rgba(14,165,233,.12),rgba(129,140,248,.12));display:flex;align-items:center;justify-content:center;">
          <i class="bi <?php echo $s[2]; ?>" style="color:var(--electric,#0EA5E9);font-size:16px;"></i>
        </div>
        <div>
          <div style="font-size:18px;font-weight:900;color:#0F172A;line-height:1;"><?php echo $s[0]; ?></div>
          <div style="font-size:10.5px;color:#64748B;text-transform:uppercase;letter-spacing:1px;font-weight:700;"><?php echo $s[1]; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php endif; ?>
