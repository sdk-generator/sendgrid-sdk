<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Result\Item;

use \SDKRuntime\Models\DTO;

final class Metadata extends DTO
{
    public string $next;

    public string $prev;

    public string $self;
}
