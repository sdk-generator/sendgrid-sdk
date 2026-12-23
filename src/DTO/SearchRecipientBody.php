<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchRecipientBodyConditions;

final class SearchRecipientBody extends DTO
{
    #[Required]
    public SearchRecipientBodyConditions $conditions;

    #[Required, Format('int32')]
    public int $list_id;
}
