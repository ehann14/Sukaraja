<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class BatasWilayah
{
    /**
     * Terima JSON [[lat, lng], ...] atau GeoJSON (Polygon / MultiPolygon /
     * Feature / FeatureCollection), kembalikan [[lat, lng], ...] yang sudah
     * dicek, atau null bila kosong.
     *
     * @return array<int, array{0: float, 1: float}>|null
     */
    public static function normalisasi(?string $mentah): ?array
    {
        $mentah = trim((string) $mentah);
        if ($mentah === '') {
            return null;
        }

        $salah = fn (string $pesan) => ValidationException::withMessages(['batas_wilayah' => $pesan]);

        $data = json_decode($mentah, true);
        if (! is_array($data)) {
            throw $salah('Format batas wilayah tidak valid.');
        }

        $geojson = isset($data['type']);
        $cincin = $geojson ? self::cincinGeojson($data) : $data;
        if (! is_array($cincin)) {
            throw $salah('GeoJSON harus berisi bentuk Polygon.');
        }

        $titik = [];
        foreach ($cincin as $p) {
            if (! is_array($p) || count($p) < 2 || ! is_numeric($p[0]) || ! is_numeric($p[1])) {
                throw $salah('Titik batas wilayah tidak valid.');
            }

            // GeoJSON menulis [longitude, latitude]; kita simpan [latitude, longitude].
            [$lat, $lng] = $geojson ? [(float) $p[1], (float) $p[0]] : [(float) $p[0], (float) $p[1]];

            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                throw $salah('Koordinat di luar jangkauan peta.');
            }

            $titik[] = [round($lat, 6), round($lng, 6)];
        }

        // Titik penutup (sama dengan titik pertama) tidak perlu disimpan.
        if (count($titik) > 1 && $titik[0] === $titik[count($titik) - 1]) {
            array_pop($titik);
        }

        if (count($titik) < 3) {
            throw $salah('Batas wilayah minimal terdiri dari 3 titik.');
        }

        if (count($titik) > 5000) {
            throw $salah('Titik batas wilayah terlalu banyak (maksimal 5000).');
        }

        return $titik;
    }

    /** Ambil cincin terluar polygon pertama dari GeoJSON. */
    private static function cincinGeojson(array $g): ?array
    {
        if (($g['type'] ?? null) === 'FeatureCollection') {
            $g = $g['features'][0] ?? [];
        }

        if (($g['type'] ?? null) === 'Feature') {
            $g = $g['geometry'] ?? [];
        }

        return match ($g['type'] ?? null) {
            'Polygon' => $g['coordinates'][0] ?? null,
            'MultiPolygon' => $g['coordinates'][0][0] ?? null,
            default => null,
        };
    }
}