<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Categories\Get;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    #[Length(max: 1000)]
    public Strings $categories;
}
