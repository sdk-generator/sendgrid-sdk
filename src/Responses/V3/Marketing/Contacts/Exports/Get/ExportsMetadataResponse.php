<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Marketing\Contacts\Exports\Get;

final class ExportsMetadataResponse extends \SDKGenerator\Runtime\DTO
{
    /**
     * Link to next page.
     */
    public string $next;
    public string $prev;
    /**
     * Link to this page.
     */
    public string $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'next' => is_string($value) ? $this->next = $value : parent::assignMember($name, $value),
            'prev' => is_string($value) ? $this->prev = $value : parent::assignMember($name, $value),
            'self' => is_string($value) ? $this->self = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
