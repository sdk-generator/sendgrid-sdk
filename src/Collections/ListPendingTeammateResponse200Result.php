<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListPendingTeammateResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListPendingTeammateResponse200Result extends TypedCollection
{
    protected ListPendingTeammateResponse200ResultItem $type;
}
