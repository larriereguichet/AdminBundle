<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Functional\Twig;

use LAG\AdminBundle\Metadata\Attribute\Date;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Twig\Environment;

final class DatePropertyTemplateTest extends KernelTestCase
{
    #[Test]
    public function itRendersTheDateOnly(): void
    {
        $cell = $this->render(new \DateTimeImmutable('2026-01-02 10:30'), new Date('publishedAt', dateFormat: 'medium'));

        self::assertCount(1, $cell->filter('span.date'));
        self::assertCount(0, $cell->filter('span.time'));
        self::assertStringContainsString('2026', $cell->filter('span.date')->text());
    }

    #[Test]
    public function itRendersTheTimeOnly(): void
    {
        $cell = $this->render(
            new \DateTimeImmutable('2026-01-02 10:30'),
            new Date('publishedAtTime', dateFormat: 'none', timeFormat: 'short'),
        );

        // A "none" date format used to reach format_datetime, which printed a raw ICU pattern instead
        self::assertCount(0, $cell->filter('span.date'));
        self::assertCount(1, $cell->filter('span.time'));
        self::assertStringNotContainsString('2026', $cell->text());
        self::assertStringContainsString('10:30', $cell->filter('span.time')->text());
    }

    #[Test]
    public function itRendersANullDateEmpty(): void
    {
        $cell = $this->render(null, new Date('publishedAt', timeFormat: 'short'));

        self::assertCount(0, $cell->filter('span'));
        self::assertSame('', trim($cell->text()));
    }

    private function render(?\DateTimeInterface $data, Date $property): Crawler
    {
        /** @var Environment $twig */
        $twig = self::getContainer()->get('twig');
        $html = $twig->render('@LAGAdmin/grids/properties/date.html.twig', [
            'data' => $data,
            'property' => $property,
            'attributes' => '',
        ]);

        return (new Crawler($html))->filter('p');
    }
}
