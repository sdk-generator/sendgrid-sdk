<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class MailSettingsAddressWhitelabel200 extends DTO
{
    public bool $enabled;

    public Strings $list;
}
