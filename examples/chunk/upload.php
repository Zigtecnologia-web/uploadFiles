
<?php
require '../../vendor/autoload.php';

use Zigtecnologia\Upload\Facades\ChunkUploadFacade;

header('Content-Type: application/json');

$uploadId = $_POST['uploadId'] ?? null;
$index    = isset($_POST['index']) ? (int) $_POST['index'] : null;
$total    = isset($_POST['total']) ? (int) $_POST['total'] : null;

if (!$uploadId || $index === null || $total === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid data']);
    exit;
}

try {
    $result = ChunkUploadFacade::make()
        ->maxSize(10)
        ->folder('../../uploads')
        ->chunk($uploadId, $index, $total)
        ->upload($_FILES['file']);

    echo json_encode([
        'success' => true,
        'completed' => $result !== null,
        'path' => $result
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage()
    ]);
}


