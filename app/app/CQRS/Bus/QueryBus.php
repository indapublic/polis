<?php

declare(strict_types=1);

namespace App\CQRS\Bus;

use Illuminate\Contracts\Container\Container;
use ReflectionClass;
use RuntimeException;

final class QueryBus
{
    public function __construct(private Container $container)
    {
    }

    public function ask(object $query): mixed
    {
        $handler = $this->resolveHandler($query, 'Handler');

        return $handler($query);
    }

    private function resolveHandler(object $message, string $suffix): callable
    {
        $ref = new ReflectionClass($message);
        $nsParts = explode('\\', $ref->getNamespaceName());
        $nsParts[count($nsParts) - 1] = 'Handlers';
        $handlerNs = implode('\\', $nsParts);
        $handlerClass = $handlerNs.'\\'.$ref->getShortName().$suffix;

        if (!class_exists($handlerClass)) {
            throw new RuntimeException("Handler not found for {$ref->getName()}: {$handlerClass}");
        }

        $handler = $this->container->make($handlerClass);

        if (!is_callable($handler)) {
            throw new RuntimeException("Handler {$handlerClass} is not invokable (__invoke missing).");
        }

        return $handler;
    }
}
