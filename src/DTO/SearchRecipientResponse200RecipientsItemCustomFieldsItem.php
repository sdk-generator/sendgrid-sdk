<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SearchRecipientResponse200RecipientsItemCustomFieldsItem extends DTO
{
    public int $id;

    public string $name;

    public string $type;

    public int|string $value;
}
