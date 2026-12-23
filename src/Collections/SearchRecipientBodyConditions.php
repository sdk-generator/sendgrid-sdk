<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbSegmentsConditions;
use \TypedArray\TypedCollection;

final class SearchRecipientBodyConditions extends TypedCollection
{
    protected ContactdbSegmentsConditions $type;
}
