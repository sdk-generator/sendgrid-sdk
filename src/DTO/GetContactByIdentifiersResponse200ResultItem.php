<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetContactByIdentifiersResponse200ResultItem extends DTO
{
    public ContactDetails3 $contact;

    public string $error;
}
