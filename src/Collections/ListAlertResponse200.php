<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Alerts\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListAlertResponse200 extends TypedCollection
{
    protected Item $type;
}
