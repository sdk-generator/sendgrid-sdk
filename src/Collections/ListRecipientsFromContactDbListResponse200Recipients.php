<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbRecipient200;
use \TypedArray\TypedCollection;

final class ListRecipientsFromContactDbListResponse200Recipients extends TypedCollection
{
    protected ContactdbRecipient200 $type;
}
