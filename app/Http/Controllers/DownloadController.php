<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function downloadFile(Request $request)
    {
        $url = $request->query('link');

        if (!$url) {
            return response()->json(['message' => 'Link is required'], 400);
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ])->timeout(8)->get($url);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'REMOTE_FETCH_FAILED',
                    'link' => $url,
                ], 422);
            }

            $contentType = $response->header('Content-Type', 'application/octet-stream');

            $filename = basename(parse_url($url, PHP_URL_PATH)) ?: 'download.bin';

            return response($response->body(), 200)
                ->header('Content-Type', $contentType)
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {

            return response()->json([
                'message' => 'REMOTE_FETCH_EXCEPTION',
                'link' => $url,
            ], 422);
        }
    }
}
