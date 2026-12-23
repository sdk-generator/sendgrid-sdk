<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse200Result;

final class ListExportRecipientResponse200 extends DTO
{
    public ListExportRecipientResponse200Metadata $_metadata;

    public ListExportRecipientResponse200Result $result;
}
