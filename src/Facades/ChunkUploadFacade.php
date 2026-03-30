<?php
namespace Zigtecnologia\Upload\Facades;

use Zigtecnologia\Upload\Services\ChunkUpload;
use Zigtecnologia\Upload\Services\ChunkMerger;
use Zigtecnologia\Upload\Services\FileNamer;
use Zigtecnologia\Upload\Services\FileStorage;
use Zigtecnologia\Upload\Traits\FileValidator;

class ChunkUploadFacade
{
    use FileValidator;

    private string $folder = 'uploads';

    private string $uploadId;
    private int $index;
    private int $total;

    public static function make(): static
    {
        return new static();
    }

    public function folder(string $folder): static
    {
        $this->folder = trim($folder, '/');
        return $this;
    }

    public function chunk(string $uploadId, int $index, int $total): static
    {
        $this->uploadId = $uploadId;
        $this->index = $index;
        $this->total = $total;

        return $this;
    }

    public function upload(array $file): ?string
    {
        $namer = new FileNamer();
        $storage = new FileStorage();

        $chunkUpload = new ChunkUpload(
            $this->getFileValidator(),
            $storage,
            $namer,
            new ChunkMerger()
        );

        return $chunkUpload->handle(
            $file,
            $this->uploadId,
            $this->index,
            $this->total,
            $this->folder
        );
    }
}