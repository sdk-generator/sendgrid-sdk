<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateAuthenticatedDomainBody extends DTO
{
    public bool $custom_spf;

    public bool $default;
}
