<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put\Response200\UploadHeaders\Item;
use \TypedArray\TypedCollection;

final class ImportContactResponse200UploadHeaders extends TypedCollection
{
    protected Item $type;
}
