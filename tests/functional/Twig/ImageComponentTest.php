<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Functional\Twig;

use LAG\AdminBundle\Entity\Image;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Twig\Environment;

final class ImageComponentTest extends KernelTestCase
{
    #[Test]
    public function itRendersAnImageThroughItsFilterSet(): void
    {
        $image = new Image();
        $image->setPath('uploads/cover.png');
        $image->setFilter('lag_admin_thumbnail');

        $html = $this->render(
            '<twig:lag_admin:image :image="image" alt="Cover" class="rounded" />',
            ['image' => $image],
        );

        self::assertMatchesRegularExpression(
            '#<img src="[^"]*/media/cache/resolve/lag_admin_thumbnail/uploads/cover\.png"#',
            $html,
        );
        self::assertStringContainsString('alt="Cover"', $html);
        self::assertStringContainsString('class="rounded"', $html);
    }

    #[Test]
    public function itRendersNothingWithoutAnImage(): void
    {
        self::assertSame('', trim($this->render('<twig:lag_admin:image :image="null" />')));
    }

    /** @param array<string, mixed> $context */
    private function render(string $template, array $context = []): string
    {
        /** @var Environment $twig */
        $twig = self::getContainer()->get('twig');

        return $twig->createTemplate($template)->render($context);
    }
}
