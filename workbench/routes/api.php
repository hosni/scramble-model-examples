<?php

use Hosni\Scramble\ModelExamples\ModelExamples;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\WidgetController;
use Illuminate\Support\Facades\Route;

ModelExamples::configure()->strict();

Route::post('/api/widgets', [WidgetController::class, 'store'])->name('widgets.store');
