<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class ListSubuserByTemplateResponse401Errors extends TypedCollection
{
    protected Item $type;
}
