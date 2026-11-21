<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Form\Type\Filter;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Two optional dates, submitted as ['from' => ?DateTimeImmutable, 'to' => ?DateTimeImmutable]. "from" is the start
 * of its day and "to" the end of its day, so that a range compared with >= and <= includes both days entirely.
 */
final class DateRangeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $dateOptions = [
            'widget' => 'single_text',
            'input' => 'datetime_immutable',
            'required' => false,
            'translation_domain' => 'admin',
        ];
        $builder
            ->add('from', DateType::class, ['label' => 'lag_admin.ui.date_from'] + $dateOptions)
            ->add('to', DateType::class, ['label' => 'lag_admin.ui.date_to'] + $dateOptions)
        ;

        $builder->addEventListener(FormEvents::SUBMIT, static function (FormEvent $event): void {
            $range = $event->getData();

            if (!\is_array($range)) {
                return;
            }

            if (($range['from'] ?? null) instanceof \DateTimeImmutable) {
                $range['from'] = $range['from']->setTime(0, 0);
            }

            if (($range['to'] ?? null) instanceof \DateTimeImmutable) {
                $range['to'] = $range['to']->setTime(23, 59, 59, 999999);
            }
            $event->setData($range);
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['required' => false]);
    }

    public function getBlockPrefix(): string
    {
        return 'lag_admin_date_range';
    }
}
