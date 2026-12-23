<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post\Response200\Recipients\Item\CustomFields\Item;
use \TypedArray\TypedCollection;

final class SearchRecipientResponse200RecipientsItemCustomFields extends TypedCollection
{
    protected Item $type;
}
