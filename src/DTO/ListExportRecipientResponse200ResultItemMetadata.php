<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListExportRecipientResponse200ResultItemMetadata extends DTO
{
    public string $next;

    public string $prev;

    public string $self;
}
