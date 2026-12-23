<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\SubuserAccess\Item;
use \TypedArray\TypedCollection;

final class ListSubuserByTemplateResponse200SubuserAccess extends TypedCollection
{
    protected Item $type;
}
