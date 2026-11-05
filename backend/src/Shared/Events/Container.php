<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Shared\Events;

use App\Shared\Http\Response;
use App\Shared\Events\Interfaces\EventInterface;
use App\Shared\Events\Interfaces\EventListenerInterface;

class Container
{
    private static ?Container $instance = null;

    /**
     *
     * @var array<class-string<EventInterface>, array<int, EventListenerInterface|class-string<EventListenerInterface>>>
     */
    private array $listeners = [];

    private bool $throwOnListenerError = false;

    private function __construct(){}

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function setThrowOnListenerError(bool $throwOnListenerError): void
    {
        $this->throwOnListenerError = $throwOnListenerError;
    }

    public function listen(string $eventClass, EventListenerInterface|string $listener): void
    {
        if (!isset($this->listeners[$eventClass])) {
            $this->listeners[$eventClass] = [];
        }

        $this->listeners[$eventClass][] = $listener;
    }

    public function subscribe(EventListenerInterface|string $listener) : void {
        $instance = is_string($listener) ? new $listener() : $listener;

        foreach($instance->listensTo() as $eventClass) {
            $this->listen($eventClass, $listener);
        }
    }

    /**
     * Dispatch an event to all its registered listeners, in registration order.
     */
    public function dispatch(EventInterface $event): void
    {
        $eventClass = $event::class;

        foreach ($this->listeners[$eventClass] ?? [] as $listener) {
            $instance = is_string($listener) ? $this->resolve($listener) : $listener;
            try {
                $instance->handle($event);
            } catch (\Throwable $e) {

                Response::log(message:sprintf(
                    '[Events] Listener %s failed handling %s: %s',
                    $instance::class,
                    $eventClass,
                    $e->getMessage()
                ));
                if ($this->throwOnListenerError) {
                    throw $e;
                }
            }
        }
    }

    public function hasListeners(string $eventClass): bool
    {
        return !empty($this->listeners[$eventClass]);
    }

    public function forget(string $eventClass): void
    {
        unset($this->listeners[$eventClass]);
    }

    private function resolve(string $listenerClass): EventListenerInterface
    {
        $instance = new $listenerClass();

        if (!$instance instanceof EventListenerInterface) {
            Response::log(message:sprintf(
                    'Listener class %s must implement EventListenerInterface',
                ));
            throw new \InvalidArgumentException(
                "$listenerClass must implement EventListenerInterface"
            );

        }

        return $instance;
    }

}
