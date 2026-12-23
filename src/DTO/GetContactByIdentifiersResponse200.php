<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactByIdentifiersResponse200Result;

final class GetContactByIdentifiersResponse200 extends DTO
{
    public GetContactByIdentifiersResponse200Result $result;
}
