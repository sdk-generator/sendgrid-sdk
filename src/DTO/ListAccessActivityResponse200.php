<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccessActivityResponse200Result;

final class ListAccessActivityResponse200 extends DTO
{
    #[Required]
    public ListAccessActivityResponse200Result $result;
}
