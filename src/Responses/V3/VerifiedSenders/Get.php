<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\VerifiedSenders;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Verified\Sender\ResponseArray $results;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \SendGridSDK\Collections\Verified\Sender\ResponseArray(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\Verified\Sender\Response::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
