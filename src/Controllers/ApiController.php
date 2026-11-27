<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Recipe;
use App\Support\Auth;

/** JSON endpoint used by the Fetch API live search. */
final class ApiController {
    public function search(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            exit('GET required');
        }

        header('Content-Type: application/json; charset=utf-8');

        try {
            $q = trim((string)($_GET['q'] ?? ''));
            $results = $q === '' ? [] : Recipe::search(Auth::id(), $q);
            echo json_encode(['ok' => true, 'query' => $q, 'results' => $results], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            error_log('Recipe search failed: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Search is temporarily unavailable.']);
        }
        exit;
    }
}
