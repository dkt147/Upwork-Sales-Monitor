<?php
/**
 * save_profiles.php
 * ---------------------------------------------------------------
 * AJAX endpoint. Frontend (profile.php) calls this with the FULL
 * current `profiles` array every time it changes (add/edit/delete/
 * proposal update), and this rewrites the "Profiles" sheet inside
 * assets/data/profile-bidder data.xlsx to match.
 *
 * Note: the `proposals` sub-list (proposal history per profile) has
 * no column in the spreadsheet, so it is not written back to Excel —
 * it continues to live in localStorage only, same as before.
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

$headers = ['Profile ID', 'Profile Name', 'Niche', 'Bidder ID', 'Start Date', 'Deal Amount', 'Payment Date', 'Due Date', 'Status', 'URL', 'Notes'];

$rows = [];
foreach ($input as $p) {
    $rows[] = [
        $p['id']          ?? '',
        $p['name']        ?? '',
        $p['niche']       ?? '',
        $p['bidderId']    ?? '',
        $p['startDate']   ?? '',
        $p['dealAmount']  ?? 0,
        $p['paymentDate'] ?? '',
        $p['dueDate']     ?? '',
        ucfirst($p['status'] ?? ''),
        $p['url']         ?? '',
        $p['notes']       ?? '',
    ];
}

$ok = excelWriteSheet($filePath, 'Profiles', $headers, $rows);

echo json_encode([
    'success' => $ok,
    'count'   => count($rows),
]);
