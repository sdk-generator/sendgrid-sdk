<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse200Result;

final class ListExportContactResponse200 extends DTO
{
    public ListExportContactResponse200Metadata $_metadata;

    public ListExportContactResponse200Result $result;
}
