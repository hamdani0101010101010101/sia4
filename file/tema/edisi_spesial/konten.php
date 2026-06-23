<?php
switch($_GET['p']){
default:
?>

<?php
/* ===== HOME PAGE ===== */
$sambutan=mysql_query("SELECT * FROM sh_info_sekolah WHERE id_info='1'");
$sm=mysql_fetch_array($sambutan);
?>

<!-- Welcome Banner -->
<div class="bw-block">
  <div class="bw-block-head">
    <h3 class="bw-block-title"><i class="bi bi-house-heart-fill"></i> <?php echo htmlspecialchars($sm['nama_info']); ?></h3>
  </div>
  <div style="color:var(--bw-text-md);line-height:1.85;font-size:14.5px;">
    <?php echo $sm['isi_info']; ?>
  </div>
</div>

<!-- Tabs: News, Categories, Comments, Agenda -->
<div class="bw-block" style="padding-bottom:16px;">
  <ul class="tabs" style="margin-bottom:0;">
    <li><a href="#berita"><i class="bi bi-newspaper me-1"></i>Berita Terbaru</a></li>
    <li><a href="#kategori"><i class="bi bi-tag me-1"></i>Kategori</a></li>
    <li><a href="#komentar"><i class="bi bi-chat-dots me-1"></i>Komentar</a></li>
    <li><a href="#agenda"><i class="bi bi-calendar-event me-1"></i>Agenda</a></li>
  </ul>

  <div id="lebarTab">
    <!-- BERITA -->
    <div id="berita" class="tab_content">
      <?php
      $berita=mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE 
      sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND
      status_terbit='1' ORDER BY id_berita DESC LIMIT 3");
      $hitungberita=mysql_num_rows($berita);
      if($hitungberita > 0){
        while($b=mysql_fetch_array($berita)){
          $hitung_komentar = mysql_num_rows(mysql_query("SELECT * FROM sh_komentar WHERE id_berita='$b[id_berita]'"));
          $isi_b = strip_tags($b['isi_berita']);
          $isi_b = mb_strimwidth($isi_b, 0, 180, '...');
      ?>
      <div class="bw-news-card">
        <?php if ($b['gambar_kecil'] != 'no_image.jpg' && !empty($b['gambar_kecil'])): ?>
        <div class="bw-news-card-img">
          <img src="images/<?php echo htmlspecialchars($b['gambar_kecil']); ?>" alt="<?php echo htmlspecialchars($b['judul_berita']); ?>">
        </div>
        <?php endif; ?>
        <div class="bw-news-card-body">
          <a href="?p=detberita&id=<?php echo $b['id_berita']; ?>" class="bw-news-card-title"><?php echo htmlspecialchars($b['judul_berita']); ?></a>
          <div class="bw-news-meta">
            <span><i class="bi bi-calendar3 me-1"></i><?php echo $b['tanggal_posting']; ?></span>
            <span class="bw-badge"><?php echo htmlspecialchars($b['nama_kategori']); ?></span>
            <span><i class="bi bi-chat me-1"></i><?php echo $hitung_komentar; ?></span>
          </div>
          <div class="bw-news-excerpt"><?php echo $isi_b; ?></div>
          <a href="?p=detberita&id=<?php echo $b['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <?php }} else { ?>
      <div style="text-align:center;padding:32px;color:var(--bw-muted);">
        <i class="bi bi-newspaper" style="font-size:36px;display:block;margin-bottom:12px;"></i>
        Belum ada berita terbaru
      </div>
      <?php } ?>
      <a href="?p=berita" class="bw-see-all" style="display:inline-flex;margin-top:4px;"><i class="bi bi-arrow-right me-1"></i> Lihat semua berita</a>
    </div>

    <!-- KATEGORI -->
    <div id="kategori" class="tab_content">
      <?php
      $kategori_berita=mysql_query("SELECT * FROM sh_kategori ORDER BY id_kategori ASC");
      if(mysql_num_rows($kategori_berita) > 0){
        while($k=mysql_fetch_array($kategori_berita)){
          $jml_berita = mysql_num_rows(mysql_query("SELECT * FROM sh_berita WHERE status_terbit='1' AND id_kategori='$k[id_kategori]'"));
      ?>
      <a href="?p=katberita&id=<?php echo $k['id_kategori']; ?>" style="display:flex;align-items:center;justify-content:space-between;padding:11px 14px;background:var(--bw-bg);border:1.5px solid var(--bw-border);border-radius:8px;margin-bottom:8px;transition:all .2s;text-decoration:none;" onmouseover="this.style.borderColor='var(--bw-blue)';this.style.background='var(--bw-blue-bg)'" onmouseout="this.style.borderColor='var(--bw-border)';this.style.background='var(--bw-bg)'">
        <span style="font-weight:600;color:var(--bw-text);font-size:14px;"><i class="bi bi-tag-fill me-2" style="color:var(--bw-blue);"></i><?php echo htmlspecialchars($k['nama_kategori']); ?></span>
        <span style="background:var(--bw-blue);color:#fff;padding:2px 10px;border-radius:99px;font-size:12px;font-weight:700;"><?php echo $jml_berita; ?></span>
      </a>
      <?php }} else { echo '<p style="color:var(--bw-muted);">Belum ada kategori</p>'; } ?>
    </div>

    <!-- KOMENTAR -->
    <div id="komentar" class="tab_content">
      <?php
      $komentar=mysql_query("SELECT * FROM sh_komentar, sh_berita WHERE sh_komentar.id_berita=sh_berita.id_berita AND status_terima='1' AND status_terbit='1' ORDER BY id_komentar DESC LIMIT 4");
      if(mysql_num_rows($komentar) > 0){
        while($kom=mysql_fetch_array($komentar)){
      ?>
      <div class="bw-comment-item">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
          <div style="width:32px;height:32px;background:var(--bw-blue-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:var(--bw-blue);flex-shrink:0;">
            <?php echo mb_strtoupper(mb_substr($kom['nama_komentar'],0,1)); ?>
          </div>
          <div>
            <div class="bw-comment-name"><?php echo htmlspecialchars($kom['nama_komentar']); ?></div>
            <div class="bw-comment-on">pada <a href="?p=detberita&id=<?php echo $kom['id_berita']; ?>" style="color:var(--bw-blue);font-weight:600;"><?php echo htmlspecialchars(mb_strimwidth($kom['judul_berita'],0,50,'...')); ?></a> &bull; <?php echo $kom['tanggal_komentar']; ?></div>
          </div>
        </div>
        <div class="bw-comment-text">"<?php echo htmlspecialchars(mb_strimwidth($kom['isi_komentar'],0,150,'...')); ?>"</div>
      </div>
      <?php }} else { echo '<p style="color:var(--bw-muted);">Belum ada komentar</p>'; } ?>
    </div>

    <!-- AGENDA -->
    <div id="agenda" class="tab_content">
      <?php
      $agenda=mysql_query("SELECT * FROM sh_agenda ORDER BY id_agenda DESC LIMIT 4");
      if(mysql_num_rows($agenda) > 0){
        while($ag=mysql_fetch_array($agenda)){
          $tgl_parts = explode('-', $ag['tanggal_agenda']);
          $bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
          $tgl_day = isset($tgl_parts[2]) ? ltrim($tgl_parts[2],'0') : '-';
          $tgl_mon = isset($tgl_parts[1]) ? ($bln[(int)$tgl_parts[1]] ?? $tgl_parts[1]) : '';
      ?>
      <div class="bw-agenda-item">
        <div class="bw-agenda-date"><?php echo $tgl_day; ?><span><?php echo $tgl_mon; ?></span></div>
        <div>
          <div class="bw-agenda-title"><?php echo htmlspecialchars($ag['judul_agenda']); ?></div>
          <div class="bw-agenda-meta"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($ag['tempat_agenda']); ?> &bull; <?php echo htmlspecialchars($ag['keterangan_agenda']); ?></div>
        </div>
      </div>
      <?php }} else { echo '<p style="color:var(--bw-muted);">Belum ada agenda</p>'; } ?>
      <a href="?p=agenda" class="bw-see-all" style="display:inline-flex;margin-top:4px;"><i class="bi bi-arrow-right me-1"></i> Lihat semua agenda</a>
    </div>
  </div>
</div>

<!-- Gallery -->
<?php
$poto=mysql_query("SELECT * FROM sh_galeri ORDER BY id_galeri DESC LIMIT 4");
if(mysql_num_rows($poto) > 0):
?>
<div class="bw-block">
  <div class="bw-block-head">
    <h3 class="bw-block-title"><i class="bi bi-images"></i> Galeri Terbaru</h3>
    <a href="?p=galeri" class="bw-see-all"><i class="bi bi-arrow-right"></i> Lihat semua</a>
  </div>
  <div class="bw-gallery-grid">
    <?php
    $poto=mysql_query("SELECT * FROM sh_galeri ORDER BY id_galeri DESC LIMIT 4");
    while($ph=mysql_fetch_array($poto)):
    ?>
    <div class="bw-gallery-thumb">
      <a href="images/foto/galeri/<?php echo $ph['nama_galeri']; ?>" class="highslide" onclick="return hs.expand(this)">
        <img src="images/foto/galeri/<?php echo htmlspecialchars($ph['nama_galeri']); ?>" alt="Galeri">
      </a>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<?php endif; ?>

<?php break; ?>


<?php /* ===== INFO PAGE ===== */
case "info":
$id_safe = (int)$_GET['id'];
$info=mysql_query("SELECT * FROM sh_info_sekolah WHERE id_info='$id_safe'");
$r=mysql_fetch_array($info);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-info-circle me-2"></i><?php echo htmlspecialchars($r['nama_info']); ?></h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><?php echo htmlspecialchars($r['nama_info']); ?></div>
  </div>
</div>
<div id="konten">
<div id="lebar">
  <h3><?php echo htmlspecialchars($r['nama_info']); ?></h3>
  <div style="margin-top:16px;line-height:1.85;color:var(--bw-text-md);"><?php echo $r['isi_info']; ?></div>
</div>
</div>
<?php break; ?>


<?php /* ===== BERITA LIST ===== */
case "berita":
$batas = 6;
$halaman = max(1, (int)($_GET['halaman'] ?? 1));
$posisi = ($halaman - 1) * $batas;
$jmldata = mysql_num_rows(mysql_query("SELECT * FROM sh_berita WHERE status_terbit='1'"));
$jmlhal = ceil($jmldata / $batas);
$berita = mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' ORDER BY id_berita DESC LIMIT $posisi, $batas");
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-newspaper me-2"></i>Berita Sekolah</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Berita</div>
  </div>
</div>
<div id="konten">
<?php
if(mysql_num_rows($berita) > 0){
  while($r=mysql_fetch_array($berita)){
    $jml_komen = mysql_num_rows(mysql_query("SELECT * FROM sh_komentar WHERE id_berita='$r[id_berita]'"));
    $isi = mb_strimwidth(strip_tags($r['isi_berita']), 0, 220, '...');
?>
<div class="bw-news-card">
  <?php if ($r['gambar_kecil'] != 'no_image.jpg' && !empty($r['gambar_kecil'])): ?>
  <div class="bw-news-card-img" style="width:120px;min-width:120px;height:95px;">
    <img src="images/<?php echo htmlspecialchars($r['gambar_kecil']); ?>" alt="">
  </div>
  <?php endif; ?>
  <div class="bw-news-card-body">
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-news-card-title" style="font-size:16px;"><?php echo htmlspecialchars($r['judul_berita']); ?></a>
    <div class="bw-news-meta">
      <span><i class="bi bi-calendar3 me-1"></i><a href="?p=tglberita&tgl=<?php echo $r['tanggal_posting']; ?>" style="color:var(--bw-muted);"><?php echo $r['tanggal_posting']; ?></a></span>
      <span>oleh <a href="?p=userberita&user=<?php echo urlencode($r['s_username']); ?>" style="color:var(--bw-blue);font-weight:600;"><?php echo htmlspecialchars($r['nama_lengkap_users']); ?></a></span>
      <span class="bw-badge"><?php echo htmlspecialchars($r['nama_kategori']); ?></span>
      <span><i class="bi bi-chat me-1"></i><?php echo $jml_komen; ?></span>
    </div>
    <div class="bw-news-excerpt"><?php echo $isi; ?></div>
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
  </div>
</div>
<?php }} else { ?>
<div class="bw-block" style="text-align:center;padding:48px;">
  <i class="bi bi-newspaper" style="font-size:48px;color:var(--bw-border);display:block;margin-bottom:12px;"></i>
  <p style="color:var(--bw-muted);">Belum ada berita tersedia</p>
</div>
<?php } ?>

<!-- Pagination -->
<div class="hal" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;">
<?php
if($halaman > 1) echo "<a href='?p=berita&halaman=".($halaman-1)."'><i class='bi bi-chevron-left'></i> Sebelumnya</a>";
for($h=1;$h<=$jmlhal;$h++) echo "<a href='?p=berita&halaman=$h'" . ($h==$halaman?" style='background:var(--bw-blue);color:#fff;border-color:var(--bw-blue);'":"") . ">$h</a>";
if($halaman < $jmlhal) echo "<a href='?p=berita&halaman=".($halaman+1)."'>Berikutnya <i class='bi bi-chevron-right'></i></a>";
?>
</div>
</div>
<?php break; ?>


<?php /* ===== SEARCH ===== */
case "pencarian":
$cari = trim($_POST['cari'] ?? '');
$cari_safe = mysql_real_escape_string($cari);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-search me-2"></i>Hasil Pencarian</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Pencarian: "<?php echo htmlspecialchars($cari); ?>"</div>
  </div>
</div>
<div id="konten">
<?php
$pencarian = mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' AND judul_berita LIKE '%$cari_safe%' ORDER BY id_berita DESC");
$hitung = mysql_num_rows($pencarian);
if($hitung > 0){
  echo "<p style='color:var(--bw-muted);margin-bottom:16px;'>Ditemukan <strong style='color:var(--bw-blue);'>$hitung</strong> hasil untuk kata kunci \"" . htmlspecialchars($cari) . "\"</p>";
  while($r=mysql_fetch_array($pencarian)){
    $isi = mb_strimwidth(strip_tags($r['isi_berita']), 0, 200, '...');
    $jml_komen = mysql_num_rows(mysql_query("SELECT * FROM sh_komentar WHERE id_berita='$r[id_berita]'"));
?>
<div class="bw-news-card">
  <?php if ($r['gambar_kecil'] != 'no_image.jpg' && !empty($r['gambar_kecil'])): ?>
  <div class="bw-news-card-img"><img src="images/<?php echo htmlspecialchars($r['gambar_kecil']); ?>" alt=""></div>
  <?php endif; ?>
  <div class="bw-news-card-body">
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-news-card-title"><?php echo htmlspecialchars($r['judul_berita']); ?></a>
    <div class="bw-news-meta"><span class="bw-badge"><?php echo htmlspecialchars($r['nama_kategori']); ?></span><span><i class="bi bi-calendar3 me-1"></i><?php echo $r['tanggal_posting']; ?></span></div>
    <div class="bw-news-excerpt"><?php echo $isi; ?></div>
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
  </div>
</div>
<?php }} else { echo '<div class="bw-block" style="text-align:center;padding:40px;"><i class="bi bi-search" style="font-size:40px;color:var(--bw-border);display:block;margin-bottom:12px;"></i><p style="color:var(--bw-muted);">Tidak ada hasil untuk kata kunci "' . htmlspecialchars($cari) . '"</p></div>'; } ?>
</div>
<?php break; ?>


<?php /* ===== BERITA BY KATEGORI ===== */
case "katberita":
$id_kat = (int)$_GET['id'];
$nama_kategori=mysql_query("SELECT * FROM sh_kategori WHERE id_kategori='$id_kat'");
$nk=mysql_fetch_array($nama_kategori);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-tag-fill me-2"></i>Kategori: <?php echo htmlspecialchars($nk['nama_kategori']); ?></h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=berita">Berita</a><span class="bw-breadcrumb-sep">/</span><?php echo htmlspecialchars($nk['nama_kategori']); ?></div>
  </div>
</div>
<div id="konten">
<?php
$berita=mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' AND sh_berita.id_kategori='$id_kat' ORDER BY id_berita DESC");
if(mysql_num_rows($berita) > 0){ while($r=mysql_fetch_array($berita)){
  $isi = mb_strimwidth(strip_tags($r['isi_berita']), 0, 200, '...');
  $jml_komen = mysql_num_rows(mysql_query("SELECT * FROM sh_komentar WHERE id_berita='$r[id_berita]'"));
?>
<div class="bw-news-card">
  <?php if ($r['gambar_kecil'] != 'no_image.jpg' && !empty($r['gambar_kecil'])): ?>
  <div class="bw-news-card-img"><img src="images/<?php echo htmlspecialchars($r['gambar_kecil']); ?>" alt=""></div>
  <?php endif; ?>
  <div class="bw-news-card-body">
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-news-card-title"><?php echo htmlspecialchars($r['judul_berita']); ?></a>
    <div class="bw-news-meta"><span><i class="bi bi-calendar3 me-1"></i><?php echo $r['tanggal_posting']; ?></span><span><i class="bi bi-chat me-1"></i><?php echo $jml_komen; ?></span></div>
    <div class="bw-news-excerpt"><?php echo $isi; ?></div>
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
  </div>
</div>
<?php }} else { echo '<p style="color:var(--bw-muted);">Belum ada berita dalam kategori ini</p>'; } ?>
</div>
<?php break; ?>


<?php /* ===== BERITA BY USER ===== */
case "userberita":
$user_safe = mysql_real_escape_string($_GET['user']);
$nama_user=mysql_query("SELECT * FROM sh_users WHERE s_username='$user_safe'");
$nu=mysql_fetch_array($nama_user);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-fill me-2"></i>Berita oleh: <?php echo htmlspecialchars($nu['nama_lengkap_users']); ?></h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=berita">Berita</a><span class="bw-breadcrumb-sep">/</span><?php echo htmlspecialchars($nu['nama_lengkap_users']); ?></div>
  </div>
</div>
<div id="konten">
<?php
$berita=mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' AND sh_berita.s_username='$user_safe' ORDER BY id_berita DESC");
if(mysql_num_rows($berita) > 0){ while($r=mysql_fetch_array($berita)){
  $isi = mb_strimwidth(strip_tags($r['isi_berita']), 0, 200, '...');
?>
<div class="bw-news-card">
  <?php if ($r['gambar_kecil'] != 'no_image.jpg' && !empty($r['gambar_kecil'])): ?>
  <div class="bw-news-card-img"><img src="images/<?php echo htmlspecialchars($r['gambar_kecil']); ?>" alt=""></div>
  <?php endif; ?>
  <div class="bw-news-card-body">
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-news-card-title"><?php echo htmlspecialchars($r['judul_berita']); ?></a>
    <div class="bw-news-meta"><span class="bw-badge"><?php echo htmlspecialchars($r['nama_kategori']); ?></span><span><i class="bi bi-calendar3 me-1"></i><?php echo $r['tanggal_posting']; ?></span></div>
    <div class="bw-news-excerpt"><?php echo $isi; ?></div>
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
  </div>
</div>
<?php }} else { echo '<p style="color:var(--bw-muted);">Belum ada berita</p>'; } ?>
</div>
<?php break; ?>


<?php /* ===== BERITA BY TANGGAL ===== */
case "tglberita":
$tgl_safe = mysql_real_escape_string($_GET['tgl']);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-calendar3 me-2"></i>Berita Tanggal: <?php echo htmlspecialchars($tgl_safe); ?></h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=berita">Berita</a><span class="bw-breadcrumb-sep">/</span><?php echo htmlspecialchars($tgl_safe); ?></div>
  </div>
</div>
<div id="konten">
<?php
$berita=mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' AND sh_berita.tanggal_posting='$tgl_safe' ORDER BY id_berita DESC");
if(mysql_num_rows($berita) > 0){ while($r=mysql_fetch_array($berita)){
  $isi = mb_strimwidth(strip_tags($r['isi_berita']), 0, 200, '...');
?>
<div class="bw-news-card">
  <?php if ($r['gambar_kecil'] != 'no_image.jpg' && !empty($r['gambar_kecil'])): ?>
  <div class="bw-news-card-img"><img src="images/<?php echo htmlspecialchars($r['gambar_kecil']); ?>" alt=""></div>
  <?php endif; ?>
  <div class="bw-news-card-body">
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-news-card-title"><?php echo htmlspecialchars($r['judul_berita']); ?></a>
    <div class="bw-news-meta"><span class="bw-badge"><?php echo htmlspecialchars($r['nama_kategori']); ?></span></div>
    <div class="bw-news-excerpt"><?php echo $isi; ?></div>
    <a href="?p=detberita&id=<?php echo $r['id_berita']; ?>" class="bw-read-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
  </div>
</div>
<?php }} else { echo '<p style="color:var(--bw-muted);">Tidak ada berita pada tanggal ini</p>'; } ?>
</div>
<?php break; ?>


<?php /* ===== DETAIL BERITA ===== */
case "detberita":
$id_b = (int)$_GET['id'];
$pencarian=mysql_query("SELECT * FROM sh_berita, sh_kategori, sh_users WHERE sh_berita.id_kategori=sh_kategori.id_kategori AND sh_berita.s_username=sh_users.s_username AND status_terbit='1' AND id_berita='$id_b'");
$r=mysql_fetch_array($pencarian);
?>
<div class="bw-page-banner">
  <div class="container">
    <h2 style="font-size:20px;"><?php echo htmlspecialchars(mb_strimwidth($r['judul_berita'],0,70,'...')); ?></h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=berita">Berita</a><span class="bw-breadcrumb-sep">/</span>Detail</div>
  </div>
</div>
<div id="konten">
<div id="lebar">
  <h3><?php echo $r['judul_berita']; ?></h3>
  <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin:12px 0 20px;padding-bottom:16px;border-bottom:1.5px solid var(--bw-border);">
    <span style="font-size:13px;color:var(--bw-muted);display:flex;align-items:center;gap:5px;"><i class="bi bi-calendar3" style="color:var(--bw-blue);"></i><a href="?p=tglberita&tgl=<?php echo $r['tanggal_posting']; ?>" style="color:var(--bw-muted);"><?php echo $r['tanggal_posting']; ?></a></span>
    <span style="font-size:13px;color:var(--bw-muted);display:flex;align-items:center;gap:5px;"><i class="bi bi-person-fill" style="color:var(--bw-blue);"></i><a href="?p=userberita&user=<?php echo urlencode($r['s_username']); ?>" style="color:var(--bw-blue);font-weight:600;"><?php echo htmlspecialchars($r['nama_lengkap_users']); ?></a></span>
    <span class="bw-badge"><a href="?p=katberita&id=<?php echo $r['id_kategori']; ?>" style="color:inherit;"><?php echo htmlspecialchars($r['nama_kategori']); ?></a></span>
  </div>
  <div style="line-height:1.85;color:var(--bw-text-md);font-size:15px;"><?php echo $r['isi_berita']; ?></div>
</div>

<!-- Related News -->
<div class="bw-block">
  <div class="bw-block-head"><h3 class="bw-block-title"><i class="bi bi-grid-3x2-gap-fill"></i> Berita Lainnya</h3></div>
  <?php
  $beritaterkait=mysql_query("SELECT * FROM sh_berita WHERE id_berita!='$id_b' AND status_terbit='1' ORDER BY RAND() LIMIT 4");
  while($bt=mysql_fetch_array($beritaterkait)){
  ?>
  <a href="?p=detberita&id=<?php echo $bt['id_berita']; ?>" style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--bw-border);text-decoration:none;" class="related-item">
    <i class="bi bi-arrow-right-circle-fill" style="color:var(--bw-blue);flex-shrink:0;font-size:16px;"></i>
    <span style="font-size:14px;font-weight:600;color:var(--bw-text);transition:color .2s;" onmouseover="this.style.color='var(--bw-blue)'" onmouseout="this.style.color='var(--bw-text)'"><?php echo htmlspecialchars($bt['judul_berita']); ?></span>
  </a>
  <?php } ?>
</div>

<!-- Comment Form -->
<?php if($r['status_komentar'] == 1): ?>
<div class="bw-block">
  <div class="bw-block-head"><h3 class="bw-block-title"><i class="bi bi-chat-text-fill"></i> Tinggalkan Komentar</h3></div>
  <form method="POST" action="kontenweb/insert_komentar.php" id="formkomentar" name="formkomentar">
    <input type="hidden" name="id" value="<?php echo $r['id_berita']; ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Nama <span style="color:#E53935;">*</span></label>
        <input type="text" name="nama" style="width:100%;" placeholder="Nama Anda">
      </div>
      <div class="col-md-6">
        <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Email <span style="color:#E53935;">*</span> <small style="color:var(--bw-muted);font-weight:400;">(tidak dipublikasikan)</small></label>
        <input type="text" name="email" style="width:100%;" placeholder="Email Anda">
      </div>
      <div class="col-12">
        <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Komentar <span style="color:#E53935;">*</span></label>
        <textarea name="komentar" style="width:100%;min-height:110px;" placeholder="Tulis komentar Anda..."></textarea>
      </div>
      <div class="col-12">
        <img src="kontenweb/captcha.php?date=<?php echo date('YmdHis'); ?>" alt="security image" style="border-radius:6px;border:1.5px solid var(--bw-border);">
        <input type="text" name="kode" style="width:160px;margin-top:8px;display:block;" placeholder="Kode di atas">
      </div>
      <div class="col-12">
        <input type="submit" class="tombol" value="Kirim Komentar">
      </div>
    </div>
  </form>
  <?php include "form_komentar.php"; ?>
</div>
<?php endif; ?>

<!-- Comments List -->
<?php
$hitung_komentar_ini = mysql_query("SELECT * FROM sh_komentar WHERE status_terima='1' AND id_berita='$id_b'");
$jml_komentar_ini = mysql_num_rows($hitung_komentar_ini);
if($jml_komentar_ini > 0):
?>
<div class="bw-block">
  <div class="bw-block-head"><h3 class="bw-block-title"><i class="bi bi-chat-square-dots-fill"></i> <?php echo $jml_komentar_ini; ?> Komentar</h3></div>
  <?php
  $komentar=mysql_query("SELECT * FROM sh_komentar WHERE status_terima='1' AND id_berita='$id_b' ORDER BY id_komentar DESC");
  while($k=mysql_fetch_array($komentar)):
  ?>
  <div style="display:flex;gap:12px;padding:16px 0;border-bottom:1px solid var(--bw-border);">
    <div style="width:38px;height:38px;min-width:38px;background:linear-gradient(135deg,var(--bw-blue),var(--bw-blue-dk));border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;">
      <?php echo mb_strtoupper(mb_substr($k['nama_komentar'],0,1)); ?>
    </div>
    <div>
      <div style="font-weight:700;color:var(--bw-blue-dk);font-size:14px;"><?php echo htmlspecialchars($k['nama_komentar']); ?></div>
      <div style="font-size:12px;color:var(--bw-muted);margin-bottom:6px;"><?php echo $k['tanggal_komentar']; ?></div>
      <div style="font-size:14px;color:var(--bw-text-md);line-height:1.7;"><?php echo htmlspecialchars($k['isi_komentar']); ?></div>
    </div>
  </div>
  <?php endwhile; ?>
</div>
<?php endif; ?>
</div>
<?php break; ?>


<?php /* ===== AGENDA ===== */
case "agenda":
$batas = 5;
$halaman = max(1, (int)($_GET['halaman'] ?? 1));
$posisi = ($halaman - 1) * $batas;
$jmldata = mysql_num_rows(mysql_query("SELECT * FROM sh_agenda"));
$jmlhal = ceil($jmldata / $batas);
$agenda = mysql_query("SELECT * FROM sh_agenda, sh_users WHERE sh_agenda.s_username=sh_users.s_username ORDER BY id_agenda DESC LIMIT $posisi, $batas");
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-calendar-event-fill me-2"></i>Agenda Sekolah</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Agenda</div>
  </div>
</div>
<div id="konten">
<?php if(mysql_num_rows($agenda) > 0){ while($r=mysql_fetch_array($agenda)): ?>
<div class="bw-block" style="padding:20px 24px;">
  <div style="display:flex;gap:16px;align-items:flex-start;">
    <div style="min-width:56px;text-align:center;background:linear-gradient(135deg,var(--bw-blue),var(--bw-blue-dk));border-radius:10px;padding:8px 6px;color:#fff;font-weight:800;font-size:22px;line-height:1.1;flex-shrink:0;">
      <?php
        $tp = explode('-', $r['tanggal_agenda']);
        $bl = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        echo ltrim($tp[2]??'-','0');
        echo "<span style='display:block;font-size:10px;font-weight:500;opacity:.85;'>".($bl[(int)($tp[1]??0)]??'')."</span>";
      ?>
    </div>
    <div style="flex:1;">
      <h4 style="color:var(--bw-blue-dk);font-size:17px;margin-bottom:10px;"><?php echo htmlspecialchars($r['judul_agenda']); ?></h4>
      <div style="display:flex;flex-wrap:wrap;gap:14px;font-size:13px;color:var(--bw-muted);">
        <span><i class="bi bi-geo-alt-fill me-1" style="color:var(--bw-blue);"></i><?php echo htmlspecialchars($r['tempat_agenda']); ?></span>
        <span><i class="bi bi-info-circle me-1" style="color:var(--bw-blue);"></i><?php echo htmlspecialchars($r['keterangan_agenda']); ?></span>
        <span><i class="bi bi-person me-1" style="color:var(--bw-blue);"></i><?php echo htmlspecialchars($r['nama_lengkap_users']); ?></span>
      </div>
    </div>
  </div>
</div>
<?php endwhile; } else { echo '<p style="color:var(--bw-muted);">Belum ada agenda</p>'; } ?>
<div class="hal" style="display:flex;gap:8px;margin-top:4px;">
<?php
if($halaman > 1) echo "<a href='?p=agenda&halaman=".($halaman-1)."'><i class='bi bi-chevron-left'></i> Sebelumnya</a>";
if($halaman < $jmlhal) echo "<a href='?p=agenda&halaman=".($halaman+1)."'>Berikutnya <i class='bi bi-chevron-right'></i></a>";
?>
</div>
</div>
<?php break; ?>


<?php /* ===== PENGUMUMAN ===== */
case "pengumuman":
$batas = 8;
$halaman = max(1, (int)($_GET['halaman'] ?? 1));
$posisi = ($halaman - 1) * $batas;
$jmldata = mysql_num_rows(mysql_query("SELECT * FROM sh_pengumuman"));
$jmlhal = ceil($jmldata / $batas);
$pengumuman = mysql_query("SELECT * FROM sh_pengumuman, sh_users WHERE sh_pengumuman.s_username=sh_users.s_username ORDER BY id_pengumuman DESC LIMIT $posisi, $batas");
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-megaphone-fill me-2"></i>Pengumuman</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Pengumuman</div>
  </div>
</div>
<div id="konten">
<?php if(mysql_num_rows($pengumuman) > 0){ while($r=mysql_fetch_array($pengumuman)): ?>
<div class="bw-announcement">
  <h4><?php echo htmlspecialchars($r['judul_pengumuman']); ?></h4>
  <div style="line-height:1.75;color:var(--bw-text-md);margin-bottom:10px;"><?php echo $r['isi_pengumuman']; ?></div>
  <div class="bw-ann-meta">
    <i class="bi bi-calendar3 me-1"></i><?php echo $r['tanggal_pengumuman']; ?>
    &nbsp;&bull;&nbsp;
    <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($r['nama_lengkap_users']); ?>
  </div>
</div>
<?php endwhile; } else { echo '<p style="color:var(--bw-muted);">Belum ada pengumuman</p>'; } ?>
<div class="hal" style="display:flex;gap:8px;margin-top:4px;">
<?php
if($halaman > 1) echo "<a href='?p=pengumuman&halaman=".($halaman-1)."'><i class='bi bi-chevron-left'></i> Sebelumnya</a>";
if($halaman < $jmlhal) echo "<a href='?p=pengumuman&halaman=".($halaman+1)."'>Berikutnya <i class='bi bi-chevron-right'></i></a>";
?>
</div>
</div>
<?php break; ?>


<?php /* ===== GALERI ===== */
case "galeri":
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-images me-2"></i>Galeri Foto</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Galeri</div>
  </div>
</div>
<div id="konten">
<div id="lebar">
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px;">
  <?php
  $galeri=mysql_query("SELECT * FROM sh_galeri ORDER BY id_galeri DESC");
  if(mysql_num_rows($galeri) > 0){
    while($g=mysql_fetch_array($galeri)):
  ?>
  <div class="bw-gallery-thumb" style="aspect-ratio:1;">
    <a href="images/foto/galeri/<?php echo htmlspecialchars($g['nama_galeri']); ?>" class="highslide" onclick="return hs.expand(this)" title="<?php echo htmlspecialchars($g['keterangan_galeri'] ?? ''); ?>">
      <img src="images/foto/galeri/<?php echo htmlspecialchars($g['nama_galeri']); ?>" alt="Galeri">
    </a>
  </div>
  <?php endwhile; } else { echo '<p style="color:var(--bw-muted);">Belum ada foto galeri</p>'; } ?>
</div>
</div>
</div>
<?php break; ?>


<?php /* ===== GURU ===== */
case "guru":
case "gurujk":
case "gurupencarian":
$posisi_page = $_GET['p'];
$jk_filter = '';
$cari_filter = '';
if($posisi_page == 'gurujk') $jk_filter = mysql_real_escape_string($_POST['jk'] ?? '');
if($posisi_page == 'gurupencarian') $cari_filter = mysql_real_escape_string(trim($_POST['cari'] ?? ''));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-badge-fill me-2"></i>Data Guru</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Warga Sekolah<span class="bw-breadcrumb-sep">/</span>Data Guru</div>
  </div>
</div>
<div id="konten"><div id="lebar">
  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:center;">
    <form method="POST" action="?p=gurujk" style="display:flex;gap:6px;">
      <select name="jk" style="min-width:130px;" onchange="this.form.submit()">
        <option value="">Semua JK</option>
        <option value="L" <?php if(($jk_filter??'')=='L') echo 'selected'; ?>>Laki-laki</option>
        <option value="P" <?php if(($jk_filter??'')=='P') echo 'selected'; ?>>Perempuan</option>
      </select>
    </form>
    <form method="POST" action="?p=gurupencarian" style="display:flex;gap:6px;margin-left:auto;">
      <input type="text" name="cari" placeholder="Cari nama guru..." style="width:200px;" value="<?php echo htmlspecialchars($cari_filter); ?>">
      <input type="submit" class="tombol" value="Cari">
    </form>
  </div>
  <?php
  if($posisi_page == 'gurujk' && $jk_filter)
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_mapel WHERE sh_guru_staff.id_mapel=sh_mapel.id_mapel AND jenkel='$jk_filter' AND posisi='guru' ORDER BY nama_gurustaff ASC");
  elseif($posisi_page == 'gurupencarian' && $cari_filter)
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_mapel WHERE sh_guru_staff.id_mapel=sh_mapel.id_mapel AND posisi='guru' AND nama_gurustaff LIKE '%$cari_filter%' ORDER BY nama_gurustaff ASC");
  else
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_mapel WHERE sh_guru_staff.id_mapel=sh_mapel.id_mapel AND posisi='guru' ORDER BY nama_gurustaff ASC");
  
  $detaildata=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='6'"));
  ?>
  <table id="results">
    <tr><th width="40px">No</th><th>Nama Guru</th><th>JK</th><th>Mata Pelajaran</th></tr>
    <?php $no=1; if(mysql_num_rows($gurustaff) > 0){ while($r=mysql_fetch_array($gurustaff)): ?>
    <tr>
      <td><?php echo $no; ?></td>
      <td><?php if($detaildata['isi_pengaturan']>0): ?><a href="?p=detailguru&nip=<?php echo urlencode($r['nip']); ?>" style="font-weight:700;color:var(--bw-blue);"><?php echo htmlspecialchars($r['nama_gurustaff']); ?></a><?php else: ?><b><?php echo htmlspecialchars($r['nama_gurustaff']); ?></b><?php endif; ?></td>
      <td><span style="background:<?php echo $r['jenkel']=='L'?'#E3F2FD':'#FCE4EC'; ?>;color:<?php echo $r['jenkel']=='L'?'var(--bw-blue)':'#C62828'; ?>;padding:2px 10px;border-radius:99px;font-size:12px;font-weight:700;"><?php echo $r['jenkel']=='L'?'L':'P'; ?></span></td>
      <td><?php echo htmlspecialchars($r['nama_mapel']); ?></td>
    </tr>
    <?php $no++; endwhile; } else { echo "<tr><td colspan='4' style='text-align:center;color:var(--bw-muted);padding:20px;'>Data tidak ditemukan</td></tr>"; } ?>
  </table>
  <div id="pageNavPosition"></div>
  <script>var pager=new Pager('results',30);pager.init();pager.showPageNav('pager','pageNavPosition');pager.showPage(1);</script>
</div></div>
<?php break; ?>


<?php /* ===== DETAIL GURU ===== */
case "detailguru":
$nip_safe = mysql_real_escape_string($_GET['nip']);
$detaildata=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='6'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-badge-fill me-2"></i>Detail Guru</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=guru">Data Guru</a><span class="bw-breadcrumb-sep">/</span>Detail</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($detaildata['isi_pengaturan'] > 0):
$r = mysql_fetch_array(mysql_query("SELECT * FROM sh_guru_staff, sh_mapel WHERE sh_guru_staff.id_mapel=sh_mapel.id_mapel AND nip='$nip_safe'"));
?>
<div style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-start;">
  <div style="flex-shrink:0;">
    <img src="images/foto/guru/<?php echo htmlspecialchars($r['foto']??'default.jpg'); ?>" alt="Foto Guru" style="width:140px;height:160px;object-fit:cover;border-radius:10px;border:2px solid var(--bw-border);">
  </div>
  <div style="flex:1;min-width:200px;">
    <h3 style="margin-bottom:16px;"><?php echo htmlspecialchars($r['nama_gurustaff']); ?></h3>
    <table style="width:100%;">
      <tr><td style="width:160px;padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Jenis Kelamin</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Mata Pelajaran</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['nama_mapel']); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Pendidikan Terakhir</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['pendidikan_terakhir']??'-'); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Tahun Masuk</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['tahun_masuk']??'-'); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Alamat</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['alamat']??'-'); ?></td></tr>
    </table>
    <button class="tombol" style="margin-top:18px;" onclick="self.history.back()"><i class="bi bi-arrow-left me-1"></i>Kembali</button>
  </div>
</div>
<?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== STAFF ===== */
case "staff":
case "staffjk":
case "staffpencarian":
$posisi_page = $_GET['p'];
$jk_filter = '';
$cari_filter = '';
if($posisi_page == 'staffjk') $jk_filter = mysql_real_escape_string($_POST['jk'] ?? '');
if($posisi_page == 'staffpencarian') $cari_filter = mysql_real_escape_string(trim($_POST['cari'] ?? ''));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-people-fill me-2"></i>Data Staff</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Warga Sekolah<span class="bw-breadcrumb-sep">/</span>Data Staff</div>
  </div>
</div>
<div id="konten"><div id="lebar">
  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:center;">
    <form method="POST" action="?p=staffjk" style="display:flex;gap:6px;">
      <select name="jk" style="min-width:130px;" onchange="this.form.submit()">
        <option value="">Semua JK</option>
        <option value="L" <?php if(($jk_filter??'')=='L') echo 'selected'; ?>>Laki-laki</option>
        <option value="P" <?php if(($jk_filter??'')=='P') echo 'selected'; ?>>Perempuan</option>
      </select>
    </form>
    <form method="POST" action="?p=staffpencarian" style="display:flex;gap:6px;margin-left:auto;">
      <input type="text" name="cari" placeholder="Cari nama staff..." style="width:200px;" value="<?php echo htmlspecialchars($cari_filter); ?>">
      <input type="submit" class="tombol" value="Cari">
    </form>
  </div>
  <?php
  if($posisi_page == 'staffjk' && $jk_filter)
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_jabatan WHERE sh_guru_staff.id_jabatan=sh_jabatan.id_jabatan AND posisi='staff' AND jenkel='$jk_filter' ORDER BY nama_gurustaff ASC");
  elseif($posisi_page == 'staffpencarian' && $cari_filter)
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_jabatan WHERE sh_guru_staff.id_jabatan=sh_jabatan.id_jabatan AND posisi='staff' AND nama_gurustaff LIKE '%$cari_filter%' ORDER BY nama_gurustaff ASC");
  else
    $gurustaff=mysql_query("SELECT * FROM sh_guru_staff, sh_jabatan WHERE sh_guru_staff.id_jabatan=sh_jabatan.id_jabatan AND posisi='staff' ORDER BY nama_gurustaff ASC");
  $detaildata=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='6'"));
  ?>
  <table id="results">
    <tr><th width="40px">No</th><th>Nama Staff</th><th>JK</th><th>Jabatan</th></tr>
    <?php $no=1; if(mysql_num_rows($gurustaff) > 0){ while($r=mysql_fetch_array($gurustaff)): ?>
    <tr>
      <td><?php echo $no; ?></td>
      <td><?php if($detaildata['isi_pengaturan']>0): ?><a href="?p=detailstaff&nip=<?php echo urlencode($r['nip']); ?>" style="font-weight:700;color:var(--bw-blue);"><?php echo htmlspecialchars($r['nama_gurustaff']); ?></a><?php else: ?><b><?php echo htmlspecialchars($r['nama_gurustaff']); ?></b><?php endif; ?></td>
      <td><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td>
      <td><?php echo htmlspecialchars($r['nama_jabatan']); ?></td>
    </tr>
    <?php $no++; endwhile; } else { echo "<tr><td colspan='4' style='text-align:center;color:var(--bw-muted);padding:20px;'>Data tidak ditemukan</td></tr>"; } ?>
  </table>
  <div id="pageNavPosition"></div>
  <script>var pager=new Pager('results',30);pager.init();pager.showPageNav('pager','pageNavPosition');pager.showPage(1);</script>
</div></div>
<?php break; ?>


<?php /* ===== DETAIL STAFF ===== */
case "detailstaff":
$nip_safe = mysql_real_escape_string($_GET['nip']);
$detaildata=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='6'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-fill me-2"></i>Detail Staff</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=staff">Data Staff</a><span class="bw-breadcrumb-sep">/</span>Detail</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($detaildata['isi_pengaturan'] > 0):
$r = mysql_fetch_array(mysql_query("SELECT * FROM sh_guru_staff, sh_jabatan WHERE sh_guru_staff.id_jabatan=sh_jabatan.id_jabatan AND nip='$nip_safe'"));
?>
<div style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-start;">
  <div style="flex-shrink:0;">
    <img src="images/foto/guru/<?php echo htmlspecialchars($r['foto']??'default.jpg'); ?>" alt="Foto Staff" style="width:140px;height:160px;object-fit:cover;border-radius:10px;border:2px solid var(--bw-border);">
  </div>
  <div style="flex:1;min-width:200px;">
    <h3 style="margin-bottom:16px;"><?php echo htmlspecialchars($r['nama_gurustaff']); ?></h3>
    <table style="width:100%;">
      <tr><td style="width:160px;padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Jabatan</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['nama_jabatan']); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Jenis Kelamin</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Pendidikan Terakhir</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['pendidikan_terakhir']??'-'); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Tahun Masuk</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['tahun_masuk']??'-'); ?></td></tr>
      <tr><td style="padding:8px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Alamat</td><td style="padding:8px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['alamat']??'-'); ?></td></tr>
    </table>
    <button class="tombol" style="margin-top:18px;" onclick="self.history.back()"><i class="bi bi-arrow-left me-1"></i>Kembali</button>
  </div>
</div>
<?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== SISWA ===== */
case "siswa":
case "siswajk":
case "siswakelas":
case "siswapencarian":
$posisi_page = $_GET['p'];
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-mortarboard-fill me-2"></i>Data Siswa</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Warga Sekolah<span class="bw-breadcrumb-sep">/</span>Data Siswa</div>
  </div>
</div>
<div id="konten"><div id="lebar">
  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:center;">
    <form method="POST" action="?p=siswajk" style="display:flex;gap:6px;">
      <select name="jk" style="min-width:130px;" onchange="this.form.submit()">
        <option value="">Semua JK</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
    </form>
    <form method="POST" action="?p=siswakelas" style="display:flex;gap:6px;">
      <select name="kelas" style="min-width:100px;" onchange="this.form.submit()">
        <option value="">Semua Kelas</option>
        <?php $kelas=mysql_query("SELECT * FROM sh_kelas ORDER BY kelas ASC"); while($k=mysql_fetch_array($kelas)): ?>
        <option value="<?php echo $k['id_kelas']; ?>"><?php echo htmlspecialchars($k['kelas']); ?></option>
        <?php endwhile; ?>
      </select>
    </form>
    <form method="POST" action="?p=siswapencarian" style="display:flex;gap:6px;margin-left:auto;">
      <input type="text" name="cari" placeholder="Cari nama siswa..." style="width:200px;">
      <input type="submit" class="tombol" value="Cari">
    </form>
  </div>
  <?php
  $jk_s = mysql_real_escape_string($_POST['jk'] ?? '');
  $kelas_s = mysql_real_escape_string($_POST['kelas'] ?? '');
  $cari_s = mysql_real_escape_string(trim($_POST['cari'] ?? ''));
  $detaildata = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='4'"));

  if($posisi_page=='siswajk' && $jk_s)
    $siswa=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='1' AND jenkel='$jk_s' ORDER BY nama_siswa ASC");
  elseif($posisi_page=='siswakelas' && $kelas_s)
    $siswa=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='1' AND id_kelas='$kelas_s' ORDER BY nama_siswa ASC");
  elseif($posisi_page=='siswapencarian' && $cari_s)
    $siswa=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='1' AND nama_siswa LIKE '%$cari_s%' ORDER BY nama_siswa ASC");
  else
    $siswa=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='1' ORDER BY nama_siswa ASC");
  ?>
  <table id="results">
    <tr><th width="40px">No</th><th>Nama Siswa</th><th>JK</th><th>Kelas</th></tr>
    <?php $no=1; if(mysql_num_rows($siswa) > 0){ while($r=mysql_fetch_array($siswa)):
      $kls = mysql_fetch_array(mysql_query("SELECT * FROM sh_kelas WHERE id_kelas='$r[id_kelas]'"));
    ?>
    <tr>
      <td><?php echo $no; ?></td>
      <td><?php if($detaildata['isi_pengaturan']>0): ?><a href="?p=detailsiswa&id=<?php echo $r['id_siswa']; ?>" style="font-weight:700;color:var(--bw-blue);"><?php echo htmlspecialchars($r['nama_siswa']); ?></a><?php else: ?><b><?php echo htmlspecialchars($r['nama_siswa']); ?></b><?php endif; ?></td>
      <td><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td>
      <td><?php echo htmlspecialchars($kls['kelas']??'-'); ?></td>
    </tr>
    <?php $no++; endwhile; } else { echo "<tr><td colspan='4' style='text-align:center;color:var(--bw-muted);padding:20px;'>Data tidak ditemukan</td></tr>"; } ?>
  </table>
  <div id="pageNavPosition"></div>
  <script>var pager=new Pager('results',30);pager.init();pager.showPageNav('pager','pageNavPosition');pager.showPage(1);</script>
</div></div>
<?php break; ?>


<?php /* ===== DETAIL SISWA ===== */
case "detailsiswa":
$id_s = (int)$_GET['id'];
$detaildata = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='4'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-fill me-2"></i>Detail Siswa</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=siswa">Data Siswa</a><span class="bw-breadcrumb-sep">/</span>Detail</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($detaildata['isi_pengaturan'] > 0):
$r = mysql_fetch_array(mysql_query("SELECT * FROM sh_siswa WHERE id_siswa='$id_s'"));
$kls = mysql_fetch_array(mysql_query("SELECT * FROM sh_kelas WHERE id_kelas='$r[id_kelas]'"));
?>
<h3 style="margin-bottom:20px;"><?php echo htmlspecialchars($r['nama_siswa']); ?></h3>
<table style="width:100%;">
  <tr><td style="width:160px;padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Jenis Kelamin</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Kelas</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($kls['kelas']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Tempat, Tgl Lahir</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['tempat_lahir']??'-'); ?>, <?php echo htmlspecialchars($r['tanggal_lahir']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Alamat</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['alamat']??'-'); ?></td></tr>
</table>
<button class="tombol" style="margin-top:18px;" onclick="self.history.back()"><i class="bi bi-arrow-left me-1"></i>Kembali</button>
<?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== ALUMNI ===== */
case "alumni":
case "alumnijk":
case "alumnipencarian":
$posisi_page = $_GET['p'];
$jk_al = mysql_real_escape_string($_POST['jk'] ?? '');
$cari_al = mysql_real_escape_string(trim($_POST['cari'] ?? ''));
$detaildata = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='5'"));
$formalumni = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='7'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-award-fill me-2"></i>Data Alumni</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Warga Sekolah<span class="bw-breadcrumb-sep">/</span>Data Alumni</div>
  </div>
</div>
<div id="konten"><div id="lebar">
  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:center;">
    <form method="POST" action="?p=alumnijk" style="display:flex;gap:6px;">
      <select name="jk" style="min-width:130px;" onchange="this.form.submit()">
        <option value="">Semua JK</option>
        <option value="L" <?php if($jk_al=='L') echo 'selected'; ?>>Laki-laki</option>
        <option value="P" <?php if($jk_al=='P') echo 'selected'; ?>>Perempuan</option>
      </select>
    </form>
    <form method="POST" action="?p=alumnipencarian" style="display:flex;gap:6px;margin-left:auto;">
      <input type="text" name="cari" placeholder="Cari nama alumni..." style="width:200px;" value="<?php echo htmlspecialchars($cari_al); ?>">
      <input type="submit" class="tombol" value="Cari">
    </form>
  </div>
  <?php
  if($posisi_page=='alumnijk' && $jk_al)
    $alumni=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='0' AND jenkel='$jk_al' ORDER BY nama_siswa ASC");
  elseif($posisi_page=='alumnipencarian' && $cari_al)
    $alumni=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='0' AND nama_siswa LIKE '%$cari_al%' ORDER BY nama_siswa ASC");
  else
    $alumni=mysql_query("SELECT * FROM sh_siswa WHERE status_siswa='0' ORDER BY nama_siswa ASC");
  ?>
  <table id="results">
    <tr><th width="40px">No</th><th>Nama Alumni</th><th>JK</th><th>Tahun Lulus</th></tr>
    <?php $no=1; if(mysql_num_rows($alumni) > 0){ while($r=mysql_fetch_array($alumni)): ?>
    <tr>
      <td><?php echo $no; ?></td>
      <td><?php if($detaildata['isi_pengaturan']>0): ?><a href="?p=detailalumni&id=<?php echo $r['id_siswa']; ?>" style="font-weight:700;color:var(--bw-blue);"><?php echo htmlspecialchars($r['nama_siswa']); ?></a><?php else: ?><b><?php echo htmlspecialchars($r['nama_siswa']); ?></b><?php endif; ?></td>
      <td><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td>
      <td><?php echo htmlspecialchars($r['tahun_lulus']??'-'); ?></td>
    </tr>
    <?php $no++; endwhile; } else { echo "<tr><td colspan='4' style='text-align:center;color:var(--bw-muted);padding:20px;'>Data tidak ditemukan</td></tr>"; } ?>
  </table>
  <div id="pageNavPosition"></div>
  <script>var pager=new Pager('results',30);pager.init();pager.showPageNav('pager','pageNavPosition');pager.showPage(1);</script>
  <?php if($formalumni['isi_pengaturan'] != 0): ?>
  <div style="margin-top:20px;padding:16px;background:var(--bw-blue-bg);border-radius:8px;border:1.5px solid var(--bw-border);">
    <p style="margin:0;font-size:14px;color:var(--bw-text-md);">Apakah Anda alumni? <a href="?p=formalumni" style="font-weight:700;color:var(--bw-blue);">Daftarkan data Anda di sini <i class="bi bi-arrow-right"></i></a></p>
  </div>
  <?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== DETAIL ALUMNI ===== */
case "detailalumni":
$id_al = (int)$_GET['id'];
$detaildata = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='5'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-person-fill me-2"></i>Detail Alumni</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=alumni">Data Alumni</a><span class="bw-breadcrumb-sep">/</span>Detail</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($detaildata['isi_pengaturan'] > 0):
$r = mysql_fetch_array(mysql_query("SELECT * FROM sh_siswa WHERE id_siswa='$id_al'"));
?>
<h3 style="margin-bottom:20px;"><?php echo htmlspecialchars($r['nama_siswa']); ?></h3>
<table style="width:100%;">
  <tr><td style="width:180px;padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Jenis Kelamin</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo $r['jenkel']=='L'?'Laki-laki':'Perempuan'; ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Tempat, Tgl Lahir</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['tempat_lahir']??''); ?>, <?php echo htmlspecialchars($r['tanggal_lahir']??''); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Tahun Lulus</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['tahun_lulus']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Alamat</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['alamat']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Pekerjaan Sekarang</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['pekerjaan_sekarang']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Telepon</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['telepon']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Email</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['email']??'-'); ?></td></tr>
  <tr><td style="padding:9px 0;color:var(--bw-muted);font-weight:600;font-size:13px;">Informasi Tambahan</td><td style="padding:9px 0;color:var(--bw-text);"><?php echo htmlspecialchars($r['info_tambahan']??'-'); ?></td></tr>
</table>
<button class="tombol" style="margin-top:18px;" onclick="self.history.back()"><i class="bi bi-arrow-left me-1"></i>Kembali</button>
<?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== FORM ALUMNI ===== */
case "formalumni":
$formalumni = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='7'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-clipboard-plus-fill me-2"></i>Form Data Alumni</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=alumni">Data Alumni</a><span class="bw-breadcrumb-sep">/</span>Form</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($formalumni['isi_pengaturan'] != 0): ?>
<h3 style="margin-bottom:8px;">Form Data Alumni</h3>
<p style="color:var(--bw-muted);margin-bottom:20px;">Silahkan isi data alumni dengan lengkap dan benar.</p>
<form method="POST" action="kontenweb/insert_alumni.php" name="tambahalumni" id="tambahalumni">
<div class="row g-3">
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Nama Alumni <span style="color:#E53935;">*</span></label>
    <input type="text" name="nama_alumni" style="width:100%;" placeholder="Nama lengkap">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Jenis Kelamin <span style="color:#E53935;">*</span></label>
    <div style="display:flex;gap:16px;padding-top:10px;">
      <label style="display:flex;align-items:center;gap:6px;font-size:14px;"><input type="radio" name="jk" value="L"> Laki-laki</label>
      <label style="display:flex;align-items:center;gap:6px;font-size:14px;"><input type="radio" name="jk" value="P"> Perempuan</label>
    </div>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tempat Lahir <span style="color:#E53935;">*</span></label>
    <input type="text" name="tempat_lahir" style="width:100%;" placeholder="Tempat lahir">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tanggal Lahir <span style="color:#E53935;">*</span></label>
    <input type="text" id="tanggal" name="tanggal_lahir" style="width:100%;" placeholder="YYYY-MM-DD">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tahun Lulus <span style="color:#E53935;">*</span></label>
    <select name="tahun_lulus" style="width:100%;">
      <option value="">Pilih Tahun</option>
      <?php $thn_skrg=date("Y"); for($thn=1990;$thn<=$thn_skrg;$thn++) echo "<option value='$thn'>$thn</option>"; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Email</label>
    <input type="text" name="email" style="width:100%;" placeholder="Email">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Telepon / HP</label>
    <input type="text" name="telepon" style="width:100%;" placeholder="Nomor telepon">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Pekerjaan Sekarang</label>
    <input type="text" name="pekerjaan_sekarang" style="width:100%;" placeholder="Pekerjaan saat ini">
  </div>
  <div class="col-12">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Alamat</label>
    <textarea name="alamat" style="width:100%;min-height:90px;" placeholder="Alamat lengkap"></textarea>
  </div>
  <div class="col-12">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Informasi Tambahan</label>
    <textarea name="info_tambahan" style="width:100%;min-height:90px;" placeholder="Informasi lain yang ingin dibagikan"></textarea>
  </div>
  <div class="col-12">
    <img src="kontenweb/captcha.php?date=<?php echo date('YmdHis'); ?>" alt="captcha" style="border-radius:6px;border:1.5px solid var(--bw-border);">
    <input type="text" name="kode" style="width:160px;margin-top:8px;display:block;" placeholder="Kode di atas">
  </div>
  <div class="col-12" style="display:flex;gap:10px;">
    <input type="submit" class="tombol" value="Simpan Data">
    <input type="reset" class="tombol" value="Reset" style="background:linear-gradient(135deg,#90A4AE,#607D8B) !important;">
  </div>
</div>
</form>
<?php include "form_alumni.php"; endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== BUKU TAMU ===== */
case "bukutamu":
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-book-fill me-2"></i>Buku Tamu</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Buku Tamu</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<h3 style="margin-bottom:8px;">Kirim Pesan</h3>
<p style="color:var(--bw-muted);margin-bottom:20px;">Silahkan isi buku tamu untuk memberikan kritik, saran, atau pertanyaan kepada kami.</p>
<form method="POST" action="kontenweb/insert_bukutamu.php" name="formbuku" id="formbuku">
<div class="row g-3">
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Nama <span style="color:#E53935;">*</span></label>
    <input type="text" name="nama" style="width:100%;" placeholder="Nama Anda">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Email <span style="color:#E53935;">*</span> <small style="color:var(--bw-muted);font-weight:400;">(tidak dipublikasikan)</small></label>
    <input type="text" name="email" style="width:100%;" placeholder="Email Anda">
  </div>
  <div class="col-12">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Subjek <span style="color:#E53935;">*</span></label>
    <input type="text" name="subjek" style="width:100%;" placeholder="Subjek pesan">
  </div>
  <div class="col-12">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Pesan <span style="color:#E53935;">*</span></label>
    <textarea name="pesan" style="width:100%;min-height:130px;" placeholder="Tulis pesan Anda..."></textarea>
  </div>
  <div class="col-12">
    <img src="kontenweb/captcha.php?date=<?php echo date('YmdHis'); ?>" alt="captcha" style="border-radius:6px;border:1.5px solid var(--bw-border);">
    <input type="text" name="kode" style="width:160px;margin-top:8px;display:block;" placeholder="Kode di atas">
  </div>
  <div class="col-12" style="display:flex;gap:10px;">
    <input type="submit" class="tombol" value="Kirim Pesan">
    <input type="reset" class="tombol" value="Reset" style="background:linear-gradient(135deg,#90A4AE,#607D8B) !important;">
  </div>
</div>
</form>
<?php include "form_bukutamu.php"; ?>

<?php
$tampilpesan = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='16'"));
if($tampilpesan['isi_pengaturan'] == 1):
$bukutamu=mysql_query("SELECT * FROM sh_buku_tamu WHERE status='1' ORDER BY id_bukutamu DESC");
if(mysql_num_rows($bukutamu) > 0):
?>
<hr style="margin:28px 0;border-color:var(--bw-border);">
<h4 style="margin-bottom:16px;"><i class="bi bi-chat-square-text me-2" style="color:var(--bw-blue);"></i>Pesan Tamu</h4>
<?php while($b=mysql_fetch_array($bukutamu)): ?>
<div style="display:flex;gap:12px;padding:16px 0;border-bottom:1px solid var(--bw-border);">
  <div style="width:38px;height:38px;min-width:38px;background:linear-gradient(135deg,var(--bw-blue),var(--bw-blue-dk));border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;">
    <?php echo mb_strtoupper(mb_substr($b['nama_bukutamu'],0,1)); ?>
  </div>
  <div>
    <div style="font-weight:700;color:var(--bw-blue-dk);font-size:14px;"><?php echo htmlspecialchars($b['nama_bukutamu']); ?></div>
    <div style="font-size:12px;color:var(--bw-muted);margin-bottom:6px;"><?php echo $b['tanggal_kirim']; ?></div>
    <div style="font-size:14px;color:var(--bw-text-md);line-height:1.7;"><?php echo htmlspecialchars($b['isi_pesan']); ?></div>
  </div>
</div>
<?php endwhile; endif; endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== PSB ===== */
case "psb":
$statuspsb=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='15'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-pencil-square me-2"></i>Pendaftaran Siswa Baru Online</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>PSB Online</div>
  </div>
</div>
<div id="konten"><div id="lebar">
  <div style="line-height:1.85;color:var(--bw-text-md);"><?php echo $statuspsb['isi_pengaturan']; ?></div>
  <?php if($statuspsb['nama_pengaturan'] == 1):
    $totalpendaftar = mysql_num_rows(mysql_query("SELECT * FROM sh_psb"));
    $pendaftarlaki = mysql_num_rows(mysql_query("SELECT * FROM sh_psb WHERE jenkel='L'"));
    $pendaftarperempuan = mysql_num_rows(mysql_query("SELECT * FROM sh_psb WHERE jenkel='P'"));
    $nemtertinggi = mysql_fetch_array(mysql_query("SELECT MAX(nem) as nem FROM sh_psb"));
  ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px;margin:24px 0;">
    <div style="background:var(--bw-blue-bg);border:1.5px solid var(--bw-border);border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:28px;font-weight:800;color:var(--bw-blue);"><?php echo $totalpendaftar; ?></div>
      <div style="font-size:12px;color:var(--bw-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Total Pendaftar</div>
    </div>
    <div style="background:var(--bw-blue-bg);border:1.5px solid var(--bw-border);border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:28px;font-weight:800;color:var(--bw-blue);"><?php echo $pendaftarlaki; ?></div>
      <div style="font-size:12px;color:var(--bw-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Laki-laki</div>
    </div>
    <div style="background:var(--bw-blue-bg);border:1.5px solid var(--bw-border);border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:28px;font-weight:800;color:var(--bw-blue);"><?php echo $pendaftarperempuan; ?></div>
      <div style="font-size:12px;color:var(--bw-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Perempuan</div>
    </div>
    <div style="background:var(--bw-blue-bg);border:1.5px solid var(--bw-border);border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:28px;font-weight:800;color:var(--bw-blue);"><?php echo $nemtertinggi['nem'] ?: '-'; ?></div>
      <div style="font-size:12px;color:var(--bw-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;">NEM Tertinggi</div>
    </div>
  </div>
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <a href="?p=formpsb" class="tombol" style="display:inline-flex;align-items:center;gap:8px;"><i class="bi bi-pencil-fill"></i> Daftar Sekarang</a>
    <a href="?p=datapsb" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border:1.5px solid var(--bw-blue);border-radius:8px;color:var(--bw-blue);font-weight:700;font-size:13.5px;transition:all .2s;" onmouseover="this.style.background='var(--bw-blue-bg)'" onmouseout="this.style.background='transparent'"><i class="bi bi-list-ul"></i> Data Pendaftar</a>
  </div>
  <?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== FORM PSB ===== */
case "formpsb":
$statuspsb=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='15'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-clipboard-fill me-2"></i>Form Pendaftaran Siswa Baru</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=psb">PSB Online</a><span class="bw-breadcrumb-sep">/</span>Form Pendaftaran</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($statuspsb['nama_pengaturan'] == 1): ?>
<form method="POST" action="kontenweb/insert_psb.php" name="formpsb" id="formpsb">
<div class="row g-3">
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Nama Lengkap <span style="color:#E53935;">*</span></label>
    <input type="text" name="nama" style="width:100%;" placeholder="Nama lengkap calon siswa">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Rata-rata NEM <span style="color:#E53935;">*</span></label>
    <input type="text" name="nem" style="width:100%;" placeholder="Contoh: 85.50">
    <small style="color:var(--bw-muted);">Gunakan tanda titik (.) untuk desimal</small>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Jenis Kelamin <span style="color:#E53935;">*</span></label>
    <div style="display:flex;gap:16px;padding-top:10px;">
      <label style="display:flex;align-items:center;gap:6px;font-size:14px;cursor:pointer;"><input type="radio" name="jk" value="L"> Laki-laki</label>
      <label style="display:flex;align-items:center;gap:6px;font-size:14px;cursor:pointer;"><input type="radio" name="jk" value="P"> Perempuan</label>
    </div>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Sekolah Asal <span style="color:#E53935;">*</span></label>
    <input type="text" name="sekolah_asal" style="width:100%;" placeholder="Nama SD/MI asal">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">No. STTB <span style="color:#E53935;">*</span></label>
    <input type="text" name="no_sttb" style="width:100%;" placeholder="Nomor STTB">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tanggal STTB <span style="color:#E53935;">*</span></label>
    <input type="date" name="tanggal_sttb" style="width:100%;">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tempat Lahir <span style="color:#E53935;">*</span></label>
    <input type="text" name="tempat_lahir" style="width:100%;" placeholder="Tempat lahir">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tanggal Lahir <span style="color:#E53935;">*</span></label>
    <input type="date" name="tanggal_lahir" style="width:100%;">
  </div>
  <div class="col-md-3">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Berat Badan</label>
    <div style="display:flex;align-items:center;gap:6px;"><input type="text" name="bb" style="width:80px;" placeholder="kg"> <span style="color:var(--bw-muted);">kg</span></div>
  </div>
  <div class="col-md-3">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Tinggi Badan</label>
    <div style="display:flex;align-items:center;gap:6px;"><input type="text" name="tb" style="width:80px;" placeholder="cm"> <span style="color:var(--bw-muted);">cm</span></div>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Telepon</label>
    <input type="text" name="telepon" style="width:100%;" placeholder="Nomor telepon/HP">
  </div>
  <div class="col-12">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Alamat Lengkap <span style="color:#E53935;">*</span></label>
    <textarea name="alamat" style="width:100%;min-height:100px;" placeholder="Alamat lengkap"></textarea>
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Nama Orang Tua <span style="color:#E53935;">*</span></label>
    <input type="text" name="nama_ortu" style="width:100%;" placeholder="Nama ayah/ibu">
  </div>
  <div class="col-md-6">
    <label style="font-size:13px;font-weight:700;color:var(--bw-text-md);display:block;margin-bottom:6px;">Pekerjaan Orang Tua <span style="color:#E53935;">*</span></label>
    <select name="pekerjaan_ortu" style="width:100%;">
      <option value="">Pilih pekerjaan</option>
      <option value="Petani">Petani</option>
      <option value="Wiraswasta">Wiraswasta</option>
      <option value="PNS">PNS</option>
      <option value="TNI/ POLRI">TNI / POLRI</option>
    </select>
  </div>
  <div class="col-12">
    <div style="background:var(--bw-blue-bg);border:1.5px solid var(--bw-border);border-radius:10px;padding:20px;">
      <p style="font-weight:700;color:var(--bw-blue-dk);margin-bottom:14px;font-size:14px;">Darimana Anda mengetahui PSB Online ini?</p>
      <div style="display:flex;flex-wrap:wrap;gap:12px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;"><input type="radio" name="polling" value="Media Cetak"> Media Cetak</label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;"><input type="radio" name="polling" value="Internet"> Internet</label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;"><input type="radio" name="polling" value="Teman"> Teman</label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;"><input type="radio" name="polling" value="Kerabat"> Kerabat</label>
      </div>
    </div>
  </div>
  <div class="col-12">
    <img src="kontenweb/captcha.php?date=<?php echo date('YmdHis'); ?>" alt="captcha" style="border-radius:6px;border:1.5px solid var(--bw-border);">
    <input type="text" name="kode" style="width:160px;margin-top:8px;display:block;" placeholder="Kode di atas">
  </div>
  <div class="col-12" style="display:flex;gap:10px;">
    <input type="submit" class="tombol" value="Daftar Sekarang">
    <input type="reset" class="tombol" value="Reset" style="background:linear-gradient(135deg,#90A4AE,#607D8B) !important;">
  </div>
</div>
</form>
<?php include "form.php"; endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== SELESAI PSB ===== */
case "selesaipsb":
$statuspsb=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='15'"));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-check-circle-fill me-2"></i>Pendaftaran Berhasil!</h2>
  </div>
</div>
<div id="konten"><div id="lebar" style="text-align:center;padding:40px 20px;">
  <div style="width:80px;height:80px;background:linear-gradient(135deg,#4CAF50,#2E7D32);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:36px;color:#fff;">
    <i class="bi bi-check-lg"></i>
  </div>
  <h3 style="color:#2E7D32;margin-bottom:10px;">Terima Kasih!</h3>
  <div style="color:var(--bw-text-md);margin-bottom:20px;line-height:1.85;"><?php echo $statuspsb['isi_pengaturan2'] ?? ''; ?></div>
  <a href="?p=datapsb" class="tombol" style="display:inline-flex;align-items:center;gap:8px;"><i class="bi bi-list-ul"></i> Lihat Data Pendaftar</a>
</div></div>
<?php break; ?>


<?php /* ===== DATA PSB ===== */
case "datapsb":
case "datapsbpencarian":
$statuspsb=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='15'"));
$cari_psb = mysql_real_escape_string(trim($_POST['cari'] ?? ''));
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-list-check me-2"></i>Data Pendaftar PSB</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span><a href="?p=psb">PSB Online</a><span class="bw-breadcrumb-sep">/</span>Data Pendaftar</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<?php if($statuspsb['nama_pengaturan'] == 1): ?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
  <form method="POST" action="?p=datapsbpencarian" style="display:flex;gap:6px;">
    <input type="text" name="cari" style="width:220px;" placeholder="Cari nama pendaftar..." value="<?php echo htmlspecialchars($cari_psb); ?>">
    <input type="submit" class="tombol" value="Cari">
  </form>
</div>
<?php
if($_GET['p'] == 'datapsbpencarian' && $cari_psb)
  $psb=mysql_query("SELECT * FROM sh_psb WHERE nama_psb LIKE '%$cari_psb%' ORDER BY status_psb DESC");
else
  $psb=mysql_query("SELECT * FROM sh_psb ORDER BY status_psb DESC");
?>
<table id="results">
  <tr><th width="40px">No</th><th>Nama Pendaftar</th><th>NEM</th><th>Sekolah Asal</th><th>Status</th></tr>
  <?php $no=1; if(mysql_num_rows($psb) > 0){ while($r=mysql_fetch_array($psb)): ?>
  <tr>
    <td><?php echo $no; ?></td>
    <td style="font-weight:700;"><?php echo htmlspecialchars($r['nama_psb']); ?></td>
    <td><?php echo $r['nem']; ?></td>
    <td><?php echo htmlspecialchars($r['sekolah_asal']); ?></td>
    <td style="text-align:center;">
      <?php if($r['status_psb'] == 1): ?>
      <span style="background:#E8F5E9;color:#2E7D32;padding:3px 12px;border-radius:99px;font-size:12px;font-weight:700;border:1px solid #A5D6A7;"><i class="bi bi-check-circle-fill me-1"></i>Diterima</span>
      <?php else: ?>
      <span style="background:#FFF3E0;color:#E65100;padding:3px 12px;border-radius:99px;font-size:12px;font-weight:700;border:1px solid #FFB74D;"><i class="bi bi-clock-fill me-1"></i>Diproses</span>
      <?php endif; ?>
    </td>
  </tr>
  <?php $no++; endwhile; } else { echo "<tr><td colspan='5' style='text-align:center;color:var(--bw-muted);padding:20px;'>Data tidak ditemukan</td></tr>"; } ?>
</table>
<div id="pageNavPosition"></div>
<script>var pager=new Pager('results',50);pager.init();pager.showPageNav('pager','pageNavPosition');pager.showPage(1);</script>
<div style="margin-top:16px;padding:14px;background:var(--bw-blue-bg);border-radius:8px;font-size:13px;color:var(--bw-text-md);">
  <i class="bi bi-info-circle me-1" style="color:var(--bw-blue);"></i> Untuk mengetahui hasil moderasi, silahkan menunggu maksimal 1 x 24 jam kerja.
</div>
<?php endif; ?>
</div></div>
<?php break; ?>


<?php /* ===== POLLING HASIL ===== */
case "polling":
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-bar-chart-fill me-2"></i>Hasil Polling</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Polling</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<p style="color:var(--bw-muted);margin-bottom:20px;">Hasil polling dari pengunjung website. Terima kasih telah berpartisipasi!</p>
<?php
$jml=mysql_fetch_array(mysql_query("SELECT SUM(isi1) as hitung FROM sh_sidebar WHERE jenis='polling' AND status='1' AND isi2!='pertanyaan'"));
$total = max(1, $jml['hitung']);
$hasilpolling=mysql_query("SELECT * FROM sh_sidebar WHERE jenis='polling' AND status='1' AND isi2!='pertanyaan'");
while($r=mysql_fetch_array($hasilpolling)){
  $persen = ($r['isi1'] != 0) ? round(($r['isi1'] / $total) * 100) : 0;
?>
<div style="margin-bottom:16px;">
  <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
    <span style="font-weight:600;font-size:14px;color:var(--bw-text);"><?php echo htmlspecialchars($r['nama']); ?></span>
    <span style="font-weight:700;color:var(--bw-blue);font-size:14px;"><?php echo $persen; ?>%</span>
  </div>
  <div style="height:12px;background:var(--bw-border);border-radius:99px;overflow:hidden;">
    <div style="height:100%;width:<?php echo $persen; ?>%;background:linear-gradient(90deg,var(--bw-blue-lt),var(--bw-blue));border-radius:99px;transition:width .5s;"></div>
  </div>
  <div style="font-size:12px;color:var(--bw-muted);margin-top:4px;"><?php echo $r['isi1']; ?> suara</div>
</div>
<?php } ?>
</div></div>
<?php break; ?>


<?php /* ===== GMAP ===== */
case "gmap":
?>
<div class="bw-page-banner">
  <div class="container">
    <h2><i class="bi bi-geo-alt-fill me-2"></i>Lokasi Sekolah</h2>
    <div class="bw-breadcrumb"><a href="index.php">Home</a><span class="bw-breadcrumb-sep">/</span>Lokasi</div>
  </div>
</div>
<div id="konten"><div id="lebar">
<h3 style="margin-bottom:16px;">Peta Lokasi <?php echo htmlspecialchars($ns['isi_pengaturan']); ?></h3>
<?php
$gmap=mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='11'"));
?>
<div style="border-radius:12px;overflow:hidden;border:2px solid var(--bw-border);">
  <iframe src="<?php echo htmlspecialchars($gmap['isi_pengaturan']); ?>"
    width="100%" height="400" frameborder="0" style="border:0;display:block;" allowfullscreen loading="lazy"></iframe>
</div>
<?php
$alamat_gmap = mysql_fetch_array(mysql_query("SELECT * FROM sh_pengaturan WHERE id_pengaturan='12'"));
?>
<div style="margin-top:16px;display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--bw-blue-bg);border-radius:8px;">
  <i class="bi bi-geo-alt-fill" style="color:var(--bw-blue);font-size:20px;flex-shrink:0;margin-top:2px;"></i>
  <div>
    <div style="font-weight:700;color:var(--bw-blue-dk);margin-bottom:3px;">Alamat</div>
    <div style="color:var(--bw-text-md);font-size:14px;"><?php echo htmlspecialchars($alamat_gmap['isi_pengaturan']); ?></div>
  </div>
</div>
</div></div>
<?php break; ?>

<?php } /* end switch */ ?>
