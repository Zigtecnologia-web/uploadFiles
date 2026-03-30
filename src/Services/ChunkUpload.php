<?php
namespace Zigtecnologia\Upload\Services;

use Zigtecnologia\Upload\Services\FileValidator;
use Zigtecnologia\Upload\Services\FileNamer;
use Zigtecnologia\Upload\Services\FileStorage;
use Exception;

class ChunkUpload
{
    public function __construct(
        private FileValidator $validator,
        private FileStorage $storage,
        private FileNamer $namer,
        private ChunkMerger $merger
    ) {}

    public function handle(
        array $file,
        string $uploadId,
        int $index,
        int $total,
        string $folder
    ): ?string
    {
        // validate chunk
        $error = $this->validator->validate($file);

        if ($error) {
            throw new Exception("Upload error: " . $error->name);
        }

        // temporary directory for chunks
        $tmpDir = $folder . '/tmp/' . $uploadId;

        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }

        // save chunk
        $chunkPath = $tmpDir . '/chunk_' . $index . '.part';
        $this->storage->save($file, $chunkPath);

        // verify how many chunks have been uploaded
        $uploadedChunks = glob($tmpDir . '/chunk_*.part');
        $count = count($uploadedChunks);

        // no precipitation: if not all chunks are uploaded, return null
        if ($count < $total) {
            return null;
        }

        $originalName = $_POST['filename'] ?? $file['name'];
        $finalPath = $this->namer->generate($originalName, $folder);

        // merge chunks into final file
        $this->merger->merge($tmpDir, $finalPath, $total);

        return $finalPath;
    }
}