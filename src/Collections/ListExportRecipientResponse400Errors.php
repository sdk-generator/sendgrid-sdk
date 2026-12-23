<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListExportRecipientResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListExportRecipientResponse400Errors extends TypedCollection
{
    protected ListExportRecipientResponse400ErrorsItem $type;
}
