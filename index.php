<?php
require 'config.php';
$pageTitle='Beranda';
$products=$pdo->query("SELECT p.* FROM products p WHERE p.active=1 AND p.id=(SELECT MIN(p2.id) FROM products p2 WHERE p2.active=1 AND LOWER(TRIM(p2.name))=LOWER(TRIM(p.name))) ORDER BY FIELD(p.category,'Makanan','Minuman'),p.id")->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
  <div class="hero-copy"><span class="eyebrow">HOMEMADE DIMSUM · FRESH EVERY DAY</span>
    <h1>Satu gigitan,<br><i>banyak</i> kebahagiaan.</h1>
    <p>Dimsum gurih, topping melimpah, dan minuman segar untuk menemani hari spesialmu.</p>
    <a class="btn" href="#menu">Belanja Sekarang →</a><div class="hero-note">♡ Dibuat dengan cinta untuk kamu</div>
  </div>
  <div class="hero-art"><img src="assets/images/dimsum-mentai-cake.jpg" alt="Dimsum mentai spesial" onerror="this.style.display='none'"></div>
  <div class="hero-stamp">FRESH<br><b>&</b><br>YUMMY</div>
</section>
<section class="intro" id="menu"><span class="eyebrow">OUR MENU</span><h2>Menu favorit <i>kamu</i></h2><p>Pilih camilan favorit dan nikmati setiap momennya.</p></section>
<div class="filterbar"><button class="filter active" data-filter="Semua">Semua</button><button class="filter" data-filter="Makanan">Dimsum & Makanan</button><button class="filter" data-filter="Minuman">Minuman</button></div>
<section class="products" id="products">
<?php foreach($products as $p): ?>
<article class="product" data-category="<?=h($p['category'])?>">
  <div class="product-img"><img src="assets/images/<?=h($p['image'])?>" alt="<?=h($p['name'])?>" loading="lazy" onerror="this.closest('.product-img').classList.add('image-missing')">
  <?php if($p['badge']): ?><span class="badge"><?=h($p['badge'])?></span><?php endif; ?></div>
  <div class="product-info"><small><?=h($p['category'])?></small><h3><?=h($p['name'])?></h3><p><?=h($p['description'])?></p>
    <div class="product-bottom"><b><?=rupiah($p['price'])?></b><form method="post" action="cart.php"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="add" name="add" value="1" aria-label="Tambah ke keranjang">+</button></form></div>
  </div>
</article>
<?php endforeach; ?>
</section>
<section class="birthday" id="birthday"><div class="birthday-img"><img src="assets/images/happy-birthday-23.jpg" alt="Dimsum spesial ulang tahun" onerror="this.style.display='none'"></div><div><span class="eyebrow">A LITTLE CELEBRATION</span><h2>Make it a <i>Happy Birthday!</i></h2><p>Rayakan hari istimewa dengan menu ulang tahun Dimsum Aini. Pilih dimsum favoritmu untuk momen spesial.</p><a class="btn light" href="#products">Pilih menu spesial →</a></div></section>
<section class="promise"><div><b>♡</b><strong>Dibuat fresh</strong><small>Disiapkan saat dipesan</small></div><div><b>✦</b><strong><?=count($products)?> pilihan menu</strong><small>Setiap nama menu ditampilkan satu kali</small></div><div><b>♧</b><strong>Praktis bayar</strong><small>QRIS, tunai, COD, transfer</small></div></section>
<a class="whatsapp-float" href="https://wa.me/6283110772017?text=Halo%20Dimsum%20Aini%2C%20saya%20ingin%20memesan." target="_blank" rel="noopener">☎ Pesan via WhatsApp</a>
<?php require 'includes/footer.php'; ?>
