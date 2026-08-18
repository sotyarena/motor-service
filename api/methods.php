<?php
/**
 * API endpoint untuk belajar berbagai HTTP request method.
 * Kirim request dengan method berbeda menggunakan curl untuk mendapatkan flag.
 *
 * Contoh:
 *   curl -X GET http://localhost/motor-service/api/methods.php
 *   curl -X HEAD http://localhost/motor-service/api/methods.php
 *   curl -X OPTIONS http://localhost/motor-service/api/methods.php
 *   curl -X PUT http://localhost/motor-service/api/methods.php -d '{"secret":"test"}'
 *   curl -X DELETE http://localhost/motor-service/api/methods.php
 */

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

$responses = [
    'GET' => [
        'message' => 'GET request diterima. Method ini digunakan untuk mengambil data.',
        'flag' => 'KJ{ini-adalah-http-get-method}'
    ],
    'HEAD' => [
        'message' => 'HEAD request diterima. Method ini sama seperti GET tapi tanpa body response.',
        'flag' => 'KJ{hanya-menampilkan-HEAD-saja}'
    ],
    'OPTIONS' => [
        'message' => 'OPTIONS request diterima. Method ini digunakan untuk mengetahui method yang didukung server.',
        'allowed_methods' => ['GET', 'HEAD', 'OPTIONS', 'PUT', 'DELETE'],
        'flag' => 'KJ{http-options-method}'
    ],
    'PUT' => [
        'message' => 'PUT request diterima. Method ini digunakan untuk mengirim data untuk membuat/update resource.',
        'flag' => 'KJ{http-put-method-untuk-mengirim-data}'
    ],
    'DELETE' => [
        'message' => 'DELETE request diterima. Method ini digunakan untuk menghapus resource.',
        'flag' => 'KJ{http-delete-method}'
    ],
];

if (isset($responses[$method])) {
    $response = $responses[$method];

    // Untuk HEAD, hanya kirim header tanpa body
    if ($method === 'HEAD') {
        header('X-Flag: ' . $response['flag']);
        header('X-Message: ' . $response['message']);
        exit;
    }

    http_response_code(200);
    echo json_encode($response, JSON_PRETTY_PRINT);
} else {
    http_response_code(405);
    echo json_encode([
        'error' => 'Method not allowed',
        'hint' => 'Coba gunakan method: GET, HEAD, OPTIONS, PUT, atau DELETE',
        'flag' => 'KJ{method-not-allowed}'
    ], JSON_PRETTY_PRINT);
}
