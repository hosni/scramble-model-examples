<?php

namespace Hosni\Scramble\ModelExamples\Tests;

use Dedoc\Scramble\Generator;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\ScrambleServiceProvider;
use Hosni\Scramble\ModelExamples;
use Hosni\Scramble\ModelExamples\ModelExamplesServiceProvider;
use Hosni\Scramble\ModelExamples\ModelExamplesTransformer;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\PlainWidgetController;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\Widget;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\WidgetController;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\WidgetExamples;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;

final class ExportTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [ScrambleServiceProvider::class];
    }

    public function test_default_configuration_applies_to_all_named_apis_regardless_of_registration_order(): void
    {
        $this->configureDatabase();
        Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');

        $registeredBefore = Scramble::registerApi('widgets-before');
        ModelExamples::configure()->useFactory(Widget::class, state: 'forDocumentation', count: 1)->strict();
        $registeredAfter = Scramble::registerApi('widgets-after');

        foreach ([$registeredBefore, Scramble::configure(), $registeredAfter] as $api) {
            $spec = app(Generator::class)($api);

            self::assertSame(['Oak widget'], $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
            self::assertSame(['Oak widget'], $spec['components']['schemas']['WidgetResource']['properties']['name']['examples']);
        }
    }

    public function test_explicit_api_configuration_only_applies_to_that_api(): void
    {
        $this->configureDatabase();
        Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');

        $api = Scramble::registerApi('widgets-only');
        ModelExamples::configure($api)->strict();

        $scopedSpec = app(Generator::class)($api);
        $defaultSpec = app(Generator::class)(Scramble::configure());

        self::assertSame(['Oak widget', 'Pine widget'], $scopedSpec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
        self::assertArrayNotHasKey('examples', $defaultSpec['components']['schemas']['StoreWidgetRequest']['properties']['name']);
    }

    public function test_service_provider_enables_examples_and_keeps_one_effective_configuration_per_api(): void
    {
        $this->configureDatabase();
        Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');
        $before = Scramble::registerApi('widgets-before-provider');

        $this->app->register(ModelExamplesServiceProvider::class);
        $after = Scramble::registerApi('widgets-after-provider');
        foreach ([$before, $after] as $api) {
            $spec = app(Generator::class)($api);
            self::assertSame(['Oak widget', 'Pine widget'], $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
        }

        self::assertTrue(ModelExamples::configure()->infersFactories());

        $shared = ModelExamples::configure()->useFactory(Widget::class, state: 'forDocumentation', count: 1);
        self::assertSame($shared, ModelExamples::configure());
        self::assertCount(1, array_filter(
            $after->documentTransformers->all(),
            static fn ($transformer): bool => $transformer instanceof ModelExamplesTransformer,
        ));

        ModelExamples::configure($before)->exclude(Widget::class);
        $excluded = app(Generator::class)($before);
        $configured = app(Generator::class)($after);
        self::assertArrayNotHasKey('examples', $excluded['components']['schemas']['StoreWidgetRequest']['properties']['name']);
        self::assertSame(['Oak widget'], $configured['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
    }

    public function test_models_without_example_attributes_use_their_factory_by_default(): void
    {
        $this->configureDatabase();
        Route::post('/api/plain-widgets', [PlainWidgetController::class, 'store'])->name('plain-widgets.store');
        $api = Scramble::configure();
        $api->routes(static fn ($route) => $route->named('plain-widgets.store'));
        $this->app->register(ModelExamplesServiceProvider::class);
        ModelExamples::configure($api)->strict();

        $spec = app(Generator::class)($api);

        self::assertSame(['Plain widget'], $spec['components']['schemas']['StorePlainWidgetRequest']['properties']['name']['examples']);
        self::assertSame(['Plain widget'], $spec['components']['schemas']['PlainWidgetResource']['properties']['name']['examples']);
    }

    public function test_factory_state_supplies_request_and_response_examples_without_creating_records(): void
    {
        [$api, $examples] = $this->configure();
        $examples->strict();

        $spec = app(Generator::class)($api);

        $expected = ['Oak widget', 'Pine widget'];
        self::assertSame($expected, $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
        self::assertSame($expected, $spec['components']['schemas']['WidgetResource']['properties']['name']['examples']);
        self::assertArrayNotHasKey('examples', $spec['components']['schemas']['StoreWidgetRequest']['properties']['parent_id']);
        self::assertSame([42], $spec['components']['schemas']['StoreWidgetRequest']['properties']['position']['examples']);
    }

    public function test_registered_provider_overrides_the_factory_and_receives_the_schema_direction(): void
    {
        [$api, $examples] = $this->configure();
        $examples->useProvider(Widget::class, WidgetExamples::class)->strict();

        $spec = app(Generator::class)($api);

        self::assertSame(['New widget'], $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples']);
        self::assertSame(['x', 'Stored widget'], $spec['components']['schemas']['WidgetResource']['properties']['name']['examples']);
    }

    public function test_exclusion_disables_inference(): void
    {
        [$api, $examples] = $this->configure();
        $examples->inferFromFactories()->exclude(Widget::class)->strict();

        $spec = app(Generator::class)($api);

        self::assertArrayNotHasKey('examples', $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']);
        self::assertArrayNotHasKey('examples', $spec['components']['schemas']['WidgetResource']['properties']['name']);
    }

    #[TestWith(['missing'])]
    #[TestWith(['create'])]
    public function test_strict_mode_rejects_an_invalid_factory_state(string $state): void
    {
        [$api, $examples] = $this->configure();
        $examples->useFactory(Widget::class, state: $state)->strict();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(Widget::class);

        app(Generator::class)($api);
    }

    public function test_artisan_exports_factory_examples_to_json(): void
    {
        $this->configureDatabase();
        Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');
        ModelExamples::configure()->strict();

        $path = tempnam(sys_get_temp_dir(), 'scramble-examples-');
        self::assertIsString($path);

        try {
            $this->artisan('scramble:export', [
                '--path' => $path,
            ])->assertSuccessful();

            $json = file_get_contents($path);
            self::assertIsString($json);
            $spec = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
            self::assertSame(
                ['Oak widget', 'Pine widget'],
                $spec['components']['schemas']['StoreWidgetRequest']['properties']['name']['examples'],
            );
            self::assertSame(
                ['Oak widget', 'Pine widget'],
                $spec['components']['schemas']['WidgetResource']['properties']['name']['examples'],
            );
            self::assertSame(
                ['Oak widget internal note', 'Pine widget internal note'],
                $spec['components']['schemas']['StoreWidgetRequest']['properties']['internal_note']['examples'],
            );
            self::assertArrayNotHasKey('internal_note', $spec['components']['schemas']['WidgetResource']['properties']);
        } finally {
            unlink($path);
        }
    }

    private function configure(): array
    {
        $this->configureDatabase();
        Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');
        $api = Scramble::configure();
        $api->routes(static fn ($route) => $route->named('widgets.store'));

        return [$api, ModelExamples::configure($api)];
    }

    private function configureDatabase(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
    }
}
