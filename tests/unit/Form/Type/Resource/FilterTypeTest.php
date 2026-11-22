<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Tests\Unit\Form\Type\Resource;

use LAG\AdminBundle\Form\Type\Resource\FilterType;
use LAG\AdminBundle\Metadata\Attribute\Index;
use LAG\AdminBundle\Metadata\Attribute\Resource;
use LAG\AdminBundle\Metadata\Attribute\TextFilter;
use LAG\AdminBundle\Resource\Context\ResourceContextInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;

final class FilterTypeTest extends TypeTestCase
{
    private ResourceContextInterface $resourceContext;

    #[Test]
    public function itTranslatesTheFiltersInTheResourceDomain(): void
    {
        $view = $this->factory->create(FilterType::class, null, ['filters' => []])->createView();

        self::assertSame('admin', $view->vars['translation_domain']);
        // Fields leave their own domain unset and inherit the form's, choices included
        self::assertSame('admin', $view['status']->vars['translation_domain']);
        self::assertSame('books', $view['title']->vars['translation_domain']);
    }

    protected function setUp(): void
    {
        $resource = new Resource(shortName: 'book', application: 'admin', translationDomain: 'admin');
        $operation = new Index(filters: [
            new TextFilter(name: 'status', comparator: 'equals', formType: ChoiceType::class, formOptions: [
                'choices' => ['book.status.draft' => 'draft'],
            ]),
            new TextFilter(name: 'title', formOptions: ['translation_domain' => 'books']),
        ]);
        $operation->setResource($resource);

        $this->resourceContext = $this->createStub(ResourceContextInterface::class);
        $this->resourceContext->method('hasResource')->willReturn(true);
        $this->resourceContext->method('getResource')->willReturn($resource);
        $this->resourceContext->method('getOperation')->willReturn($operation);

        parent::setUp();
    }

    protected function getExtensions(): array
    {
        return [new PreloadedExtension([new FilterType($this->resourceContext)], [])];
    }
}
