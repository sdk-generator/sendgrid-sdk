<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateRecipientBodyItem;
use \TypedArray\TypedCollection;

final class UpdateRecipientBody extends TypedCollection
{
    protected UpdateRecipientBodyItem $type;
}
