<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Twig\Component;

use LAG\AdminBundle\Image\ImageAwareInterface;
use LAG\AdminBundle\Image\ImageInterface;
use Liip\ImagineBundle\Templating\LazyFilterRuntime;

/**
 * Renders an image through a LiipImagine filter set. The filter passed to the component wins over the one stored on
 * the image, and the bundle's "lag_admin_full" filter set, which applies no transformation, is used when neither is
 * set. Images live in the bundle's Flysystem storage, so a path is not a public URL until a filter set resolves it.
 *
 * The component is only registered when LiipImagineBundle is enabled.
 */
final class Image
{
    public const string DEFAULT_FILTER = 'lag_admin_full';

    public ?ImageInterface $image = null;
    public ?string $src = null;

    public function __construct(
        private readonly LazyFilterRuntime $filterRuntime,
    ) {
    }

    public function mount(ImageInterface|ImageAwareInterface|null $image, ?string $filter = null): void
    {
        if ($image instanceof ImageAwareInterface) {
            $image = $image->getImage();
        }
        $this->image = $image;
        $path = $image?->getPath();

        if ($path === null || $path === '') {
            return;
        }
        $this->src = $this->filterRuntime->filter($path, $filter ?? $image->getFilter() ?? self::DEFAULT_FILTER);
    }
}
