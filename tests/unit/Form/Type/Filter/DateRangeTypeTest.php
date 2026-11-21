<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Unit\Form\Type\Filter;

use LAG\AdminBundle\Form\Type\Filter\DateRangeType;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Form\Test\TypeTestCase;

final class DateRangeTypeTest extends TypeTestCase
{
    #[Test]
    public function itCoversBothDaysEntirely(): void
    {
        $form = $this->factory->create(DateRangeType::class);
        $form->submit(['from' => '2026-01-10', 'to' => '2026-01-20']);

        self::assertTrue($form->isValid());
        self::assertEquals(
            [
                'from' => new \DateTimeImmutable('2026-01-10 00:00:00'),
                'to' => new \DateTimeImmutable('2026-01-20 23:59:59.999999'),
            ],
            $form->getData(),
        );
    }

    #[Test]
    public function itLeavesAnEmptyBoundNull(): void
    {
        $form = $this->factory->create(DateRangeType::class);
        $form->submit(['from' => '', 'to' => '2026-01-20']);

        self::assertTrue($form->isValid());
        self::assertNull($form->getData()['from']);
        self::assertEquals(new \DateTimeImmutable('2026-01-20 23:59:59.999999'), $form->getData()['to']);
    }

    #[Test]
    public function itSubmitsNoBoundWhenLeftEmpty(): void
    {
        $form = $this->factory->create(DateRangeType::class);
        $form->submit([]);

        self::assertTrue($form->isValid());
        self::assertSame(['from' => null, 'to' => null], $form->getData());
    }
}
