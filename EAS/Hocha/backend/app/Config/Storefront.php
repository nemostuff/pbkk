<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Storefront extends BaseConfig
{
    public string $address;
    public string $hours;
    public string $phone;
    public string $phoneLink;
    public string $email;
    public string $emailLink;
    public string $mapsUrl;
    public bool $demo;

    public function __construct()
    {
        parent::__construct();

        $this->demo = filter_var(env('HOCHA_STORE_DEMO', true), FILTER_VALIDATE_BOOLEAN);
        $defaultAddress = $this->demo ? "Jl. Ranting Teh No. 8\nSurabaya, Jawa Timur" : '';
        $defaultEmail = $this->demo ? 'halo@hocha.example' : '';
        $address = (string) env('HOCHA_STORE_ADDRESS', $defaultAddress);
        $addressLineTwo = (string) env('HOCHA_STORE_ADDRESS_LINE_2', '');
        $this->address = trim($address . "\n" . $addressLineTwo);
        $this->hours = trim((string) env('HOCHA_STORE_HOURS', ''));
        $number = trim((string) env('HOCHA_STORE_PHONE', ''));
        $normalized = preg_replace('/[\s().-]+/', '', $number);
        $this->phoneLink = preg_match('/^\+?[0-9]{8,15}$/D', $normalized) ? $normalized : '';
        $this->phone = $this->phoneLink ? $number : '';
        $this->email = trim((string) env('HOCHA_STORE_EMAIL', $defaultEmail));
        $this->emailLink = filter_var($this->email, FILTER_VALIDATE_EMAIL) ?: '';

        $url = trim((string) env('HOCHA_STORE_MAPS_URL', ''));
        $this->mapsUrl = filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https' ? $url : '';
    }
}
