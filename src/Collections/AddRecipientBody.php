<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AddRecipientBodyItem;
use \TypedArray\TypedCollection;

final class AddRecipientBody extends TypedCollection
{
    protected AddRecipientBodyItem $type;
}
