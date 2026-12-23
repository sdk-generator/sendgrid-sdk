<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\LmcCampaignsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class LmcCampaignsErrorResponseErrors extends TypedCollection
{
    protected LmcCampaignsErrorResponseErrorsItem $type;
}
