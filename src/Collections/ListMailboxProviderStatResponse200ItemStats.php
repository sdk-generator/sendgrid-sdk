<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailboxProviderStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListMailboxProviderStatResponse200ItemStats extends TypedCollection
{
    protected ListMailboxProviderStatResponse200ItemStatsItem $type;
}
