<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PresensiService
{
    protected string $apiUrl;
    protected string $apiToken;

    public function __construct()
    {
        $this->apiUrl = config('services.presensi.url');
        $this->apiToken = config('services.presensi.token');
    }

    /**
     * Mengambil data rekapitulasi presensi dari API.
     * Mengembalikan seluruh objek Response untuk penanganan error yang lebih baik.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return Response
     */
    public function getResumeRekapitulasi(Carbon $startDate, Carbon $endDate): Response
    {
        $start = $startDate->format('Y-m-d');
        $end = $endDate->format('Y-m-d');

        $fullUrl = "{$this->apiUrl}/presensi/get-resume-rekapitulasi?start_date={$start}&end_date={$end}&bid=all&id_ruangan=all&search";

        try {
            return Http::withToken($this->apiToken)->get($fullUrl);
        } catch (\Exception $e) {
            Log::error('Koneksi ke API Presensi gagal.', [
                'message' => $e->getMessage(),
            ]);
            return new Response(new \GuzzleHttp\Psr7\Response(500, [], json_encode(['message' => 'Gagal terhubung ke server API Presensi. ' . $e->getMessage()])));
        }
    }
}