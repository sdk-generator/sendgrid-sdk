<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Patch extends DTO
{
    public bool $enabled;

    public Strings $list;
}
