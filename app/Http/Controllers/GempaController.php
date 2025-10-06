<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GempaController extends Controller
{
    private string $baseUrl = 'https://data.bmkg.go.id/DataMKG/TEWS';

    public function index(Request $request)
    {

        $latest = $this->fetchJson('autogempa.json')['Infogempa']['gempa'] ?? [];


        $keyword = trim((string)$request->query('keyword', ''));
        $minMag  = $request->query('minMag');
        $maxMag  = $request->query('maxMag');


        $results = null;
        $hasFilter = ($keyword !== '') || $minMag !== null || $maxMag !== null;

        if ($hasFilter) {
            $list = $this->fetchJson('gempaterkini.json')['Infogempa']['gempa'] ?? [];
            $results = collect($list)->filter(function ($g) use ($keyword, $minMag, $maxMag) {
                $okKeyword = $keyword === '' || stripos($g['Wilayah'] ?? '', $keyword) !== false;
                $mag = isset($g['Magnitude']) ? (float)$g['Magnitude'] : null;
                $okMin = ($minMag === null || $minMag === '') ? true : ($mag !== null && $mag >= (float)$minMag);
                $okMax = ($maxMag === null || $maxMag === '') ? true : ($mag !== null && $mag <= (float)$maxMag);
                return $okKeyword && $okMin && $okMax;
            })->values()->all();
        }

        return view('gempa.index', [
            'latest'  => $latest,
            'results' => $results,
            'keyword' => $keyword,
            'minMag'  => $minMag,
            'maxMag'  => $maxMag,
        ]);
    }

    private function fetchJson(string $file)
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($file, '/');
        return Cache::remember("bmkg:$file", now()->addSeconds(30), function () use ($url) {
            $resp = Http::withHeaders([
                'User-Agent' => 'LaravelBMKGClient/1.0',
                'Accept'     => 'application/json',
            ])->timeout(10)->get($url);
            if (!$resp->ok()) return [];
            return $resp->json() ?? [];
        });
    }
}
