<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchRecipientBodyConditions;

final class Post extends DTO
{
    #[Required]
    public SearchRecipientBodyConditions $conditions;

    #[Required, Format('int32')]
    public int $list_id;
}
