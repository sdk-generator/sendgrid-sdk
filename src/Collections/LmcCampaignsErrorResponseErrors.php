<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\LmcCampaignsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class LmcCampaignsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
