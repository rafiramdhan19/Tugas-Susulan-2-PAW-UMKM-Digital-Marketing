<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Integrasi API RajaOngkir (Komerce) untuk pencarian lokasi & estimasi ongkos kirim.
 * Bila RAJAONGKIR_FAKE=true atau API key kosong, dipakai data tiruan (mock/sandbox lokal).
 */
class ShippingService
{
    private function useFake(): bool
    {
        return config('shipping.rajaongkir.fake') || ! config('shipping.rajaongkir.key');
    }

    private function client()
    {
        return Http::baseUrl(config('shipping.rajaongkir.base_url'))
            ->withHeaders(['key' => config('shipping.rajaongkir.key')])
            ->timeout(15)
            ->acceptJson();
    }

    /** Cari lokasi (kecamatan/kota) berdasarkan kata kunci. @return array<int, array{id:int,label:string}> */
    public function searchDestination(string $keyword): array
    {
        if ($this->useFake()) {
            return collect($this->fakeDestinations())
                ->filter(fn ($d) => stripos($d['label'], $keyword) !== false)
                ->values()->all();
        }

        try {
            $res = $this->client()->get('destination/domestic-destination', [
                'search' => $keyword, 'limit' => 10, 'offset' => 0,
            ])->throw()->json();

            return collect($res['data'] ?? [])
                ->map(fn ($d) => ['id' => (int) $d['id'], 'label' => $d['label']
                    ?? trim(($d['subdistrict_name'] ?? '').', '.($d['district_name'] ?? '').', '.($d['city_name'] ?? '').', '.($d['province_name'] ?? ''), ', ')])
                ->all();
        } catch (\Throwable $e) {
            Log::warning('RajaOngkir search gagal: '.$e->getMessage());
            return [];
        }
    }

    /**
     * Hitung ongkir.
     * @return array<int, array{courier:string,service:string,description:string,cost:int,etd:string}>
     */
    public function cost(int $origin, int $destination, int $weightGram, string $courier): array
    {
        $weightGram = max(1, $weightGram);

        if ($this->useFake()) {
            return $this->fakeCost($origin, $destination, $weightGram, $courier);
        }

        try {
            $res = $this->client()->asForm()->post('calculate/domestic-cost', [
                'origin'      => $origin,
                'destination' => $destination,
                'weight'      => $weightGram,
                'courier'     => $courier,
                'price'       => 'lowest',
            ])->throw()->json();

            return collect($res['data'] ?? [])->map(fn ($r) => [
                'courier'     => $r['code'] ?? $courier,
                'service'     => $r['service'],
                'description' => $r['description'] ?? '',
                'cost'        => (int) $r['cost'],
                'etd'         => (string) ($r['etd'] ?? '-'),
            ])->values()->all();
        } catch (\Throwable $e) {
            Log::warning('RajaOngkir cost gagal: '.$e->getMessage());
            return [];
        }
    }

    // ---------------- MOCK ----------------

    private function fakeDestinations(): array
    {
        return [
            ['id' => 1001, 'label' => 'Sidoarjo, Sidoarjo, Jawa Timur'],
            ['id' => 1002, 'label' => 'Gubeng, Surabaya, Jawa Timur'],
            ['id' => 1003, 'label' => 'Lowokwaru, Malang, Jawa Timur'],
            ['id' => 1004, 'label' => 'Coblong, Bandung, Jawa Barat'],
            ['id' => 1005, 'label' => 'Menteng, Jakarta Pusat, DKI Jakarta'],
            ['id' => 1006, 'label' => 'Depok, Sleman, DI Yogyakarta'],
            ['id' => 1007, 'label' => 'Denpasar Barat, Denpasar, Bali'],
        ];
    }

    private function fakeCost(int $origin, int $destination, int $weight, string $courier): array
    {
        $kg      = (int) ceil($weight / 1000);
        $zone    = $origin === $destination ? 1 : 1 + (abs($origin - $destination) % 5);
        $rate    = 7000 * $zone;
        $label   = strtoupper($courier);

        return [
            ['courier' => $courier, 'service' => 'REG', 'description' => "$label Reguler", 'cost' => $rate * $kg,        'etd' => ($zone + 1).'-'.($zone + 3).' hari'],
            ['courier' => $courier, 'service' => 'YES', 'description' => "$label Express", 'cost' => (int) ($rate * $kg * 1.8), 'etd' => '1 hari'],
        ];
    }
}
