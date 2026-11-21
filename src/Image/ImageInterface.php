<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Image;

use Symfony\Component\HttpFoundation\File\File;

interface ImageInterface
{
    public function getType(): ?string;

    public function setType(?string $type): void;

    public function getFile(): ?File;

    public function setFile(?File $file): void;

    public function hasFile(): bool;

    public function getPath(): ?string;

    public function setPath(?string $path): void;

    /**
     * Name of the LiipImagine filter set used to render the image. Null lets the renderer pick its default.
     */
    public function getFilter(): ?string;

    public function setFilter(?string $filter): void;

    public function getOwner(): mixed;

    public function setOwner(?object $owner): void;
}
