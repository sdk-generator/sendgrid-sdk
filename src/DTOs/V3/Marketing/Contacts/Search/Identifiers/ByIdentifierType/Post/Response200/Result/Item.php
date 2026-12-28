<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\ContactDetails3;

final class Item extends DTO
{
    public ContactDetails3 $contact;

    public string $error;
}
