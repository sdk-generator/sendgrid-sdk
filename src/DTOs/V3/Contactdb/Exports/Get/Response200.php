<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse200Result;
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public ListExportRecipientResponse200Result $result;
}
