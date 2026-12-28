<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\SeqMetadata\NextParams;

final class SeqMetadata extends DTO
{
    public NextParams $next_params;
}
