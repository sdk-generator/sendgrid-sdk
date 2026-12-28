<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{ContactRequestArray, Strings};

final class Put extends DTO
{
    #[Required, Length(min: 1, max: 30000)]
    public ContactRequestArray $contacts;

    public Strings $list_ids;
}
