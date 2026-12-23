<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SearchRecipientResponse200RecipientsItem;
use \TypedArray\TypedCollection;

final class SearchRecipientResponse200Recipients extends TypedCollection
{
    protected SearchRecipientResponse200RecipientsItem $type;
}
