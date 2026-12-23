<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListPartnerSettingResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListPartnerSettingResponse200Result extends TypedCollection
{
    protected ListPartnerSettingResponse200ResultItem $type;
}
