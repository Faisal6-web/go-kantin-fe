<?php
use App\Services\KepadatanService;

require_once __DIR__ . '/../../config/response.php';
require_once __DIR__ . '/../../config/cors.php';

handleCors();

/*
 * GET /api/antrian/kepadatan
 * Kepadatan antrian slot 30 menit saat ini (pesanan aktif / kapasitas 20).
 */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(405, ['message' => 'Method tidak diizinkan']);
}

$tanggal = isset($_GET['tanggal']) && is_string($_GET['tanggal']) ? trim($_GET['tanggal']) : null;
if ($tanggal !== null && $tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    jsonResponse(400, ['message' => 'Format tanggal harus YYYY-MM-DD.']);
}

$tanggal = isset($_GET['tanggal']) && is_string($_GET['tanggal']) ? trim($_GET['tanggal']) : null;
if ($tanggal !== null && $tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    jsonResponse(400, ['message' => 'Format tanggal harus YYYY-MM-DD.']);
}