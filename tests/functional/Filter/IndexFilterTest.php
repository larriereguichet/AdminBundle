<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Functional\Filter;

use LAG\AdminBundle\Tests\Application\Factory\AuthorFactory;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class IndexFilterTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();

        AuthorFactory::createOne(['name' => 'Ada Lovelace', 'birthDate' => new \DateTimeImmutable('2000-01-10 08:00')]);
        AuthorFactory::createOne(['name' => 'Alan Turing', 'birthDate' => new \DateTimeImmutable('2000-01-20 18:30')]);
        AuthorFactory::createOne(['name' => 'Grace Hopper', 'birthDate' => new \DateTimeImmutable('2000-02-01 12:00')]);
    }

    #[Test]
    public function itListsEveryRowWhenTheFiltersAreLeftEmpty(): void
    {
        self::assertSame(3, $this->countRows(['name' => '', 'birthDate' => ['from' => '', 'to' => '']]));
    }

    #[Test]
    public function itFiltersOnADateRangeIncludingBothDays(): void
    {
        // The second author was born late on the last day of the range, which still belongs to it
        self::assertSame(2, $this->countRows(['birthDate' => ['from' => '2000-01-10', 'to' => '2000-01-20']]));
    }

    #[Test]
    public function itFiltersOnAnOpenEndedDateRange(): void
    {
        self::assertSame(1, $this->countRows(['birthDate' => ['from' => '', 'to' => '2000-01-15']]));
        self::assertSame(2, $this->countRows(['birthDate' => ['from' => '2000-01-15', 'to' => '']]));
    }

    #[Test]
    public function itCombinesTextAndDateFilters(): void
    {
        self::assertSame(1, $this->countRows(['name' => 'Alan', 'birthDate' => ['from' => '2000-01-01', 'to' => '']]));
    }

    /** @param array<string, mixed> $filters */
    private function countRows(array $filters): int
    {
        $crawler = $this->client->request('GET', '/authors/index', ['lag_admin_filter' => $filters]);
        self::assertResponseIsSuccessful();

        return $crawler->filter('table.admin-table tbody tr')->count();
    }
}
