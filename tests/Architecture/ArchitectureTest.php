<?php

declare(strict_types=1);

test('models are final')
    ->expect('App\Models')
    ->toBeFinal();

test('controllers are final')
    ->expect('App\Http\Controllers')
    ->toBeFinal();

test('providers are final')
    ->expect('App\Providers')
    ->toBeFinal();

test('debug methods are not used')
    ->expect('App')
    ->not->toUse(['die', 'dd', 'dump']);

arch('actions have no static methods')
    ->expect('App\Actions')
    ->toHaveMethod('handle')
    ->toNotHaveStaticMethods();
