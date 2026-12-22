<?php

namespace Hosni\Scramble\ModelExamples;

use Hosni\Scramble\ModelExamples;
use Illuminate\Support\ServiceProvider;

final class ModelExamplesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(static function (): void {
            ModelExamples::configure()->inferFromFactories();
        });
    }
}
