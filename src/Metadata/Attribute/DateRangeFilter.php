<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Metadata\Attribute;

use LAG\AdminBundle\Form\Type\Filter\DateRangeType;

/**
 * Filters a date or datetime property between two optional dates, both days included. Either date may be left
 * empty to leave the range open on that side. The value is ['from' => ?DateTimeImmutable, 'to' => ?DateTimeImmutable],
 * as submitted by DateRangeType, and it is applied as a "between" text filter.
 */
class DateRangeFilter extends TextFilter
{
    /**
     * @param array<string, mixed> $formOptions
     * @param array<string>|null $properties
     */
    public function __construct(
        string $name,
        string $operator = 'and',
        string $formType = DateRangeType::class,
        array $formOptions = [],
        ?array $properties = null,
    ) {
        parent::__construct(
            name: $name,
            comparator: 'between',
            operator: $operator,
            formType: $formType,
            formOptions: $formOptions,
            properties: $properties,
        );
    }
}
