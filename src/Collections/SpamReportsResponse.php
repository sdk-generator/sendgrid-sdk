<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SpamReportsResponseItem;
use \TypedArray\TypedCollection;

final class SpamReportsResponse extends TypedCollection
{
    protected SpamReportsResponseItem $type;
}
