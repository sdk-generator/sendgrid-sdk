<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse400Errors;

final class ListAccountOfferingResponse400 extends DTO
{
    #[Required]
    public ListAccountOfferingResponse400Errors $errors;
}
