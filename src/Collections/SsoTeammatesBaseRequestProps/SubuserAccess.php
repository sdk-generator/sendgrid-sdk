<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SsoTeammatesBaseRequestProps;

use \SendGridSDK\DTOs\SsoTeammatesBaseRequestProps\SubuserAccess\Item;
use \TypedArray\TypedCollection;

final class SubuserAccess extends TypedCollection
{
    protected Item $type;
}
