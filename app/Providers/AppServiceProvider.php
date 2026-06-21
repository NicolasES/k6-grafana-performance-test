<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\ProductRepositoryInterface;
use App\Domain\Repositories\OrderRepositoryInterface;
use App\Infrastructure\Persistence\Repositories\EloquentProductRepository;
use App\Infrastructure\Persistence\Repositories\EloquentOrderRepository;
use App\Application\Ports\PaymentGatewayInterface;
use App\Application\Ports\EmailSenderInterface;
use App\Application\Ports\DatabaseTransactionInterface;
use App\Infrastructure\Adapters\FakePaymentGatewayAdapter;
use App\Infrastructure\Adapters\LaravelEmailSenderAdapter;
use App\Infrastructure\Adapters\LaravelDatabaseTransactionAdapter;
use App\Application\Ports\EventDispatcherInterface;
use App\Infrastructure\Adapters\LaravelEventDispatcherAdapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->bind(PaymentGatewayInterface::class, FakePaymentGatewayAdapter::class);
        $this->app->bind(EmailSenderInterface::class, LaravelEmailSenderAdapter::class);
        $this->app->bind(DatabaseTransactionInterface::class, LaravelDatabaseTransactionAdapter::class);
        $this->app->bind(EventDispatcherInterface::class, LaravelEventDispatcherAdapter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
