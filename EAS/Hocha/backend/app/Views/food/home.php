<section class="home-hero" aria-labelledby="hero-title">
  <div class="home-hero-body">
    <div class="home-hero-copy">
      <img class="home-emblem" src="<?= base_url('assets/mark.svg') ?>" width="44" height="44" alt="">
      <h1 id="hero-title">Teh seduh,<br><em>racikan Hōcha.</em></h1>
      <p>Dari matcha latte yang lembut sampai tea fizz yang segar dan dessert berbahan teh.</p>
      <a class="btn home-cta" href="<?= site_url('menu') ?>">Jelajahi menu <span aria-hidden="true">↗</span></a>
    </div>
  </div>
  <div class="home-hero-photo">
    <img src="<?= base_url('assets/images/hero.webp') ?>" alt="Es matcha latte dan teh hitam jeruk" fetchpriority="high">
  </div>
</section>

<?php if ($collections): ?>
<section class="home-collections" aria-labelledby="collections-title">
  <div class="container">
    <div class="selection-heading">
      <h2 id="collections-title">Pilih sesuai selera</h2>
    </div>
    <div class="collection-grid">
      <?php foreach ($collections as $collection): ?>
        <a class="collection-card" href="<?= esc(site_url('menu') . '?kategori=' . (int) $collection['id'], 'attr') ?>">
          <img src="<?= esc(tea_photo($collection), 'attr') ?>" alt="" loading="lazy">
          <span class="collection-caption"><strong><?= esc($collection['name']) ?></strong><span aria-hidden="true">↗</span></span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($items): ?>
<section class="home-selection" id="menu" aria-labelledby="selection-title">
  <div class="container">
    <div class="selection-heading">
      <h2 id="selection-title">Pilihan Hōcha</h2>
      <a class="text-arrow" href="<?= site_url('menu') ?>">Lihat semua menu <span aria-hidden="true">↗</span></a>
    </div>
    <div class="row g-3 g-lg-4">
      <?php foreach ($items as $item): ?>
        <article class="col-md-4">
          <?= view('food/menu_card', ['item' => $item, 'orderable' => !$admin]) ?>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
