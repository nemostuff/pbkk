<?php $storefront = config(\Config\Storefront::class); ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-main">
      <div class="footer-brand">
        <a class="brand" href="<?= site_url() ?>" aria-label="Hōcha — beranda">
          <img src="<?= base_url('assets/mark.svg') ?>" alt="" width="54" height="54">
          <span>hōcha<span class="brand-period">.</span></span>
        </a>
      </div>
      <nav aria-label="Navigasi footer">
        <h2>Jelajahi</h2>
        <ul class="list-unstyled">
          <li><a href="<?= site_url('menu') ?>">Menu</a></li>
          <li><a href="<?= site_url('bantuan') ?>">Bantuan</a></li>
        </ul>
      </nav>
      <?php if ($storefront->address || $storefront->hours || $storefront->mapsUrl): ?>
      <section aria-labelledby="footer-visit">
        <h2 id="footer-visit">Alamat gerai</h2>
        <?php if ($storefront->address): ?><address><?= nl2br(esc($storefront->address)) ?></address><?php endif ?>
        <?php if ($storefront->hours): ?><p><?= nl2br(esc($storefront->hours)) ?></p><?php endif ?>
        <?php if ($storefront->mapsUrl): ?><a href="<?= esc($storefront->mapsUrl, 'attr') ?>">Petunjuk arah <span aria-hidden="true">↗</span></a><?php endif ?>
      </section>
      <?php endif ?>
      <?php if ($storefront->phone || $storefront->email): ?>
      <section aria-labelledby="footer-contact">
        <h2 id="footer-contact">Hubungi kami</h2>
        <ul class="list-unstyled">
          <?php if ($storefront->email): ?><li><?php if ($storefront->demo || !$storefront->emailLink): ?><?= esc($storefront->email) ?><?php else: ?><a href="mailto:<?= esc($storefront->emailLink, 'attr') ?>"><?= esc($storefront->email) ?></a><?php endif ?></li><?php endif ?>
          <?php if ($storefront->phone): ?><li><a href="tel:<?= esc($storefront->phoneLink, 'attr') ?>"><?= esc($storefront->phone) ?></a></li><?php endif ?>
        </ul>
      </section>
      <?php endif ?>
    </div>
    <div class="footer-bottom">
      <small>© <?= date('Y') ?> Hōcha<?= $storefront->demo ? '' : '' ?></small>
    </div>
  </div>
</footer>
