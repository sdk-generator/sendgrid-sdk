<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Strings, UpdateContactBodyContacts};

final class UpdateContactBody extends DTO
{
    #[Required, Items(min: 1, max: 30000)]
    public UpdateContactBodyContacts $contacts;

    public Strings $list_ids;
}
