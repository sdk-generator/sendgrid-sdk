<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactByEmailResponse500Errors;

final class ListContactByEmailResponse500 extends DTO
{
    public ListContactByEmailResponse500Errors $errors;
}
