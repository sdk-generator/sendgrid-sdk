<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchRecipientResponse200Recipients;

final class Response200 extends DTO
{
    public int $recipient_count;

    public SearchRecipientResponse200Recipients $recipients;
}
