<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use LAG\AdminBundle\Bridge\LiipImagine\DataTransformer\ImageDataTransformer;
use LAG\AdminBundle\Twig\Component\Image;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services
        ->set(ImageDataTransformer::class)
        ->tag('lag_admin.data_transformer')
        ->arg('$filterExtension', service('liip_imagine.templating.filter_runtime'))
    ;

    // The component resolves its URL through a filter set, so it only exists when LiipImagine is enabled
    $services
        ->set(Image::class)
        ->arg('$filterRuntime', service('liip_imagine.templating.filter_runtime'))
        ->tag('twig.component', [
            'key' => 'lag_admin:image',
            'template' => '@LAGAdmin/components/image.html.twig',
            'expose_public_props' => true,
        ])
    ;
};
