<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\NormalisesRequest;
use App\Http\RequestNormalisers\SeriesRequestNormaliser;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Discord\Provider as DiscordProvider;
use SocialiteProviders\Manager\SocialiteWasCalled;

final class AppServiceProvider extends ServiceProvider
{
    public array $bindings = [
        // Can be a single binding now, might have to be moved to contextual binding eventually
        NormalisesRequest::class => SeriesRequestNormaliser::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();

        $this->configureSocialite();
    }

    protected function configureDefaults(): void
    {
        $this->configureModels();

        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        JsonResource::withoutWrapping();

        Vite::useAggressivePrefetching();
    }

    private function configureModels(): void
    {
        Model::shouldBeStrict();

        Model::unguard();

        Model::automaticallyEagerLoadRelationships();
    }

    private function configureSocialite(): void
    {
        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('discord', DiscordProvider::class);
        });
    }
}
