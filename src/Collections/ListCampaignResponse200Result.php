<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\Campaigns2xx;
use \TypedArray\TypedCollection;

final class ListCampaignResponse200Result extends TypedCollection
{
    protected Campaigns2xx $type;
}
