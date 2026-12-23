<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\InviteTeammateResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class InviteTeammateResponse400Errors extends TypedCollection
{
    protected InviteTeammateResponse400ErrorsItem $type;
}
