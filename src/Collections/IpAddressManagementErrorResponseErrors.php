<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\IpAddressManagementErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class IpAddressManagementErrorResponseErrors extends TypedCollection
{
    protected IpAddressManagementErrorResponseErrorsItem $type;
}
