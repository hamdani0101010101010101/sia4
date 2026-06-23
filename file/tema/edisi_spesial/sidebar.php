<?php
$ip      = $_SERVER['REMOTE_ADDR'];
$tanggal = date("Ymd");
$waktu   = time();
$cekstatistik = mysql_query("SELECT * FROM sh_statistik WHERE ip_addres='$ip' AND tanggal='$tanggal'");
if (mysql_num_rows($cekstatistik) == 0) {
  mysql_query("INSERT INTO sh_statistik(ip_addres,tanggal,mengunjungi,online) VALUES('$ip','$tanggal','1','$waktu')");
} else {
  mysql_query("UPDATE sh_statistik SET mengunjungi=mengunjungi+1, online='$waktu' WHERE ip_addres='$ip' AND tanggal='$tanggal'");
}
$pengunjung       = mysql_num_rows(mysql_query("SELECT * FROM sh_statistik WHERE tanggal='$tanggal' GROUP BY ip_addres"));
$totalpengunjung  = mysql_result(mysql_query("SELECT COUNT(mengunjungi) FROM sh_statistik"), 0);
$hits             = mysql_fetch_assoc(mysql_query("SELECT SUM(mengunjungi) as kunjunganhariini FROM sh_statistik WHERE tanggal='$tanggal' GROUP BY tanggal"));
$totalhits        = mysql_result(mysql_query("SELECT SUM(mengunjungi) FROM sh_statistik"), 0);
$bataswaktu       = time() - 300;
$pengunjungonline = mysql_num_rows(mysql_query("SELECT * FROM sh_statistik WHERE online > '$bataswaktu'"));
?>

<!-- E-Learning Widget -->
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-laptop-fill" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#0EA5E9,#1565C0);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Portal E-Learning
  </div>
  <?php include "file/tema/edisi_spesial/login.php"; ?>
</div>

<!-- Pengumuman Terbaru -->
<?php
$peng_sb = mysql_query("SELECT * FROM sh_pengumuman, sh_users WHERE sh_pengumuman.s_username=sh_users.s_username ORDER BY id_pengumuman DESC LIMIT 4");
if (mysql_num_rows($peng_sb) > 0):
$peng_sb = mysql_query("SELECT * FROM sh_pengumuman, sh_users WHERE sh_pengumuman.s_username=sh_users.s_username ORDER BY id_pengumuman DESC LIMIT 4");
?>
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-megaphone-fill" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#0EA5E9,#818CF8);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Pengumuman
  </div>
  <ul class="de-link-list">
  <?php while ($ps = mysql_fetch_array($peng_sb)): ?>
    <li>
      <a href="?p=pengumuman&id=<?php echo $ps['id_pengumuman']; ?>">
        <?php echo htmlspecialchars(mb_strimwidth($ps['judul_pengumuman'], 0, 55, '...')); ?>
      </a>
    </li>
  <?php endwhile; ?>
  </ul>
  <a href="?p=pengumuman" class="gz-see-all" style="display:inline-flex;margin-top:12px;">
    Lihat Semua <i class="bi bi-arrow-right"></i>
  </a>
</div>
<?php endif; ?>

<!-- Polling -->
<?php
$pertanyaan = mysql_query("SELECT * FROM sh_sidebar WHERE jenis='polling' AND status='1' AND isi2='pertanyaan'");
$tanya = mysql_fetch_array($pertanyaan);
if ($tanya):
?>
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-bar-chart-fill" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#818CF8,#0EA5E9);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Polling Sekolah
  </div>
  <p style="color:#1E293B;font-size:13.5px;font-weight:700;margin-bottom:14px;"><?php echo htmlspecialchars($tanya['nama']); ?></p>
  <form method="POST" action="kontenweb/insert_polling.php">
    <?php
    $polling = mysql_query("SELECT * FROM sh_sidebar WHERE jenis='polling' AND status='1' AND isi2!='pertanyaan'");
    while ($pol = mysql_fetch_array($polling)):
    ?>
    <label class="de-poll-option">
      <input type="radio" name="poll" value="<?php echo $pol['id_sidebar']; ?>">
      <?php echo htmlspecialchars($pol['nama']); ?>
    </label>
    <?php endwhile; ?>
    <div class="de-poll-btns">
      <button type="submit" class="de-poll-btn" style="background:linear-gradient(135deg,rgba(14,165,233,.14),rgba(129,140,248,.1));color:#0EA5E9;border-color:rgba(14,165,233,.25);">
        <i class="bi bi-check2-circle"></i> Vote
      </button>
      <button type="button" class="de-poll-btn" onclick="window.location.href='?p=polling'">
        <i class="bi bi-eye"></i> Hasil
      </button>
    </div>
  </form>
</div>
<?php endif; ?>

<!-- Statistik -->
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-graph-up-arrow" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#22D3EE,#0EA5E9);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Statistik Pengunjung
  </div>
  <div class="de-stat-row">
    <div class="de-stat-val"><?php echo number_format($totalhits ?: 0); ?></div>
    <div class="de-stat-lbl"><i class="bi bi-cursor-fill" style="color:#0EA5E9;margin-right:4px;"></i>Total Hits</div>
  </div>
  <div class="de-stat-row">
    <div class="de-stat-val"><?php echo number_format($totalpengunjung ?: 0); ?></div>
    <div class="de-stat-lbl"><i class="bi bi-people-fill" style="color:#818CF8;margin-right:4px;"></i>Total Pengunjung</div>
  </div>
  <div class="de-stat-row">
    <div class="de-stat-val"><?php echo number_format($hits['kunjunganhariini'] ?? 0); ?></div>
    <div class="de-stat-lbl"><i class="bi bi-activity" style="color:#22D3EE;margin-right:4px;"></i>Hits Hari Ini</div>
  </div>
  <div class="de-stat-row">
    <div class="de-stat-val"><?php echo number_format($pengunjung ?: 0); ?></div>
    <div class="de-stat-lbl"><i class="bi bi-person-check-fill" style="color:#0EA5E9;margin-right:4px;"></i>Pengunjung Hari Ini</div>
  </div>
  <div class="de-stat-row" style="background:rgba(34,211,238,.06);border-color:rgba(34,211,238,.15);">
    <div class="de-stat-val" style="color:#22D3EE;"><?php echo number_format($pengunjungonline ?: 0); ?></div>
    <div class="de-stat-lbl">
      <span style="display:inline-block;width:7px;height:7px;background:#22D3EE;border-radius:50%;margin-right:5px;box-shadow:0 0 6px #22D3EE;animation:gzPulse 2s infinite;"></span>
      Sedang Online
    </div>
  </div>
</div>

<!-- Tautan -->
<?php
$link = mysql_query("SELECT * FROM sh_sidebar WHERE jenis='link' AND status='1'");
if (mysql_num_rows($link) > 0):
$link = mysql_query("SELECT * FROM sh_sidebar WHERE jenis='link' AND status='1'");
?>
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-link-45deg" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#0EA5E9,#818CF8);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Tautan Berguna
  </div>
  <ul class="de-link-list">
    <?php while ($lnk = mysql_fetch_array($link)): ?>
    <li>
      <a href="http://<?php echo htmlspecialchars($lnk['isi1']); ?>" target="_blank" rel="noopener">
        <?php echo htmlspecialchars($lnk['nama']); ?>
      </a>
    </li>
    <?php endwhile; ?>
  </ul>
</div>
<?php endif; ?>

<!-- Kontak -->
<div class="de-glass">
  <div class="de-widget-title">
    <i class="bi bi-info-circle-fill" style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#0EA5E9,#1565C0);font-size:13px;color:#fff;flex-shrink:0;"></i>
    Kontak Sekolah
  </div>
  <div class="de-footer-contact-item" style="margin-bottom:12px;">
    <div class="de-footer-contact-icon" style="background:rgba(14,165,233,.1);border:1px solid rgba(14,165,233,.2);">
      <i class="bi bi-geo-alt-fill" style="color:#0EA5E9;font-size:13px;"></i>
    </div>
    <dl class="de-footer-contact-text mb-0">
      <dt style="color:#94a3b8;font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;">Alamat</dt>
      <dd style="color:#475569;font-size:13px;margin-top:2px;"><?php
        $a3 = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='12'"));
        echo htmlspecialchars($a3['isi_pengaturan']);
      ?></dd>
    </dl>
  </div>
  <div class="de-footer-contact-item" style="margin-bottom:12px;">
    <div class="de-footer-contact-icon" style="background:rgba(14,165,233,.1);border:1px solid rgba(14,165,233,.2);">
      <i class="bi bi-telephone-fill" style="color:#0EA5E9;font-size:13px;"></i>
    </div>
    <dl class="de-footer-contact-text mb-0">
      <dt style="color:#94a3b8;font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;">Telepon</dt>
      <dd style="color:#475569;font-size:13px;margin-top:2px;"><?php
        $t2 = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='9'"));
        echo htmlspecialchars($t2['isi_pengaturan']);
      ?></dd>
    </dl>
  </div>
  <div class="de-footer-contact-item">
    <div class="de-footer-contact-icon" style="background:rgba(14,165,233,.1);border:1px solid rgba(14,165,233,.2);">
      <i class="bi bi-envelope-fill" style="color:#0EA5E9;font-size:13px;"></i>
    </div>
    <dl class="de-footer-contact-text mb-0">
      <dt style="color:#94a3b8;font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;">Email</dt>
      <dd style="color:#475569;font-size:13px;margin-top:2px;">info@smpn2binjai.sch.id</dd>
    </dl>
  </div>
</div>
