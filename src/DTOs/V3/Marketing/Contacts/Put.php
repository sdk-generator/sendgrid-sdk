<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Strings, UpdateContactBodyContacts};

final class Put extends DTO
{
    #[Required, Items(min: 1, max: 30000)]
    public UpdateContactBodyContacts $contacts;

    public Strings $list_ids;
}
