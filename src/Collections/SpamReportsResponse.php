<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SpamReportsResponse\Item;
use \TypedArray\TypedCollection;

final class SpamReportsResponse extends TypedCollection
{
    protected Item $type;
}
