<footer class="de-footer">
  <div class="container position-relative" style="z-index:2;">
    <div class="row g-5">

      <!-- Brand -->
      <div class="col-lg-4 col-md-6">
        <div class="de-footer-brand-name">
          <span style="width:40px;height:40px;min-width:40px;border-radius:12px;background:linear-gradient(135deg,#0EA5E9,#1565C0);display:flex;align-items:center;justify-content:center;font-size:18px;">🏫</span>
          <?php
          $ns_footer = mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='8'");
          $nsf = mysql_fetch_array($ns_footer);
          echo htmlspecialchars($nsf['isi_pengaturan']);
          ?>
        </div>
        <p class="de-footer-desc">
          Membangun generasi bangsa yang unggul, berkarakter, dan berprestasi untuk masa depan Indonesia yang gemilang.
        </p>
        <!-- Social Pills -->
        <div style="display:flex;gap:8px;margin-top:20px;flex-wrap:wrap;">
          <?php
          $socials = [
            ['bi-facebook','#','Facebook'],
            ['bi-instagram','#','Instagram'],
            ['bi-youtube','#','YouTube'],
          ];
          foreach ($socials as $soc):
          ?>
          <a href="<?php echo $soc[1]; ?>" title="<?php echo $soc[2]; ?>"
             style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);color:rgba(255,255,255,.6);font-size:12.5px;font-weight:700;text-decoration:none;transition:all .2s;"
             onmouseover="this.style.background='rgba(14,165,233,.18)';this.style.borderColor='rgba(14,165,233,.3)';this.style.color='#22D3EE';"
             onmouseout="this.style.background='rgba(255,255,255,.07)';this.style.borderColor='rgba(255,255,255,.14)';this.style.color='rgba(255,255,255,.6)';">
            <i class="bi <?php echo $soc[0]; ?>"></i> <?php echo $soc[2]; ?>
          </a>
          <?php endforeach; ?>
        </div>

        <!-- Accreditation badge -->
        <div style="display:inline-flex;align-items:center;gap:8px;margin-top:18px;padding:8px 16px;border-radius:999px;background:rgba(163,230,53,.08);border:1px solid rgba(163,230,53,.2);">
          <i class="bi bi-patch-check-fill" style="color:#a3e635;font-size:16px;"></i>
          <span style="color:rgba(255,255,255,.75);font-size:12.5px;font-weight:800;">Akreditasi A — Terakreditasi Nasional</span>
        </div>
      </div>

      <!-- Tautan Cepat -->
      <div class="col-lg-2 col-md-6 col-6">
        <h5 class="de-footer-heading">Profil</h5>
        <ul class="de-footer-links">
          <?php
          $profil_footer = mysql_query("SELECT * FROM sh_info_sekolah WHERE posisi_menu='0' AND status_terbit='1' ORDER BY id_info ASC LIMIT 6");
          while ($pf = mysql_fetch_array($profil_footer)) {
            echo "<li><a href='?p=info&id={$pf['id_info']}'>" . htmlspecialchars($pf['nama_info']) . "</a></li>";
          }
          ?>
          <li><a href="?p=gmap">Lokasi</a></li>
        </ul>
      </div>

      <!-- Layanan -->
      <div class="col-lg-2 col-md-6 col-6">
        <h5 class="de-footer-heading">Layanan</h5>
        <ul class="de-footer-links">
          <li><a href="elearningku/index.php">E-Learning</a></li>
          <li><a href="?p=berita">Berita</a></li>
          <li><a href="?p=agenda">Agenda</a></li>
          <li><a href="?p=pengumuman">Pengumuman</a></li>
          <li><a href="?p=galeri">Galeri</a></li>
          <li><a href="?p=psb">PSB Online</a></li>
          <li><a href="?p=bukutamu">Buku Tamu</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div class="col-lg-4 col-md-6">
        <h5 class="de-footer-heading">Kontak Kami</h5>
        <?php
        $af  = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='12'"));
        $tef = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='9'"));
        ?>
        <div class="de-footer-contact-item">
          <div class="de-footer-contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <dl class="de-footer-contact-text mb-0">
            <dt>Alamat</dt>
            <dd><?php echo htmlspecialchars($af['isi_pengaturan']); ?></dd>
          </dl>
        </div>
        <div class="de-footer-contact-item">
          <div class="de-footer-contact-icon"><i class="bi bi-telephone-fill"></i></div>
          <dl class="de-footer-contact-text mb-0">
            <dt>Telepon</dt>
            <dd><?php echo htmlspecialchars($tef['isi_pengaturan']); ?></dd>
          </dl>
        </div>
        <div class="de-footer-contact-item">
          <div class="de-footer-contact-icon"><i class="bi bi-envelope-fill"></i></div>
          <dl class="de-footer-contact-text mb-0">
            <dt>Email</dt>
            <dd>info@smpn2binjai.sch.id</dd>
          </dl>
        </div>

        <!-- Map CTA -->
        <a href="?p=gmap"
           style="display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:10px 18px;border-radius:999px;background:rgba(14,165,233,.12);border:1px solid rgba(14,165,233,.25);color:#22D3EE;font-size:13px;font-weight:800;text-decoration:none;transition:all .2s;"
           onmouseover="this.style.background='rgba(14,165,233,.22)';"
           onmouseout="this.style.background='rgba(14,165,233,.12)';">
          <i class="bi bi-map-fill"></i> Lihat Lokasi di Peta
        </a>
      </div>

    </div><!-- /row -->

    <!-- Bottom bar -->
    <div class="de-footer-bottom">
      <p class="de-footer-copy mb-0">
        &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($nsf['isi_pengaturan']); ?> &mdash; Hak Cipta Dilindungi.
        Dibuat dengan <span style="color:#ef4444;">&#9829;</span> untuk pendidikan.
      </p>
      <div class="de-footer-sub">
        <a href="?p=info&id=1">Tentang</a>
        <a href="?p=bukutamu">Kontak</a>
        <a href="admin/login.php">Admin</a>
      </div>
    </div>

  </div><!-- /container -->
</footer>
