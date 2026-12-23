<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McSegments20Type;

final class McSegments20InUseResource extends DTO
{
    #[Required]
    public Strings $ids;

    #[Required]
    public McSegments20Type $type;
}
