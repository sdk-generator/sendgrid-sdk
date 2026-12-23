<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailboxProviders\Stats\Get\Response200\Item\Stats\Item;
use \TypedArray\TypedCollection;

final class ListMailboxProviderStatResponse200ItemStats extends TypedCollection
{
    protected Item $type;
}
