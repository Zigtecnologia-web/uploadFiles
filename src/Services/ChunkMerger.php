<?php

namespace Zigtecnologia\Upload\Services;

use Exception;

class ChunkMerger
{
    public function merge(string $tmpDir, string $finalPath, int $total): void
    {
        $output = fopen($finalPath, 'wb');

        for ($i = 0; $i < $total; $i++) {
            $chunkFile = $tmpDir . '/chunk_' . $i . '.part';

            if (!file_exists($chunkFile)) {
                throw new Exception("Chunk {$i} faltando");
            }

            $input = fopen($chunkFile, 'rb');
            stream_copy_to_stream($input, $output);
            fclose($input);
        }

        fclose($output);

        // clean up temporary chunk files
        foreach (glob($tmpDir . '/*.part') as $file) {
            unlink($file);
        }

        rmdir($tmpDir);
    }
}
