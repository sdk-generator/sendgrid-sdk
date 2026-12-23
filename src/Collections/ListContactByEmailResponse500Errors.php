<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListContactByEmailResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListContactByEmailResponse500Errors extends TypedCollection
{
    protected ListContactByEmailResponse500ErrorsItem $type;
}
