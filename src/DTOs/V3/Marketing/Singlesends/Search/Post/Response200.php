<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Search\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SinglesendResponseShortArray;
use \SendGridSDK\DTOs\McSinglesendsMetadata;

final class Response200 extends DTO
{
    public McSinglesendsMetadata $_metadata;

    public SinglesendResponseShortArray $result;
}
