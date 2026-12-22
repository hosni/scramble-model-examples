<?php

namespace Hosni\Scramble\ModelExamples;

use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Hosni\Scramble\ModelExamples;

/** @internal */
final readonly class ModelExamplesTransformer
{
    public function __construct(
        public ModelExamples $configuration,
        public ?GeneratorConfig $scope = null,
    ) {}

    public function __invoke(OpenApi $document, OpenApiContext $context): void
    {
        foreach ($context->config->documentTransformers->all() as $transformer) {
            if ($transformer instanceof self) {
                if ($transformer === $this) {
                    app(AddModelExamples::class)->handle($document, $context, $this->configuration);
                }

                return;
            }
        }
    }
}
