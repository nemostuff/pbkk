<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_beranda_dapat_dibuka_dan_menautkan_halaman_lain(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Halaman web pertama dengan Laravel - PBKK D Pertemuan 13.');
        $response->assertSee('href="/halo"', false);
        $response->assertSee('href="/halo-juga"', false);
    }

    public function test_halaman_halo_mengembalikan_teks_dari_closure_route(): void
    {
        $response = $this->get('/halo');

        $response->assertOk();
        $response->assertContent('Halo, bro');
    }

    public function test_halaman_halo_juga_dirender_lewat_controller_dan_view(): void
    {
        $response = $this->get('/halo-juga');

        $response->assertOk();
        $response->assertSeeText('halo juga, bro');
        $response->assertSee('<title>Halo Juga</title>', false);
    }
}
