<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McSegmentsType;

final class McSegmentsInUseResource extends DTO
{
    #[Required]
    public Strings $ids;

    #[Required]
    public McSegmentsType $type;
}
