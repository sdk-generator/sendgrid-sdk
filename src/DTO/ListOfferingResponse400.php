<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListOfferingResponse400Errors;

final class ListOfferingResponse400 extends DTO
{
    #[Required]
    public ListOfferingResponse400Errors $errors;
}
