<?php

namespace App\Application\Ports;

interface EventDispatcherInterface
{
    /**
     * Dispatch an event to its registered listeners.
     *
     * @param object $event
     * @return void
     */
    public function dispatch(object $event): void;
}
