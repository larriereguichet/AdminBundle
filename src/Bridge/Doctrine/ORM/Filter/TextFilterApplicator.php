<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Bridge\Doctrine\ORM\Filter;

use Doctrine\ORM\QueryBuilder;
use LAG\AdminBundle\Exception\Exception;
use LAG\AdminBundle\Metadata\Attribute\TextFilter;
use LAG\AdminBundle\Metadata\FilterInterface;
use LAG\AdminBundle\Metadata\OperationInterface;

use function Symfony\Component\String\u;

final readonly class TextFilterApplicator extends AbstractApplicator
{
    /**
     * @param TextFilter $filter
     * @param QueryBuilder $data
     */
    public function apply(OperationInterface $operation, FilterInterface $filter, mixed $data, mixed $filterValue): void
    {
        if ($filter->getProperties() === null) {
            return;
        }

        $rootAlias = $data->getRootAliases()[0];
        $grouped = [];

        foreach ($filter->getProperties() as $property) {
            if (!str_contains($property, '.')) {
                $grouped[$rootAlias][] = $property;
            } else {
                [$joinAlias, $field] = $this->resolveJoin($data, $rootAlias, $property);
                $grouped[$joinAlias][] = $field;
            }
        }

        foreach ($grouped as $alias => $fields) {
            $this->applyFilter($data, $filter, $filterValue, $alias, $fields);
        }
    }

    protected function supportsFilter(FilterInterface $filter): bool
    {
        return $filter instanceof TextFilter;
    }

    /** @param string[] $properties */
    private function applyFilter(
        QueryBuilder $queryBuilder,
        FilterInterface $filter,
        mixed $value,
        string $alias,
        array $properties,
    ): void {
        $method = $filter->getOperator() === 'and' ? 'andWhere' : 'orWhere';

        if ($filter->getComparator() === 'between') {
            if (!\is_array($value) || \count($value) !== 2) {
                throw new Exception(\sprintf(
                    'The value of the "between" filter "%s" is invalid, expected an array of 2 bounds, got %s',
                    $filter->getName(),
                    \is_array($value) ? \count($value).' values' : '"'.get_debug_type($value).'"',
                ));
            }
            // A range form submits named bounds, a plain array its bounds in order
            [$lower, $upper] = \array_key_exists('from', $value) || \array_key_exists('to', $value)
                ? [$value['from'] ?? null, $value['to'] ?? null]
                : array_values($value);
            // Either bound may be left empty, which leaves the range open on that side
            $bounds = array_filter([
                '>=' => [$lower, u($filter->getName())->prepend('filter_')->append('_from')->snake()->toString()],
                '<=' => [$upper, u($filter->getName())->prepend('filter_')->append('_to')->snake()->toString()],
            ], static fn (array $bound): bool => $bound[0] !== null && $bound[0] !== '');

            if ($bounds === []) {
                return;
            }
            $wheres = [];

            foreach ($properties as $property) {
                $conditions = [];

                foreach ($bounds as $comparison => [, $parameterName]) {
                    $conditions[] = \sprintf('%s.%s %s :%s', $alias, $property, $comparison, $parameterName);
                }
                $wheres[] = $queryBuilder->expr()->andX(...$conditions);
            }
            $queryBuilder->$method($queryBuilder->expr()->orX(...$wheres));

            foreach ($bounds as [$boundValue, $parameterName]) {
                $queryBuilder->setParameter($parameterName, $boundValue);
            }
        }

        if ($filter->getComparator() === 'like') {
            $parameterName = u($filter->getName())->prepend('filter_')->snake()->toString();
            $wheres = [];

            foreach ($properties as $property) {
                $dql = u('entity.field like :parameter')
                    ->replace('entity', $alias)
                    ->replace('field', $property)
                    ->replace('parameter', $parameterName)
                    ->toString()
                ;
                $wheres[] = $dql;
            }
            $queryBuilder->$method($queryBuilder->expr()->orX(...$wheres));
            $queryBuilder->setParameter($parameterName, '%'.$value.'%');
        }

        if ($filter->getComparator() === 'equals') {
            $parameterName = u($filter->getName())->prepend('filter_')->snake()->toString();

            foreach ($properties as $property) {
                $dql = u('entity.field = :parameter')
                    ->replace('entity', $alias)
                    ->replace('field', $property)
                    ->replace('parameter', $parameterName)
                    ->toString()
                ;
                $queryBuilder->$method($dql);
            }
            $queryBuilder->setParameter($parameterName, $value);
        }
    }
}
