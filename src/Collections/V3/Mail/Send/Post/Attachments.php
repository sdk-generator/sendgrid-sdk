<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Mail\Send\Post;

use \SendGridSDK\DTOs\V3\Mail\Send\Post\Attachments\Item;
use \TypedArray\TypedCollection;

final class Attachments extends TypedCollection
{
    protected Item $type;
}
