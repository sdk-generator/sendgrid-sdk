<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchContactBody extends DTO
{
    #[Required]
    public string $query;
}
