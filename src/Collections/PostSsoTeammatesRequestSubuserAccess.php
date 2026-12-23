<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\PostSsoTeammatesRequest\SubuserAccess\Item;
use \TypedArray\TypedCollection;

final class PostSsoTeammatesRequestSubuserAccess extends TypedCollection
{
    protected Item $type;
}
