<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse200Result;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public ListExportContactResponse200Result $result;
}
