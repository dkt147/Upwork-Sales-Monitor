<?php
/**
 * save_bidders.php
 * ---------------------------------------------------------------
 * AJAX endpoint. Frontend (bidder.php) calls this with the FULL
 * current `bidders` array every time it changes (add/edit/delete),
 * and this rewrites the "Bidders" sheet inside
 * assets/data/profile-bidder data.xlsx to match.
 * ---------------------------------------------------------------
 */

header('Content-Type: application/json');

require_once __DIR__ . '/excel_data.php';
require_once __DIR__ . '/excel_writer.php';

$filePath = __DIR__ . '/../assets/data/profile-bidder data.xlsx';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid or missing JSON body']);
    exit;
}

$headers = ['Bidder ID', 'Name', 'Email', 'Salary', 'Pay Day', 'Skill', 'Notes'];

$rows = [];
foreach ($input as $b) {
    $rows[] = [
        $b['id']      ?? '',
        $b['name']    ?? '',
        $b['contact'] ?? '',
        $b['salary']  ?? 0,
        $b['payDay']  ?? '',
        $b['skill']   ?? '',
        $b['notes']   ?? '',
    ];
}

$ok = excelWriteSheet($filePath, 'Bidders', $headers, $rows);

echo json_encode([
    'success' => $ok,
    'count'   => count($rows),
]);
