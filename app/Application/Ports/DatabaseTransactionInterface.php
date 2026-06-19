<?php

namespace App\Application\Ports;

use Closure;

interface DatabaseTransactionInterface
{
    /**
     * Executes the given closure within a database transaction.
     *
     * @param Closure $closure
     * @return mixed
     */
    public function execute(Closure $closure): mixed;
}
