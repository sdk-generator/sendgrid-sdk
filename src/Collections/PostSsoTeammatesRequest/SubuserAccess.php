<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\PostSsoTeammatesRequest;

use \SendGridSDK\DTOs\PostSsoTeammatesRequest\SubuserAccess\Item;
use \TypedArray\TypedCollection;

final class SubuserAccess extends TypedCollection
{
    protected Item $type;
}
