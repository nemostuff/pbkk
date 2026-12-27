<article class="event-card">
    <div class="event-media">
        <img src="<?= esc(poster($event['poster']), 'attr') ?>" alt="" width="720" height="415" loading="lazy">
    </div>
    <div class="event-body">
        <p class="eyeline"><?= esc($event['category_name']) ?></p>
        <h3><?= esc($event['event_name']) ?></h3>
        <p class="event-meta"><i class="bi bi-calendar3" aria-hidden="true"></i> <span><?= esc(tanggal($event['event_date'])) ?> · <?= esc(substr($event['start_time'], 0, 5)) ?> WIB</span></p>
        <p class="event-meta"><i class="bi bi-geo-alt" aria-hidden="true"></i> <span><?= esc($event['venue']) ?></span></p>
        <div class="event-action">
            <div>
                <small class="event-stock<?= $event['available'] ? ' is-available' : '' ?>"><?= $event['available'] ? esc($event['available'] . ' tiket tersedia') : 'Belum dapat dipesan' ?></small>
                <strong><?= $event['starting_price'] !== null ? 'Mulai ' . esc(rupiah($event['starting_price'])) : 'Cek jadwal penjualan' ?></strong>
            </div>
            <a class="btn btn-outline-primary" href="<?= site_url('events/' . $event['slug']) ?>" aria-label="<?= esc('Detail event: ' . $event['event_name'], 'attr') ?>">Detail event</a>
        </div>
    </div>
</article>
