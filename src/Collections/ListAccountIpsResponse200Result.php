<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListAccountIpsResponse200Result extends TypedCollection
{
    protected Item $type;
}
