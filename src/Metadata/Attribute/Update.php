<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Metadata\Attribute;

use LAG\AdminBundle\Bridge\Doctrine\ORM\State\Processor\ORMProcessor;
use LAG\AdminBundle\Bridge\Doctrine\ORM\State\Provider\ORMProvider;
use LAG\AdminBundle\Controller\Resource\ProcessResource;

class Update extends Operation
{
    /**
     * @param array<string, mixed> $context
     * @param array<int|string, Link|string>|null $itemLinks
     * @param array<int|string, Link|string>|null $contextualLinks
     * @param array<string> $methods
     * @param array<string> $permissions
     * @param array<string> $identifiers
     * @param array<string, mixed> $normalizationContext
     * @param array<string, mixed> $denormalizationContext
     * @param array<string, mixed> $validationContext
     * @param array<string, mixed> $formOptions
     * @param array<int|string, mixed>|null $routeParameters
     * @param array<int|string, mixed>|null $redirectRouteParameters
     */
    public function __construct(
        string $name = 'update',
        array $context = [],
        string|false|null $title = null,
        ?string $description = null,
        ?string $icon = null,
        ?string $template = '@LAGAdmin/resources/update.html.twig',
        ?string $baseTemplate = null,
        ?array $permissions = null,
        ?string $controller = ProcessResource::class,
        ?string $route = null,
        ?array $routeParameters = null,
        array $methods = ['POST', 'PUT', 'GET'],
        ?string $path = null,
        ?string $redirectRoute = null,
        ?array $redirectRouteParameters = null,
        ?string $form = null,
        ?array $formOptions = null,
        ?string $formTemplate = null,
        ?string $processor = ORMProcessor::class,
        string $provider = ORMProvider::class,
        ?array $identifiers = null,
        ?array $contextualLinks = null,
        ?array $itemLinks = null,
        ?string $redirectOperation = null,
        ?bool $validation = true,
        ?array $validationContext = null,
        ?bool $ajax = true,
        ?array $normalizationContext = null,
        ?array $denormalizationContext = null,
        ?string $input = null,
        ?string $output = null,
        ?string $normalizationInput = null,
        ?string $normalizationOutput = null,
        ?string $workflow = null,
        ?string $workflowTransition = null,
        bool $embedded = false,
        ?string $flashMessage = 'lag_admin.ui.process_success',
    ) {
        parent::__construct(
            shortName: $name,
            context: $context,
            title: $title,
            description: $description,
            icon: $icon,
            template: $template,
            baseTemplate: $baseTemplate,
            permissions: $permissions,
            controller: $controller,
            route: $route,
            routeParameters: $routeParameters,
            methods: $methods,
            path: $path,
            redirectRoute: $redirectRoute,
            redirectRouteParameters: $redirectRouteParameters,
            form: $form,
            formOptions: $formOptions,
            formTemplate: $formTemplate,
            processor: $processor,
            provider: $provider,
            identifiers: $identifiers,
            contextualLinks: $contextualLinks,
            itemLinks: $itemLinks,
            redirectOperation: $redirectOperation,
            validation: $validation,
            validationContext: $validationContext,
            ajax: $ajax,
            normalizationContext: $normalizationContext,
            denormalizationContext: $denormalizationContext,
            input: $input,
            output: $output,
            normalizationInput: $normalizationInput,
            normalizationOutput: $normalizationOutput,
            workflow: $workflow,
            workflowTransition: $workflowTransition,
            embedded: $embedded,
            successMessage: $flashMessage,
        );
    }
}
