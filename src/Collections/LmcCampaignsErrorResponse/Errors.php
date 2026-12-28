<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\LmcCampaignsErrorResponse;

use \SendGridSDK\DTOs\LmcCampaignsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
