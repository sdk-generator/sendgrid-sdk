<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SeqError;
use \TypedArray\TypedCollection;

final class SeqErrorArray extends TypedCollection
{
    protected SeqError $type;
}
