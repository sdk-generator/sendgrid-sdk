<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Search\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchSingleSendResponse404Errors;

final class Response404 extends DTO
{
    public SearchSingleSendResponse404Errors $errors;
}
