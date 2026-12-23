<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McListsInUseResource;
use \TypedArray\TypedCollection;

final class ListDeleteConflictErrorsItemResources extends TypedCollection
{
    protected McListsInUseResource $type;
}
