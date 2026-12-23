<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListTeammateResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListTeammateResponse200Result extends TypedCollection
{
    protected ListTeammateResponse200ResultItem $type;
}
