<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McListsType;

final class McListsInUseResource extends DTO
{
    #[Required]
    public Strings $ids;

    #[Required]
    public McListsType $type;
}
