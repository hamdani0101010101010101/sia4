<?php
error_reporting(0);
session_start();
include "konfigurasi/koneksi.php";
include "file/tema/edisi_spesial/atas.php";
$page = isset($_GET['p']) ? trim($_GET['p']) : '';
?>
<body>

<?php include "file/tema/edisi_spesial/header.php"; ?>

<div id="ajax-wrapper">
<?php include "file/tema/edisi_spesial/hero.php"; ?>

<main class="de-main">
  <div class="container">
    <div class="row g-4 g-xl-5">
      <div class="col-lg-8">
        <?php include "file/tema/edisi_spesial/konten.php"; ?>
      </div>
      <div class="col-lg-4">
        <div class="de-sidebar">
          <?php include "file/tema/edisi_spesial/sidebar.php"; ?>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include "file/tema/edisi_spesial/stats.php"; ?>
</div>

<?php include "file/tema/edisi_spesial/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
