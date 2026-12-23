<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListExportRecipientResponse200ResultItemListsItem extends DTO
{
    public int $ID;

    public string $Name;
}
