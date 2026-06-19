<?php

namespace App\Infrastructure\Adapters;

use App\Application\Ports\DatabaseTransactionInterface;
use Closure;
use Illuminate\Support\Facades\DB;

class LaravelDatabaseTransactionAdapter implements DatabaseTransactionInterface
{
    public function execute(Closure $closure): mixed
    {
        return DB::transaction($closure);
    }
}
