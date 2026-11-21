<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Unit\Twig\Component;

use LAG\AdminBundle\Entity\Image as ImageEntity;
use LAG\AdminBundle\Image\ImageAwareInterface;
use LAG\AdminBundle\Image\ImageInterface;
use LAG\AdminBundle\Twig\Component\Image;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Liip\ImagineBundle\Templating\LazyFilterRuntime;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ImageTest extends TestCase
{
    private Image $component;
    private MockObject&CacheManager $cacheManager;

    protected function setUp(): void
    {
        // LazyFilterRuntime is final: the cache manager it delegates to is doubled instead
        $this->cacheManager = $this->createMock(CacheManager::class);
        $this->component = new Image(new LazyFilterRuntime($this->cacheManager));
    }

    #[Test]
    public function itPrefersTheFilterPassedToTheComponent(): void
    {
        $image = $this->createImage('uploads/cover.png', 'stored_filter');

        $this->cacheManager
            ->expects(self::once())
            ->method('getBrowserPath')
            ->with('uploads/cover.png', 'passed_filter')
            ->willReturn('/media/cache/passed_filter/uploads/cover.png')
        ;
        $this->component->mount($image, 'passed_filter');

        self::assertSame('/media/cache/passed_filter/uploads/cover.png', $this->component->src);
        self::assertSame($image, $this->component->image);
    }

    #[Test]
    public function itFallsBackOnTheFilterStoredOnTheImage(): void
    {
        $this->cacheManager
            ->expects(self::once())
            ->method('getBrowserPath')
            ->with('uploads/cover.png', 'stored_filter')
            ->willReturn('/media/cache/stored_filter/uploads/cover.png')
        ;
        $this->component->mount($this->createImage('uploads/cover.png', 'stored_filter'));

        self::assertSame('/media/cache/stored_filter/uploads/cover.png', $this->component->src);
    }

    #[Test]
    public function itFallsBackOnTheDefaultFilter(): void
    {
        $this->cacheManager
            ->expects(self::once())
            ->method('getBrowserPath')
            ->with('uploads/cover.png', Image::DEFAULT_FILTER)
            ->willReturn('/media/cache/lag_admin_full/uploads/cover.png')
        ;
        $this->component->mount($this->createImage('uploads/cover.png'));

        self::assertSame('/media/cache/lag_admin_full/uploads/cover.png', $this->component->src);
    }

    #[Test]
    public function itRendersTheImageOfAnImageAwareObject(): void
    {
        $image = $this->createImage('uploads/cover.png');
        $owner = $this->createStub(ImageAwareInterface::class);
        $owner->method('getImage')->willReturn($image);

        $this->cacheManager
            ->expects(self::once())
            ->method('getBrowserPath')
            ->willReturn('/media/cache/lag_admin_full/uploads/cover.png')
        ;
        $this->component->mount($owner);

        self::assertSame($image, $this->component->image);
        self::assertSame('/media/cache/lag_admin_full/uploads/cover.png', $this->component->src);
    }

    #[Test]
    public function itRendersNothingWithoutAnImage(): void
    {
        $owner = $this->createStub(ImageAwareInterface::class);
        $owner->method('getImage')->willReturn(null);

        $this->cacheManager->expects(self::never())->method('getBrowserPath');

        $this->component->mount($owner);
        self::assertNull($this->component->image);
        self::assertNull($this->component->src);

        $this->component->mount(null);
        self::assertNull($this->component->src);
    }

    #[Test]
    public function itRendersNothingForAnImageWithoutPath(): void
    {
        $this->cacheManager->expects(self::never())->method('getBrowserPath');

        $this->component->mount(new ImageEntity());

        self::assertNull($this->component->src);
    }

    private function createImage(string $path, ?string $filter = null): ImageInterface
    {
        $image = new ImageEntity();
        $image->setPath($path);
        $image->setFilter($filter);

        return $image;
    }
}
