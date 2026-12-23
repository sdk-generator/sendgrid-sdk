<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\IpAccessManagementErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class IpAccessManagementErrorResponseErrors extends TypedCollection
{
    protected IpAccessManagementErrorResponseErrorsItem $type;
}
