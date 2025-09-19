<?php

declare(strict_types=1);

namespace App\CQRS\Contracts;

interface Handler
{
    /**
     * @param Command|Query $message
     */
    public function __invoke(object $message);
}
