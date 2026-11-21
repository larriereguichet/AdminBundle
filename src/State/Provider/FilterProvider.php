<?php

declare(strict_types=1);

namespace LAG\AdminBundle\State\Provider;

use Doctrine\ORM\QueryBuilder;
use LAG\AdminBundle\Filter\Applicator\FilterApplicatorInterface;
use LAG\AdminBundle\Metadata\CollectionOperationInterface;
use LAG\AdminBundle\Metadata\OperationInterface;

final readonly class FilterProvider implements ProviderInterface
{
    public function __construct(
        private ProviderInterface $provider,
        private FilterApplicatorInterface $filterApplicator,
    ) {
    }

    public function provide(OperationInterface $operation, array $urlVariables = [], array $context = []): mixed
    {
        $data = $this->provider->provide($operation, $urlVariables, $context);

        if (!$data instanceof QueryBuilder || !$operation instanceof CollectionOperationInterface) {
            return $data;
        }

        foreach ($context['filters'] ?? [] as $name => $value) {
            // Allow other providers to use custom filters even if not defined in the operation
            if (!$operation->hasFilter($name)) {
                continue;
            }
            $filter = $operation->getFilter($name);

            // The filter form submits every field, including the ones the user left empty. Applying those would
            // compare a column against null or an empty string, and empty the list instead of leaving it unfiltered
            if (self::isEmpty($value)) {
                continue;
            }

            if ($this->filterApplicator->supports($operation, $filter, $data, $value)) {
                $this->filterApplicator->apply($operation, $filter, $data, $value);
            }
        }

        return $data;
    }

    /**
     * A value is empty when it is null, an empty string, an empty collection, or an array or collection whose
     * every element is itself empty: the value of a range filter with neither bound filled, for instance.
     */
    private static function isEmpty(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_iterable($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (!self::isEmpty($item)) {
                return false;
            }
        }

        return true;
    }
}
