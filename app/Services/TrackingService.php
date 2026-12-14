<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Integrasi API pelacakan resi (BinderByte). Bila TRACKING_FAKE=true / key kosong, dipakai data tiruan (sandbox lokal).
 */
class TrackingService
{
    /** @return array{status:string, history:array<int, array{date:string,desc:string,location:string}>}|null */
    public function track(string $courier, string $awb): ?array
    {
        $cfg = config('shipping.tracking');

        if ($cfg['fake'] || ! $cfg['key']) {
            return $this->fake($courier, $awb);
        }

        // cache 10 menit agar hemat kuota API
        return Cache::remember("track:$courier:$awb", 600, function () use ($cfg, $courier, $awb) {
            try {
                $res = Http::baseUrl($cfg['base_url'])->timeout(15)->get('track', [
                    'api_key' => $cfg['key'], 'courier' => $courier, 'awb' => $awb,
                ])->throw()->json();

                if (($res['status'] ?? 0) != 200) {
                    return null;
                }

                return [
                    'status'  => $res['data']['summary']['status'] ?? 'UNKNOWN',
                    'history' => collect($res['data']['history'] ?? [])->map(fn ($h) => [
                        'date'     => $h['date'] ?? '',
                        'desc'     => $h['desc'] ?? '',
                        'location' => $h['location'] ?? '',
                    ])->all(),
                ];
            } catch (\Throwable $e) {
                Log::warning('Tracking gagal: '.$e->getMessage());
                return null;
            }
        });
    }

    private function fake(string $courier, string $awb): array
    {
        $now = now();

        return [
            'status'  => 'ON PROCESS',
            'history' => [
                ['date' => $now->copy()->subHours(2)->format('Y-m-d H:i'),  'desc' => 'Paket sedang dalam perjalanan ke kota tujuan', 'location' => 'Hub Transit'],
                ['date' => $now->copy()->subHours(14)->format('Y-m-d H:i'), 'desc' => 'Paket diterima di fasilitas pemilahan',        'location' => 'Hub Asal'],
                ['date' => $now->copy()->subHours(20)->format('Y-m-d H:i'), 'desc' => 'Paket diserahkan penjual ke kurir '.strtoupper($courier), 'location' => 'Agen Penjemputan'],
            ],
        ];
    }
}
