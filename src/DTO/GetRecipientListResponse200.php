<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetRecipientListResponse200Lists;

final class GetRecipientListResponse200 extends DTO
{
    public GetRecipientListResponse200Lists $lists;
}
