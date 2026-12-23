<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailboxProviderStatResponse200Item;
use \TypedArray\TypedCollection;

final class ListMailboxProviderStatResponse200 extends TypedCollection
{
    protected ListMailboxProviderStatResponse200Item $type;
}
