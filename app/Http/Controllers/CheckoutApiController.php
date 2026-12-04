<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;

class CheckoutApiController extends Controller
{
    // =========================================================
    // Static province data — aligned with Komerce/RajaOngkir v1 province IDs (1..34)
    // =========================================================
    private static array $staticProvinces = [
        ['province_id' => '9',  'province' => 'Nanggroe Aceh Darussalam (NAD)'],
        ['province_id' => '15', 'province' => 'Bali'],
        ['province_id' => '24', 'province' => 'Bangka Belitung'],
        ['province_id' => '11', 'province' => 'Banten'],
        ['province_id' => '6',  'province' => 'Bengkulu'],
        ['province_id' => '19', 'province' => 'DI Yogyakarta'],
        ['province_id' => '10', 'province' => 'DKI Jakarta'],
        ['province_id' => '17', 'province' => 'Gorontalo'],
        ['province_id' => '13', 'province' => 'Jambi'],
        ['province_id' => '5',  'province' => 'Jawa Barat'],
        ['province_id' => '12', 'province' => 'Jawa Tengah'],
        ['province_id' => '18', 'province' => 'Jawa Timur'],
        ['province_id' => '28', 'province' => 'Kalimantan Barat'],
        ['province_id' => '3',  'province' => 'Kalimantan Selatan'],
        ['province_id' => '4',  'province' => 'Kalimantan Tengah'],
        ['province_id' => '7',  'province' => 'Kalimantan Timur'],
        ['province_id' => '31', 'province' => 'Kalimantan Utara'],
        ['province_id' => '8',  'province' => 'Kepulauan Riau'],
        ['province_id' => '30', 'province' => 'Lampung'],
        ['province_id' => '2',  'province' => 'Maluku'],
        ['province_id' => '32', 'province' => 'Maluku Utara'],
        ['province_id' => '1',  'province' => 'Nusa Tenggara Barat (NTB)'],
        ['province_id' => '21', 'province' => 'Nusa Tenggara Timur (NTT)'],
        ['province_id' => '14', 'province' => 'Papua'],
        ['province_id' => '29', 'province' => 'Papua Barat'],
        ['province_id' => '25', 'province' => 'Riau'],
        ['province_id' => '34', 'province' => 'Sulawesi Barat'],
        ['province_id' => '33', 'province' => 'Sulawesi Selatan'],
        ['province_id' => '27', 'province' => 'Sulawesi Tengah'],
        ['province_id' => '20', 'province' => 'Sulawesi Tenggara'],
        ['province_id' => '22', 'province' => 'Sulawesi Utara'],
        ['province_id' => '23', 'province' => 'Sumatera Barat'],
        ['province_id' => '26', 'province' => 'Sumatera Selatan'],
        ['province_id' => '16', 'province' => 'Sumatera Utara'],
    ];

    // Mapping Komerce province_id -> EMSIFA province_id (verified against both APIs)
    private static array $komerceToEmsifaMap = [
        '1'  => '52', // NTB
        '2'  => '81', // Maluku
        '3'  => '63', // Kalimantan Selatan
        '4'  => '62', // Kalimantan Tengah
        '5'  => '32', // Jawa Barat
        '6'  => '17', // Bengkulu
        '7'  => '64', // Kalimantan Timur
        '8'  => '21', // Kepulauan Riau
        '9'  => '11', // Aceh
        '10' => '31', // DKI Jakarta
        '11' => '36', // Banten
        '12' => '33', // Jawa Tengah
        '13' => '15', // Jambi
        '14' => '94', // Papua
        '15' => '51', // Bali
        '16' => '12', // Sumatera Utara
        '17' => '75', // Gorontalo
        '18' => '35', // Jawa Timur
        '19' => '34', // DI Yogyakarta
        '20' => '74', // Sulawesi Tenggara
        '21' => '53', // NTT
        '22' => '71', // Sulawesi Utara
        '23' => '13', // Sumatera Barat
        '24' => '19', // Bangka Belitung
        '25' => '14', // Riau
        '26' => '16', // Sumatera Selatan
        '27' => '72', // Sulawesi Tengah
        '28' => '61', // Kalimantan Barat
        '29' => '91', // Papua Barat
        '30' => '18', // Lampung
        '31' => '65', // Kalimantan Utara
        '32' => '82', // Maluku Utara
        '33' => '73', // Sulawesi Selatan
        '34' => '76', // Sulawesi Barat
    ];

    // =========================================================
    // Static city data for Jawa Timur (province 11) as fast fallback
    // since seller is in Surabaya. Other provinces load from API.
    // =========================================================
    private static array $staticCitiesJatim = [
        ['city_id'=>'1','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Bangkalan','postal_code'=>'69116'],
        ['city_id'=>'19','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Banyuwangi','postal_code'=>'68411'],
        ['city_id'=>'36','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Blitar','postal_code'=>'66171'],
        ['city_id'=>'37','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Blitar','postal_code'=>'66111'],
        ['city_id'=>'45','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Bojonegoro','postal_code'=>'62111'],
        ['city_id'=>'54','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Bondowoso','postal_code'=>'68211'],
        ['city_id'=>'80','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Batu','postal_code'=>'65311'],
        ['city_id'=>'92','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Gresik','postal_code'=>'61111'],
        ['city_id'=>'118','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Jember','postal_code'=>'68111'],
        ['city_id'=>'119','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Jombang','postal_code'=>'61411'],
        ['city_id'=>'155','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Kediri','postal_code'=>'64182'],
        ['city_id'=>'156','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Kediri','postal_code'=>'64111'],
        ['city_id'=>'172','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Lamongan','postal_code'=>'62211'],
        ['city_id'=>'178','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Lumajang','postal_code'=>'67311'],
        ['city_id'=>'179','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Madiun','postal_code'=>'63153'],
        ['city_id'=>'180','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Madiun','postal_code'=>'63111'],
        ['city_id'=>'185','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Magetan','postal_code'=>'63311'],
        ['city_id'=>'190','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Malang','postal_code'=>'65156'],
        ['city_id'=>'191','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Malang','postal_code'=>'65111'],
        ['city_id'=>'204','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Mojokerto','postal_code'=>'61361'],
        ['city_id'=>'205','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Mojokerto','postal_code'=>'61311'],
        ['city_id'=>'218','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Nganjuk','postal_code'=>'64411'],
        ['city_id'=>'219','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Ngawi','postal_code'=>'63211'],
        ['city_id'=>'232','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Pacitan','postal_code'=>'63511'],
        ['city_id'=>'236','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Pamekasan','postal_code'=>'69311'],
        ['city_id'=>'239','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Pasuruan','postal_code'=>'67154'],
        ['city_id'=>'240','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Pasuruan','postal_code'=>'67111'],
        ['city_id'=>'243','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Ponorogo','postal_code'=>'63411'],
        ['city_id'=>'254','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Probolinggo','postal_code'=>'67271'],
        ['city_id'=>'255','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Probolinggo','postal_code'=>'67211'],
        ['city_id'=>'273','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Sampang','postal_code'=>'69211'],
        ['city_id'=>'288','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Sidoarjo','postal_code'=>'61211'],
        ['city_id'=>'290','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Situbondo','postal_code'=>'68311'],
        ['city_id'=>'295','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Sumenep','postal_code'=>'69411'],
        ['city_id'=>'304','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kota','city_name'=>'Surabaya','postal_code'=>'60111'],
        ['city_id'=>'311','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Trenggalek','postal_code'=>'66311'],
        ['city_id'=>'317','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Tuban','postal_code'=>'62311'],
        ['city_id'=>'318','province_id'=>'11','province'=>'Jawa Timur','type'=>'Kabupaten','city_name'=>'Tulungagung','postal_code'=>'66211'],
    ];

    /**
     * Mode aktif: 'sandbox' atau 'live'.
     * Dikontrol dari Admin → API & Integrasi.
     */
    private function isLiveMode(): bool
    {
        return Setting::get('komerce_mode', 'sandbox') === 'live';
    }

    private function getTariffApiKey(): ?string
    {
        if ($this->isLiveMode()) {
            return Setting::get('rajaongkir_api_key')
                ?: Setting::get('rajaongkir_api_key_sandbox')
                ?: env('RAJAONGKIR_API_KEY')
                ?: null;
        }
        return Setting::get('rajaongkir_api_key_sandbox')
            ?: Setting::get('rajaongkir_api_key')
            ?: env('RAJAONGKIR_API_KEY')
            ?: null;
    }

    /**
     * Key untuk RajaOngkir Komerce V1 (rajaongkir.komerce.id) saat Sandbox aktif
     * atau sebagai fallback otomatis ketika mode Live (collaborator) mengembalikan 401/kosong.
     */
    private function getRajaOngkirV1FallbackKey(): ?string
    {
        return Setting::get('rajaongkir_api_key_sandbox')
            ?: Setting::get('rajaongkir_api_key')
            ?: env('RAJAONGKIR_API_KEY')
            ?: null;
    }

    private function requestRajaOngkirV1(string $method, string $path, array $params = [], ?string $keyOverride = null)
    {
        $key = $keyOverride ?: $this->getRajaOngkirV1FallbackKey();
        $url = 'https://rajaongkir.komerce.id/api/v1/' . ltrim($path, '/');
        $http = Http::withoutVerifying()
            ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
            ->timeout(8)
            ->withHeaders([
                'key'        => (string) $key,
                'User-Agent' => 'Mozilla/5.0',
            ]);

        if (strtoupper($method) === 'POST') {
            return $http->asForm()->post($url, $params);
        }
        return $http->get($url, $params);
    }

    private function getApiKey(): ?string
    {
        if ($this->isLiveMode()) {
            return Setting::get('shipping_delivery_api_key') ?: Setting::get('rajaongkir_api_key') ?: null;
        }
        return Setting::get('shipping_delivery_api_key_sandbox') ?: Setting::get('rajaongkir_api_key_sandbox') ?: null;
    }

    /**
     * Header untuk Tariff/Ongkir endpoints (gunakan Shipping Cost key).
     */
    private function getTariffHeaders(): array
    {
        return [
            'x-api-key'  => $this->getTariffApiKey(),
            'Accept'     => 'application/json',
            'User-Agent' => 'Mozilla/5.0',
        ];
    }

    /**
     * Header untuk Order/AWB/Delivery endpoints (gunakan Shipping Delivery key).
     */
    private function getApiHeaders(): array
    {
        return [
            'x-api-key'  => $this->getApiKey(),
            'Accept'     => 'application/json',
            'User-Agent' => 'Mozilla/5.0',
        ];
    }

    // =========================================================
    // PROVINCES — always returns static data (no API call)
    // =========================================================
    public function provinces()
    {
        $isLive = $this->isLiveMode();
        $cacheKey = 'rajaongkir_provinces_v2_' . ($isLive ? 'live' : 'sb');
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return response()->json($cached);
        }

        $apiKey = $this->getTariffApiKey();
        $v1Key  = $this->getRajaOngkirV1FallbackKey();

        if ($apiKey || $v1Key) {
            try {
                $response = null;
                if ($isLive && $apiKey) {
                    $response = Http::withoutVerifying()
                                    ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                                    ->timeout(5)
                                    ->withHeaders([
                                        'x-api-key'  => $apiKey,
                                        'Accept'     => 'application/json',
                                        'User-Agent' => 'Mozilla/5.0',
                                    ])
                                    ->get('https://api.collaborator.komerce.id/tariff/api/v1/destination', [
                                        'keyword' => '',
                                        'type'    => 'province',
                                    ]);
                }

                // Fallback otomatis ke RajaOngkir Komerce V1 jika mode sandbox atau Collaborator Live gagal/401
                if ((!$response || !$response->successful() || empty($response->json('data'))) && ($v1Key ?: $apiKey)) {
                    $response = $this->requestRajaOngkirV1('GET', 'destination/province', [], $v1Key ?: $apiKey);
                }

                $json = $response ? $response->json() : [];

                if ($response && $response->successful() && isset($json['data']) && count($json['data']) > 0) {
                    $results = array_map(function($item) {
                        return [
                            'province_id' => $item['id'] ?? $item['province_id'] ?? '',
                            'province'    => $item['name'] ?? $item['province'] ?? '',
                        ];
                    }, $json['data']);

                    Cache::put($cacheKey, $results, now()->addHours(24));
                    return response()->json($results);
                }

                Log::warning('[ONGKIR] Province API non-success', ['status' => $response->status(), 'body' => $response->body()]);
            } catch (\Exception $e) {
                Log::warning('Komerce Provinces API unreachable, using static data: ' . $e->getMessage());
            }
        }

        return response()->json(self::$staticProvinces);
    }

    // =========================================================
    // CITIES — try API with cache, EMSIFA fallback by province_name / mapped ID
    // =========================================================
    public function cities(Request $request, $provinceId)
    {
        $isLive = $this->isLiveMode();
        $provinceName = trim((string) $request->query('province_name', ''));
        $cacheKey = 'rajaongkir_cities_v2_' . ($isLive ? 'live_' : 'sb_') . $provinceId . ($provinceName ? '_' . md5(strtolower($provinceName)) : '');
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return response()->json($cached);
        }

        $apiKey = $this->getTariffApiKey();
        $v1Key  = $this->getRajaOngkirV1FallbackKey();

        if ($apiKey || $v1Key) {
            try {
                $response = null;
                if ($isLive && $apiKey) {
                    // LIVE: Komerce Shipping Cost API
                    $response = Http::withoutVerifying()
                                    ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                                    ->timeout(8)
                                    ->withHeaders([
                                        'x-api-key'  => $apiKey,
                                        'Accept'     => 'application/json',
                                        'User-Agent' => 'Mozilla/5.0',
                                    ])
                                    ->get('https://api.collaborator.komerce.id/tariff/api/v1/destination', [
                                        'keyword'     => '',
                                        'province_id' => $provinceId,
                                        'type'        => 'subdistrict',
                                    ]);
                }

                // Fallback otomatis ke RajaOngkir Komerce V1 jika mode sandbox atau Collaborator Live gagal/401
                if ((!$response || !$response->successful() || empty($response->json('data'))) && ($v1Key ?: $apiKey)) {
                    $response = $this->requestRajaOngkirV1('GET', 'destination/city/' . $provinceId, [], $v1Key ?: $apiKey);
                }

                $json = $response ? $response->json() : [];

                if ($response && $response->successful() && isset($json['data']) && count($json['data']) > 0) {
                    $results = array_map(function($item) {
                        return [
                            'city_id'   => $item['id'] ?? $item['subdistrict_id'] ?? $item['city_id'] ?? '',
                            'city_name' => $item['name'] ?? $item['subdistrict_name'] ?? $item['city_name'] ?? '',
                            'type'      => $item['type'] ?? 'Kota/Kabupaten',
                        ];
                    }, $json['data']);

                    Cache::put($cacheKey, $results, now()->addHours(24));
                    return response()->json($results);
                }

                Log::warning('[ONGKIR] Cities API non-success', ['province' => $provinceId, 'status' => $response->status(), 'body' => substr($response->body(), 0, 500)]);
            } catch (\Exception $e) {
                Log::warning('Komerce Cities API unreachable for province ' . $provinceId . ': ' . $e->getMessage());
            }
        }

        // Fallback: EMSIFA API (https://www.emsifa.com/api-wilayah-indonesia)
        $emsifaProvId = null;

        // Prioritaskan pencocokan berdasarkan nama provinsi jika dikirim dari frontend
        if ($provinceName !== '') {
            $normProv = strtolower(trim(preg_replace('/\([^)]*\)/', '', $provinceName)));
            $nameToEmsifa = [
                'aceh' => '11', 'nanggroe aceh darussalam' => '11',
                'sumatera utara' => '12', 'sumatera barat' => '13', 'riau' => '14', 'jambi' => '15',
                'sumatera selatan' => '16', 'bengkulu' => '17', 'lampung' => '18',
                'kepulauan bangka belitung' => '19', 'bangka belitung' => '19', 'kepulauan riau' => '21',
                'dki jakarta' => '31', 'jawa barat' => '32', 'jawa tengah' => '33',
                'di yogyakarta' => '34', 'yogyakarta' => '34', 'jawa timur' => '35', 'banten' => '36',
                'bali' => '51', 'nusa tenggara barat' => '52', 'ntb' => '52',
                'nusa tenggara timur' => '53', 'ntt' => '53',
                'kalimantan barat' => '61', 'kalimantan tengah' => '62', 'kalimantan selatan' => '63',
                'kalimantan timur' => '64', 'kalimantan utara' => '65',
                'sulawesi utara' => '71', 'sulawesi tengah' => '72', 'sulawesi selatan' => '73',
                'sulawesi tenggara' => '74', 'gorontalo' => '75', 'sulawesi barat' => '76',
                'maluku' => '81', 'maluku utara' => '82',
                'papua barat' => '91', 'papua' => '94',
            ];
            foreach ($nameToEmsifa as $k => $eId) {
                if ($normProv === $k || str_contains($normProv, $k)) {
                    $emsifaProvId = $eId;
                    break;
                }
            }
        }

        if (!$emsifaProvId) {
            $emsifaProvId = self::$komerceToEmsifaMap[(string)$provinceId]
                ?? ((int)$provinceId > 34 ? (string)$provinceId : null);
        }

        if ($emsifaProvId) {
            try {
                $response = Http::timeout(6)->get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$emsifaProvId}.json");
                if ($response->successful() && is_array($response->json()) && count($response->json()) > 0) {
                    $results = [];
                    $staticMapJatim = [
                        'bangkalan' => 1, 'banyuwangi' => 19, 'blitar' => 36, 'bojonegoro' => 45,
                        'bondowoso' => 54, 'batu' => 80, 'gresik' => 92, 'jember' => 118,
                        'jombang' => 119, 'kediri' => 155, 'lamongan' => 172, 'lumajang' => 178,
                        'madiun' => 179, 'magetan' => 185, 'malang' => 190, 'mojokerto' => 204,
                        'nganjuk' => 218, 'ngawi' => 219, 'pacitan' => 232, 'pamekasan' => 236,
                        'pasuruan' => 239, 'ponorogo' => 243, 'probolinggo' => 254, 'sampang' => 273,
                        'sidoarjo' => 288, 'situbondo' => 290, 'sumenep' => 295, 'surabaya' => 304,
                        'trenggalek' => 311, 'tuban' => 317, 'tulungagung' => 318
                    ];

                    foreach ($response->json() as $item) {
                        $rawName = $item['name'];
                        $type = (str_starts_with(strtoupper($rawName), 'KOTA')) ? 'Kota' : 'Kabupaten';
                        $cleanName = trim(preg_replace('/^(kota|kabupaten|kab\.)\s+/i', '', $rawName));
                        $formattedName = ucwords(strtolower($cleanName));
                        $lowerClean = strtolower($cleanName);

                        $rajaCityId = ($emsifaProvId === '35' ? ($staticMapJatim[$lowerClean] ?? null) : null) ?? $item['id'];

                        $results[] = [
                            'city_id'   => (string)$rajaCityId,
                            'emsifa_id' => $item['id'],
                            'city_name' => $formattedName,
                            'type'      => $type,
                        ];
                    }

                    Cache::put($cacheKey, $results, now()->addHours(24));
                    return response()->json($results);
                }
            } catch (\Exception $e) {
                Log::warning('EMSIFA Cities API error for prov ' . $provinceId . ': ' . $e->getMessage());
            }
        }

        // Hanya kembalikan static Jawa Timur jika memang provinsi Jawa Timur (ID 18 di Komerce / 35 EMSIFA)
        if ($emsifaProvId === '35' || (string)$provinceId === '18' || str_contains(strtolower($provinceName), 'jawa timur')) {
            return response()->json(self::$staticCitiesJatim);
        }

        return response()->json([]);
    }

    // =========================================================
    // DISTRICTS (Kecamatan) — try API with EMSIFA fallback
    // =========================================================
    public function districts(Request $request, $cityId)
    {
        $cityName   = $request->query('city_name');
        $provinceId = $request->query('province_id');

        $cacheKey = 'rajaongkir_districts_' . $cityId . '_' . md5($cityName ?? '');
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return response()->json($cached);
        }

        $apiKey = $this->getTariffApiKey();
        $v1Key  = $this->getRajaOngkirV1FallbackKey();
        $isLive = $this->isLiveMode();

        if ($apiKey || $v1Key) {
            try {
                $response = null;
                if ($isLive && $apiKey) {
                    $response = Http::withoutVerifying()
                                    ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                                    ->timeout(6)
                                    ->withHeaders([
                                        'x-api-key'  => $apiKey,
                                        'Accept'     => 'application/json',
                                        'User-Agent' => 'Mozilla/5.0',
                                    ])
                                    ->get('https://api.collaborator.komerce.id/tariff/api/v1/destination', [
                                        'city_id' => $cityId,
                                        'type'    => 'subdistrict',
                                    ]);
                }

                if ((!$response || !$response->successful() || empty($response->json('data'))) && ($v1Key ?: $apiKey)) {
                    $response = $this->requestRajaOngkirV1('GET', 'destination/subdistrict/' . $cityId, [], $v1Key ?: $apiKey);
                }

                $json = $response ? $response->json() : [];

                if ($response && $response->successful() && isset($json['data']) && count($json['data']) > 0) {
                    $results = array_map(function($item) {
                        return [
                            'district_id'   => $item['id'] ?? $item['subdistrict_id'] ?? $item['district_id'] ?? '',
                            'district_name' => $item['name'] ?? $item['subdistrict_name'] ?? $item['district_name'] ?? '',
                            'postal_code'   => $item['postal_code'] ?? $item['zip_code'] ?? '',
                        ];
                    }, $json['data']);

                    Cache::put($cacheKey, $results, now()->addHours(24));
                    return response()->json($results);
                }
            } catch (\Exception $e) {
                Log::warning('Komerce Districts API error for city ' . $cityId . ': ' . $e->getMessage());
            }
        }

        // Fallback: EMSIFA API (https://www.emsifa.com/api-wilayah-indonesia)
        $emsifaData = $this->resolveEmsifaDistricts($cityId, $cityName, $provinceId);
        if (!empty($emsifaData)) {
            $results = array_map(function($item) {
                return [
                    'district_id'   => $item['id'],
                    'district_name' => ucwords(strtolower($item['name'])),
                    'postal_code'   => '',
                ];
            }, $emsifaData);

            Cache::put($cacheKey, $results, now()->addHours(24));
            return response()->json($results);
        }

        return response()->json([]);
    }

    private function resolveEmsifaDistricts($cityId, $cityName = null, $provinceId = null): array
    {
        // 1. Direct try with $cityId
        try {
            $resDirect = Http::timeout(5)->get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$cityId}.json");
            if ($resDirect->successful() && is_array($resDirect->json()) && count($resDirect->json()) > 0) {
                return $resDirect->json();
            }
        } catch (\Exception $e) {}

        // 2. Map Komerce province IDs to EMSIFA province IDs
        $provMap = self::$komerceToEmsifaMap;

        // Komerce province_id bisa berbeda dengan ID RajaOngkir lama (mis. 18=Jawa Timur di Komerce vs Lampung di lama),
        // sehingga jika provinsi utama tidak cocok dengan nama kota, lanjutkan pencarian ke semua provinsi EMSIFA.
        $emsifaProvId = $provMap[(string)$provinceId] ?? null;
        $allProvs = array_values(array_unique(array_values($provMap)));
        $searchProvinces = $emsifaProvId
            ? array_values(array_unique(array_merge([$emsifaProvId], $allProvs)))
            : $allProvs;

        $rawCityLower = strtolower(trim((string) ($cityName ?? '')));
        $cleanCityName = trim(preg_replace('/^(kota|kabupaten|kab\.)\s+/i', '', $cityName ?? ''));
        $wantsKota = str_starts_with($rawCityLower, 'kota ');
        $wantsKab  = str_starts_with($rawCityLower, 'kab');

        // Cek cache lookup regency_id agar cepat
        $regCacheKey = 'emsifa_reg_id_' . md5($rawCityLower);
        $cachedRegId = $rawCityLower ? Cache::get($regCacheKey) : null;
        if ($cachedRegId) {
            try {
                $resDist = Http::timeout(5)->get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$cachedRegId}.json");
                if ($resDist->successful() && is_array($resDist->json()) && count($resDist->json()) > 0) {
                    return $resDist->json();
                }
            } catch (\Exception $e) {}
        }

        foreach ($searchProvinces as $emsProv) {
            try {
                $resReg = Http::timeout(5)->get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$emsProv}.json");
                if ($resReg->successful() && is_array($resReg->json())) {
                    $fallbackRegId = null;
                    foreach ($resReg->json() as $reg) {
                        $regLower = strtolower($reg['name'] ?? '');
                        $cleanRegName = trim(preg_replace('/^(kota|kabupaten|kab\.)\s+/i', '', $reg['name']));
                        if ($cleanCityName && strcasecmp($cleanRegName, $cleanCityName) === 0) {
                            $isRegKota = str_starts_with($regLower, 'kota ');
                            if (($wantsKota && $isRegKota) || ($wantsKab && !$isRegKota) || (!$wantsKota && !$wantsKab)) {
                                Cache::put($regCacheKey, $reg['id'], now()->addDays(7));
                                $resDist = Http::timeout(5)->get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$reg['id']}.json");
                                if ($resDist->successful() && is_array($resDist->json()) && count($resDist->json()) > 0) {
                                    return $resDist->json();
                                }
                            }
                            $fallbackRegId = $fallbackRegId ?? $reg['id'];
                        } elseif (!$fallbackRegId && $cleanCityName && (stristr($cleanRegName, $cleanCityName) || stristr($cleanCityName, $cleanRegName))) {
                            $fallbackRegId = $reg['id'];
                        }
                    }
                    if ($fallbackRegId) {
                        Cache::put($regCacheKey, $fallbackRegId, now()->addDays(7));
                        $resDist = Http::timeout(5)->get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$fallbackRegId}.json");
                        if ($resDist->successful() && is_array($resDist->json()) && count($resDist->json()) > 0) {
                            return $resDist->json();
                        }
                    }
                }
            } catch (\Exception $e) {}
        }

        return [];
    }

    // =========================================================
    // SUBDISTRICTS / VILLAGES (Kelurahan / Desa & Kode Pos)
    // =========================================================
    public function subdistricts(Request $request, $districtId)
    {
        $districtName = trim((string) $request->query('district_name', ''));
        $cityName     = trim((string) $request->query('city_name', ''));
        $provinceId   = $request->query('province_id');
        $cityId       = $request->query('city_id');

        $cacheKey = 'rajaongkir_subdistricts_' . $districtId . '_' . md5($districtName . '|' . $cityName);
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return response()->json($cached);
        }

        $fetchVillages = function ($emsifaDistrictId) {
            try {
                $response = Http::timeout(6)->get("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$emsifaDistrictId}.json");
                if ($response->successful() && is_array($response->json()) && count($response->json()) > 0) {
                    return array_map(function ($item) {
                        return [
                            'village_id'   => $item['id'],
                            'village_name' => ucwords(strtolower($item['name'])),
                            'district_id'  => $item['district_id'] ?? '',
                        ];
                    }, $response->json());
                }
            } catch (\Exception $e) {
                Log::warning('Subdistricts API error for district ' . $emsifaDistrictId . ': ' . $e->getMessage());
            }
            return [];
        };

        // 1. Jika sudah 7-digit EMSIFA ID, langsung fetch
        if (strlen((string) $districtId) >= 7) {
            $direct = $fetchVillages($districtId);
            if (!empty($direct)) {
                Cache::put($cacheKey, $direct, now()->addHours(24));
                return response()->json($direct);
            }
        }

        // 2. Resolusi EMSIFA district ID dari nama kecamatan & nama kota (jika districtId berasal dari Komerce)
        if ($districtName !== '') {
            $emsifaDistricts = $this->resolveEmsifaDistricts($cityId ?: $districtId, $cityName, $provinceId);
            $cleanTargetDist = trim(preg_replace('/^(kecamatan|kec\.?)\s+/i', '', strtolower($districtName)));
            $matchedId = null;

            foreach ($emsifaDistricts as $ed) {
                $edName = trim(preg_replace('/^(kecamatan|kec\.?)\s+/i', '', strtolower($ed['name'] ?? '')));
                if ($edName === $cleanTargetDist) {
                    $matchedId = $ed['id'];
                    break;
                }
            }
            if (!$matchedId) {
                foreach ($emsifaDistricts as $ed) {
                    $edName = trim(preg_replace('/^(kecamatan|kec\.?)\s+/i', '', strtolower($ed['name'] ?? '')));
                    if ($edName && (str_contains($edName, $cleanTargetDist) || str_contains($cleanTargetDist, $edName))) {
                        $matchedId = $ed['id'];
                        break;
                    }
                }
            }

            if ($matchedId) {
                $villages = $fetchVillages($matchedId);
                if (!empty($villages)) {
                    Cache::put($cacheKey, $villages, now()->addHours(24));
                    return response()->json($villages);
                }
            }
        }

        // 3. Fallback terakhir langsung coba $districtId
        $fallback = $fetchVillages($districtId);
        if (!empty($fallback)) {
            Cache::put($cacheKey, $fallback, now()->addHours(24));
            return response()->json($fallback);
        }

        return response()->json([]);
    }

    /**
     * Resolusi Komerce city_id dari nama kota agar ongkir akurat meskipun profil menyimpan ID lama (304 / EMSIFA).
     */
    private function resolveKomerceCityIdByName(string $cityName, ?string $apiKey, bool $isLive): ?int
    {
        $cleanTarget = trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', strtolower($cityName)));
        if (!$cleanTarget || !$apiKey) return null;

        $cacheKey = 'komerce_city_lookup_' . ($isLive ? 'live_' : 'sb_') . md5($cleanTarget);
        $cached = Cache::get($cacheKey);
        if ($cached) return (int) $cached;

        try {
            if (!$isLive) {
                $provRes = Http::withoutVerifying()->timeout(5)
                    ->withHeaders(['key' => $apiKey, 'User-Agent' => 'Mozilla/5.0'])
                    ->get('https://rajaongkir.komerce.id/api/v1/destination/province');
                $provs = $provRes->json('data') ?? [];
                foreach ($provs as $p) {
                    $cRes = Http::withoutVerifying()->timeout(5)
                        ->withHeaders(['key' => $apiKey, 'User-Agent' => 'Mozilla/5.0'])
                        ->get('https://rajaongkir.komerce.id/api/v1/destination/city/' . ($p['id'] ?? ''));
                    foreach (($cRes->json('data') ?? []) as $c) {
                        $cName = trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', strtolower($c['name'] ?? '')));
                        if ($cName === $cleanTarget || str_contains($cName, $cleanTarget) || str_contains($cleanTarget, $cName)) {
                            $id = (int) ($c['id'] ?? 0);
                            if ($id > 0) {
                                Cache::put($cacheKey, $id, now()->addDays(7));
                                return $id;
                            }
                        }
                    }
                }
            } else {
                $res = Http::withoutVerifying()->timeout(5)
                    ->withHeaders(['x-api-key' => $apiKey, 'Accept' => 'application/json', 'User-Agent' => 'Mozilla/5.0'])
                    ->get('https://api.collaborator.komerce.id/tariff/api/v1/destination', [
                        'keyword' => $cleanTarget,
                        'type'    => 'city',
                    ]);
                $first = $res->json('data.0') ?? null;
                if ($first && !empty($first['id'])) {
                    $id = (int) $first['id'];
                    Cache::put($cacheKey, $id, now()->addDays(7));
                    return $id;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('[ONGKIR] City lookup failed for ' . $cityName . ': ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Resolusi Komerce domestic-destination ID (subdistrict/kelurahan) agar ongkir calculate/domestic-cost
     * 100% akurat sesuai tarif ekspedisi resmi (mis. Rungkut Surabaya 69288 -> Nanggalo Padang 48212 = J&T EZ Rp 46.000).
     */
    private function resolveKomerceSubdistrictId(
        string $village,
        string $district,
        string $city,
        string $postal,
        ?string $apiKey,
        bool $isLive
    ): ?int {
        $v1Key = $this->getRajaOngkirV1FallbackKey() ?: $apiKey;
        if (!$apiKey && !$v1Key) return null;

        $cleanCity     = trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', $city));
        $cleanDistrict = trim(preg_replace('/^(kecamatan|kec\.?)\s+/i', '', $district));
        $cleanVillage  = trim(preg_replace('/^(kelurahan|kel\.?|desa)\s+/i', '', $village));
        $cleanPostal   = preg_replace('/\D+/', '', $postal);

        if (!$cleanCity && !$cleanDistrict && !$cleanVillage && strlen($cleanPostal) < 5) {
            return null;
        }

        $cacheKey = 'komerce_subdest_v2_' . md5(strtolower("{$cleanVillage}|{$cleanDistrict}|{$cleanCity}|{$cleanPostal}"));
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return (int) $cached;
        }

        $queries = array_values(array_unique(array_filter([
            strlen($cleanPostal) === 5 ? $cleanPostal : '',
            trim("{$cleanVillage} {$cleanDistrict} {$cleanCity}"),
            trim("{$cleanDistrict} {$cleanCity}"),
            trim("{$cleanDistrict} {$cleanVillage}"),
            $cleanCity,
        ])));

        $scoreItem = function (array $item) use ($cleanCity, $cleanDistrict, $cleanVillage, $cleanPostal): int {
            $cName = strtolower(trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', (string) ($item['city_name'] ?? ''))));
            $dName = strtolower(trim((string) ($item['district_name'] ?? '')));
            $sName = strtolower(trim((string) ($item['subdistrict_name'] ?? '')));
            $zip   = preg_replace('/\D+/', '', (string) ($item['zip_code'] ?? $item['postal_code'] ?? ''));

            // Hindari false positive seperti "MALANGAN, SUKOHARJO" ketika mencari "Kota Malang"
            if ($cleanCity !== '' && $cName !== '' && !str_contains($cName, strtolower($cleanCity)) && !str_contains(strtolower($cleanCity), $cName)) {
                return -100;
            }

            $score = 0;
            if ($cleanCity !== '' && $cName !== '') {
                $score += ($cName === strtolower($cleanCity)) ? 40 : 25;
            }
            if ($cleanDistrict !== '' && $dName !== '' && str_contains($dName, strtolower($cleanDistrict))) {
                $score += 40;
            }
            if ($cleanVillage !== '' && $sName !== '' && str_contains($sName, strtolower($cleanVillage))) {
                $score += 20;
            }
            if (strlen($cleanPostal) === 5 && $zip === $cleanPostal) {
                $score += 30;
            }
            return $score;
        };

        try {
            foreach ($queries as $q) {
                $res = null;
                if ($isLive && $apiKey) {
                    $res = Http::withoutVerifying()
                        ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                        ->timeout(6)
                        ->withHeaders(['x-api-key' => $apiKey, 'Accept' => 'application/json', 'User-Agent' => 'Mozilla/5.0'])
                        ->get('https://api.collaborator.komerce.id/tariff/api/v1/destination/search', ['keyword' => $q]);
                }

                // Fallback otomatis ke RajaOngkir V1 domestic-destination jika sandbox atau live gagal/401
                if ((!$res || !$res->successful() || empty($res->json('data'))) && $v1Key) {
                    $res = $this->requestRajaOngkirV1('GET', 'destination/domestic-destination', ['search' => $q, 'limit' => 10], $v1Key);
                }

                $items = ($res && $res->successful()) ? ($res->json('data') ?? []) : [];
                if (empty($items) || !is_array($items)) {
                    continue;
                }

                usort($items, fn($a, $b) => $scoreItem((array) $b) <=> $scoreItem((array) $a));
                $best = (array) $items[0];
                $bestScore = $scoreItem($best);

                if ($bestScore >= 25 || (count($items) === 1 && $bestScore >= 0)) {
                    $id = (int) ($best['id'] ?? $best['subdistrict_id'] ?? 0);
                    if ($id > 0) {
                        Cache::put($cacheKey, $id, now()->addDays(7));
                        return $id;
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('[ONGKIR] Subdistrict domestic-destination lookup failed: ' . $e->getMessage());
        }

        return null;
    }

    // =========================================================
    // COST — try API, graceful fallback with manual cost option
    // =========================================================
    public function cost(Request $request)
    {
        $request->validate([
            'destination'          => 'required|integer',
            'weight'               => 'required|integer|min:1',
            'courier'              => 'required|string',
            'origin'               => 'nullable|integer',
            'seller_id'            => 'nullable|integer',
            'creator_id'           => 'nullable|integer',
            'destination_name'     => 'nullable|string|max:120',
            'destination_province' => 'nullable|string|max:120',
            'destination_district' => 'nullable|string|max:120',
            'destination_village'  => 'nullable|string|max:120',
            'destination_postal'   => 'nullable|string|max:20',
        ]);

        // Intercept Custom Courier (Kurir Toko)
        if (strtolower($request->courier) === 'custom') {
            Log::info('[ONGKIR] Menggunakan Kurir Toko (Manual)');
            return response()->json([
                'manual'      => true,
                'message'     => 'Menggunakan Kurir Toko. Ongkir dikonfirmasi manual oleh Admin.',
                'debug_error' => 'custom_courier'
            ]);
        }

        $apiKey = $this->getTariffApiKey();
        $v1Key  = $this->getRajaOngkirV1FallbackKey();
        $isLive = $this->isLiveMode();

        // Resolve origin kota/kecamatan pengirim (juga diperlukan untuk zona fallback jika API key kosong)
        $origin = (int) $request->input('origin', 0);
        $sellerProfile = null;
        if ($request->filled('creator_id')) {
            $sellerProfile = \App\Models\CreatorProfile::find((int) $request->input('creator_id'));
        } elseif ($request->filled('seller_id')) {
            $sellerProfile = \App\Models\CreatorProfile::where('user_id', (int) $request->input('seller_id'))->first();
        } else {
            try {
                $cartItems = app(\App\Services\CartService::class)->getItems();
                $firstItem = $cartItems->first(fn($i) => !empty($i->product?->seller_id));
                if ($firstItem && $firstItem->product?->seller_id) {
                    $sellerProfile = \App\Models\CreatorProfile::where('user_id', $firstItem->product->seller_id)->first();
                }
            } catch (\Throwable $e) {}
        }

        $originProvince = (string) ($sellerProfile->province_name ?? 'Jawa Timur');
        $originCity     = (string) ($sellerProfile->city_name ?? $sellerProfile->city ?? 'Kota Surabaya');
        $destCity       = (string) $request->input('destination_name', '');
        $destProvince   = (string) $request->input('destination_province', '');
        $destDist       = (string) $request->input('destination_district', '');
        $destVill       = (string) $request->input('destination_village', '');
        $destPostal     = (string) $request->input('destination_postal', '');

        if (!$apiKey && !$v1Key) {
            Log::warning('[ONGKIR] Tariff API Key belum dikonfigurasi. Menggunakan estimasi zona ongkir.');
            return response()->json($this->getFallbackShippingOptions(
                $request->courier,
                (int) $request->weight,
                true,
                $originProvince,
                $originCity,
                $destProvince,
                $destCity
            ));
        }

        if (!$origin && $sellerProfile) {
            $sellerCity = (string) ($sellerProfile->city_name ?? $sellerProfile->city ?? '');
            $sellerDist = (string) ($sellerProfile->subdistrict_name ?? '');
            $sellerVill = (string) ($sellerProfile->village_name ?? '');
            $sellerPost = (string) ($sellerProfile->postal_code ?? '');

            $resolvedSubOrigin = $this->resolveKomerceSubdistrictId(
                $sellerVill,
                $sellerDist,
                $sellerCity,
                $sellerPost,
                $apiKey,
                $isLive
            );
            if ($resolvedSubOrigin) {
                $origin = $resolvedSubOrigin;
            }

            if (!$origin) {
                $origin = (int) ($isLive
                    ? ($sellerProfile->raja_district_id ?: $sellerProfile->raja_city_id ?: 0)
                    : ($sellerProfile->raja_city_id ?: 0));
            }

            if ((!$origin || (!$isLive && ($origin === 304 || $origin >= 1000))) && $sellerCity !== '') {
                $resolvedOrigin = $this->resolveKomerceCityIdByName($sellerCity, $v1Key ?: $apiKey, false);
                if ($resolvedOrigin) {
                    $origin = $resolvedOrigin;
                }
            }
        }

        if (!$origin) {
            $origin = (int) Setting::get('rajaongkir_origin_city', 0);
        }
        // Gunakan subdistrict default Surabaya (Rungkut 69288) bila tidak ada profil seller agar level origin == destination subdistrict
        if (!$origin || $origin === 304 || $origin === 577) {
            $origin = $this->resolveKomerceSubdistrictId('Kali Rungkut', 'Rungkut', 'Kota Surabaya', '60293', $apiKey, $isLive) ?: 69288;
        }

        // Resolusi destination ke subdistrict ID (domestic-destination) agar ongkir sesuai tarif riil kecamatan/kota
        $destination = (int) $request->destination;
        $resolvedSubDest = $this->resolveKomerceSubdistrictId(
            $destVill,
            $destDist,
            $destCity,
            $destPostal,
            $apiKey,
            $isLive
        );
        if ($resolvedSubDest) {
            $destination = $resolvedSubDest;
        } elseif ($destination >= 1000 && $destCity !== '') {
            $resolvedDest = $this->resolveKomerceCityIdByName($destCity, $v1Key ?: $apiKey, false);
            if ($resolvedDest) {
                $destination = $resolvedDest;
            }
        }

        Log::info('[ONGKIR] Request dikirim', [
            'mode'        => $isLive ? 'LIVE' : 'SANDBOX',
            'origin'      => $origin,
            'destination' => $destination,
            'weight'      => $request->weight,
            'courier'     => $request->courier,
        ]);

        try {
            $courierReq = strtolower(trim($request->courier));
            $queryCost = function (string $courierCode) use ($isLive, $apiKey, $v1Key, $origin, $destination, $request) {
                $res = null;
                if ($isLive && $apiKey) {
                    $res = Http::withoutVerifying()
                        ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                        ->timeout(10)
                        ->withHeaders([
                            'x-api-key'  => $apiKey,
                            'Accept'     => 'application/json',
                            'User-Agent' => 'Mozilla/5.0',
                        ])
                        ->get('https://api.collaborator.komerce.id/tariff/api/v1/calculate', [
                            'shipper_destination_id'  => $origin,
                            'receiver_destination_id' => $destination,
                            'weight'                  => max(1, (int) ceil((int) $request->weight / 1000)),
                            'item_value'              => 50000,
                            'cod'                     => 'no',
                        ]);
                }

                // Fallback otomatis ke RajaOngkir Komerce V1 jika sandbox atau Collaborator Live gagal/401/kosong
                if ((!$res || !$res->successful() || empty($res->json('data'))) && ($v1Key ?: $apiKey)) {
                    $res = $this->requestRajaOngkirV1('POST', 'calculate/domestic-cost', [
                        'origin'      => $origin,
                        'destination' => $destination,
                        'weight'      => $request->weight,
                        'courier'     => $courierCode,
                    ], $v1Key ?: $apiKey);
                }

                return $res;
            };

            $response   = $queryCost($courierReq);
            $statusCode = $response->status();
            $json       = $response->json();

            Log::info('[ONGKIR] Response diterima', [
                'http_status'   => $statusCode,
                'meta_status'   => $json['meta']['status'] ?? $json['status'] ?? null,
                'has_data'      => isset($json['data']),
                'results_count' => count($json['data'] ?? []),
            ]);

            $isApiError = ($statusCode !== 200 || isset($json['error']) || (isset($json['meta']['status']) && strtolower($json['meta']['status']) === 'error') || (isset($json['status']) && $json['status'] === false));
            $results    = (!$isApiError) ? ($json['data'] ?? $json['rajaongkir']['results'] ?? []) : [];

            // Jika kurir tertentu (mis. sicepat/tiki/anteraja) belum tersedia di sandbox Komerce (404),
            // ukur tarif rute origin->destination riil memakai JNT/JNE agar ongkir antar kota berbeda tetap akurat!
            if (empty($results)) {
                $baseRes     = $queryCost('jnt');
                $baseResults = $baseRes->successful() ? ($baseRes->json('data') ?? []) : [];
                if (empty($baseResults)) {
                    $baseRes     = $queryCost('jne');
                    $baseResults = $baseRes->successful() ? ($baseRes->json('data') ?? []) : [];
                }
                if (!empty($baseResults)) {
                    $baseCost = (int) ($baseResults[0]['cost'] ?? 15000);
                    foreach ($baseResults as $br) {
                        if (strtoupper($br['service'] ?? '') !== 'JTR') {
                            $baseCost = (int) ($br['cost'] ?? $baseCost);
                            break;
                        }
                    }
                    $cUpper = strtoupper($courierReq);
                    return response()->json([
                        ['service' => 'REG', 'description' => $cUpper . ' Reguler', 'cost' => [['value' => $baseCost, 'etd' => '2-3']]],
                        ['service' => 'EXP', 'description' => $cUpper . ' Express', 'cost' => [['value' => (int) round($baseCost * 1.45, -3), 'etd' => '1-2']]],
                    ]);
                }

                $desc = $json['meta']['message'] ?? $json['message'] ?? $json['error'] ?? "HTTP Error {$statusCode}";
                Log::warning('[ONGKIR] Error dari API Komerce/RajaOngkir (' . $desc . '). Menggunakan estimasi zona ongkir.');
                return response()->json($this->getFallbackShippingOptions(
                    $courierReq,
                    (int) $request->weight,
                    $origin !== $destination,
                    $originProvince,
                    $originCity,
                    $destProvince,
                    $destCity
                ));
            }

            // Map Komerce structure to what the frontend expects
            $EXCLUDED = ['JTR', 'JTR<130', 'JTR>130', 'JTR>200', 'JTR250', 'LITER', 'T15', 'T25', 'T60', 'TRC'];
            $allCosts = [];
            foreach ($results as $item) {
                $svc = strtoupper($item['service'] ?? '');
                if (in_array($svc, $EXCLUDED) || str_starts_with($svc, 'JTR')) continue;

                $etdRaw = trim($item['etd'] ?? '');
                $etdNum = preg_replace('/\s*days?\s*/i', '', $etdRaw);

                $allCosts[] = [
                    'service'     => $item['service'],
                    'description' => $item['description'],
                    'cost'        => [
                        [
                            'value' => $item['cost'],
                            'etd'   => $etdNum,
                        ]
                    ]
                ];
            }

            if (empty($allCosts)) {
                foreach ($results as $item) {
                    $etdRaw = trim($item['etd'] ?? '');
                    $etdNum = preg_replace('/\s*days?\s*/i', '', $etdRaw);
                    $allCosts[] = [
                        'service'     => $item['service'],
                        'description' => $item['description'],
                        'cost'        => [['value' => $item['cost'], 'etd' => $etdNum]]
                    ];
                }
            }

            Log::info('[ONGKIR] Sukses — ' . count($allCosts) . ' layanan ditemukan.');
            return response()->json($allCosts);

        } catch (\Exception $e) {
            Log::error('[ONGKIR] Exception ongkir: ' . $e->getMessage() . '. Menggunakan fallback estimasi zona.');
            return response()->json($this->getFallbackShippingOptions(
                $request->courier,
                (int) $request->weight,
                $origin !== $destination,
                $originProvince,
                $originCity,
                $destProvince,
                $destCity
            ));
        }
    }

    private function detectShippingZoneRatePerKg(string $originProv, string $originCity, string $destProv, string $destCity, bool $interCity): int
    {
        $normCity = fn($s) => trim(preg_replace('/^(kota|kabupaten|kab\.?)\s+/i', '', strtolower(trim($s))));
        $normProv = fn($s) => trim(preg_replace('/^(provinsi|daerah istimewa|dki|daerah khusus)\s+/i', '', strtolower(preg_replace('/\([^)]*\)/', '', trim($s)))));

        $oCity = $normCity($originCity);
        $dCity = $normCity($destCity);
        $oProv = $normProv($originProv);
        $dProv = $normProv($destProv);

        if ($oCity !== '' && $dCity !== '' && $oCity === $dCity) {
            return 9000; // Dalam kota yang sama
        }
        if (!$interCity && $dCity === '') {
            return 9000;
        }
        if ($oProv !== '' && $dProv !== '' && $oProv === $dProv) {
            return 13000; // Satu provinsi
        }

        $dp = $dProv . ' ' . $dCity;
        if (preg_match('/papua|sorong|manokwari|fakfak|jayapura|merauke|timika|biak|nabire|wamena/', $dp)) {
            return 125000; // Papua & Papua Barat
        }
        if (preg_match('/maluku|ambon|ternate|tidore|tual|halmahera/', $dp)) {
            return 82000; // Maluku & Maluku Utara
        }
        if (preg_match('/nusa tenggara timur|ntt|kupang|ende|maumere|labuan bajo|flores|sumba|alor|gorontalo|sulawesi utara|manado|bitung|minahasa|aceh|banda aceh|lhokseumawe|sabang|kepulauan riau|batam|tanjung pinang|bintan|karimun|kalimantan utara|tarakan|nunukan|malinau|bulungan/', $dp)) {
            return 56000; // Ujung Sumatera / Kepri / Kaltara / Sulut / Gorontalo / NTT
        }
        if (preg_match('/sulawesi|makassar|parepare|palopo|kendari|baubau|palu|mamuju|poso|bulukumba|bone/', $dp)) {
            return 50000; // Sulawesi
        }
        if (preg_match('/sumatera|sumatra|padang|medan|pekanbaru|jambi|palembang|bengkulu|bangka|belitung|pangkal pinang|bukittinggi|dumai|binjai|kalimantan|pontianak|singkawang|banjarmasin|banjarbaru|palangkaraya|samarinda|balikpapan|bontang|sampit|pangkalan bun|ketapang/', $dp)) {
            return 46000; // Sumatera & Kalimantan
        }
        if (preg_match('/lampung|bandar lampung|metro|nusa tenggara barat|ntb|mataram|bima|sumbawa|lombok/', $dp)) {
            return 35000; // Lampung & NTB
        }
        if (preg_match('/jakarta|banten|tangerang|serang|cilegon|bekasi|depok|bogor|bandung|cirebon|tasikmalaya|garut|sukabumi|karawang|semarang|solo|surakarta|magelang|yogyakarta|sleman|bantul|bali|denpasar|badung|gianyar|jawa/', $dp)) {
            return 17000; // Jawa & Bali
        }

        // Jika destinasi di luar Jawa tidak dikenal namanya, gunakan tarif aman luar pulau agar seller tidak nombok
        return ($dCity !== '' || $dProv !== '') ? 42000 : 18000;
    }

    private function getFallbackShippingOptions(
        string $courier,
        int $weight = 1000,
        bool $interCity = true,
        string $originProvince = '',
        string $originCity = '',
        string $destProvince = '',
        string $destCity = ''
    ): array {
        $kg       = max(1, (int) ceil($weight / 1000));
        $zoneRate = $this->detectShippingZoneRatePerKg($originProvince, $originCity, $destProvince, $destCity, $interCity);
        $regRate  = $zoneRate * $kg;
        $expRate  = (int) round($regRate * 1.45, -3);
        $isFar    = $zoneRate >= 40000;
        $etdReg   = $zoneRate <= 13000 ? '1-2' : ($isFar ? '3-6' : '2-3');
        $c        = strtolower(trim($courier));

        if ($c === 'jnt') {
            return [
                ['service' => 'EZ', 'description' => 'J&T Express (EZ)', 'cost' => [['value' => $regRate, 'etd' => $etdReg]]],
                ['service' => 'J&T Super', 'description' => 'J&T Express Super', 'cost' => [['value' => $expRate, 'etd' => $isFar ? '2-3' : '1-2']]],
            ];
        } elseif ($c === 'jne') {
            return [
                ['service' => 'REG', 'description' => 'JNE Reguler', 'cost' => [['value' => (int) round($regRate * 1.15, -3), 'etd' => $etdReg]]],
                ['service' => 'YES', 'description' => 'JNE Yakin Esok Sampai', 'cost' => [['value' => (int) round($regRate * 1.65, -3), 'etd' => '1-2']]],
            ];
        } elseif ($c === 'sicepat') {
            return [
                ['service' => 'REG', 'description' => 'SiCepat Reguler', 'cost' => [['value' => $regRate, 'etd' => $etdReg]]],
                ['service' => 'BEST', 'description' => 'SiCepat Besok Sampai Tujuan', 'cost' => [['value' => $expRate, 'etd' => '1-2']]],
            ];
        } elseif ($c === 'pos') {
            return [
                ['service' => 'Pos Reguler', 'description' => 'POS Indonesia Reguler', 'cost' => [['value' => (int) round($regRate * 0.95, -3), 'etd' => $isFar ? '4-7' : '2-4']]],
                ['service' => 'Pos Nextday', 'description' => 'POS Indonesia Nextday', 'cost' => [['value' => $expRate, 'etd' => '1-2']]],
            ];
        } elseif ($c === 'tiki') {
            return [
                ['service' => 'REG', 'description' => 'TIKI Reguler', 'cost' => [['value' => $regRate, 'etd' => $etdReg]]],
                ['service' => 'ONS', 'description' => 'TIKI Over Night Service', 'cost' => [['value' => $expRate, 'etd' => '1-2']]],
            ];
        } else {
            return [
                ['service' => 'REG', 'description' => strtoupper($c) . ' Layanan Reguler', 'cost' => [['value' => $regRate, 'etd' => $etdReg]]],
                ['service' => 'EXP', 'description' => strtoupper($c) . ' Layanan Ekstra Cepat', 'cost' => [['value' => $expRate, 'etd' => '1-2']]],
            ];
        }
    }
}
