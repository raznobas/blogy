<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/db_helpers.php';
require __DIR__ . '/seed_data.php';

$projectRoot = project_root_path();
$seedDirectory = $projectRoot . '/database/seeds';
$flags = array_slice($argv ?? [], 1);
$checkIdempotent = in_array('--check-idempotent', $flags, true);

if (!is_dir($seedDirectory)) {
    fwrite(STDERR, "Seed directory not found: {$seedDirectory}" . PHP_EOL);
    exit(1);
}

try {
    $pdo = create_pdo_connection();
    $files = seed_files($seedDirectory);

    $runOnce = function () use ($pdo, $files): void {
        $pdo->beginTransaction();

        try {
            foreach ($files as $file) {
                execute_seed_file($pdo, $file);
                echo 'APPLIED ' . basename($file) . PHP_EOL;
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw new RuntimeException('Seed execution failed: ' . $exception->getMessage(), 0, $exception);
        }
    };

    $runOnce();

    if ($checkIdempotent) {
        $countsAfterFirstRun = current_seed_counts($pdo);
        $runOnce();
        $countsAfterSecondRun = current_seed_counts($pdo);

        $sameCounts = $countsAfterFirstRun === $countsAfterSecondRun;

        echo 'Idempotency check: ' . ($sameCounts ? 'PASSED' : 'FAILED') . PHP_EOL;
        echo 'First run counts: ' . json_encode($countsAfterFirstRun, JSON_THROW_ON_ERROR) . PHP_EOL;
        echo 'Second run counts: ' . json_encode($countsAfterSecondRun, JSON_THROW_ON_ERROR) . PHP_EOL;

        if (!$sameCounts) {
            exit(1);
        }
    }

    exit(0);
} catch (Throwable $exception) {
    fwrite(STDERR, 'ERROR: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
