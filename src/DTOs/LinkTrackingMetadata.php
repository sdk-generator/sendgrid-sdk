<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class LinkTrackingMetadata extends DTO
{
    public float $count;

    public string $next;

    public string $prev;

    public string $self;
}
