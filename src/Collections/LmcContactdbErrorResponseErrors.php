<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\LmcContactdbErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class LmcContactdbErrorResponseErrors extends TypedCollection
{
    protected LmcContactdbErrorResponseErrorsItem $type;
}
