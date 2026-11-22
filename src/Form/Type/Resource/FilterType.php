<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Form\Type\Resource;

use LAG\AdminBundle\Metadata\CollectionOperationInterface;
use LAG\AdminBundle\Resource\Context\ResourceContextInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class FilterType extends AbstractType
{
    public function __construct(
        private readonly ResourceContextInterface $resourceContext,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $operation = $this->resourceContext->getOperation();

        if ($operation instanceof CollectionOperationInterface) {
            foreach ($operation->getFilters() as $filter) {
                $builder
                    ->add($filter->getName(), $filter->getFormType(), array_merge(['required' => false], $filter->getFormOptions()))
                ;
            }
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'csrf_protection' => false,
                'method' => 'GET',
                // The filter labels and choices translate in the resource domain, as its grid does. The fields
                // inherit it unless a filter declares its own translation_domain in its form options
                'translation_domain' => fn (Options $options): ?string => $this->resourceContext->hasResource()
                    ? $this->resourceContext->getResource()->getTranslationDomain()
                    : null,
            ])

            ->define('filters')
            ->required()
            ->allowedTypes('array')
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'lag_admin_filter';
    }
}
