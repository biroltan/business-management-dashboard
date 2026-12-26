<?php
declare(strict_types=1);
require __DIR__ . '/src/Operations.php';
$app = Portfolio\demo();
echo json_encode(['mode'=>'synthetic in-memory demo','summary'=>$app->summary(),'rfqs'=>$app->rows(),
    'emails_sent'=>0,'payments_processed'=>0], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
