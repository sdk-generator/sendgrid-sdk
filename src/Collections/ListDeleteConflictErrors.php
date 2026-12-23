<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListDeleteConflictErrorsItem;
use \TypedArray\TypedCollection;

final class ListDeleteConflictErrors extends TypedCollection
{
    protected ListDeleteConflictErrorsItem $type;
}
