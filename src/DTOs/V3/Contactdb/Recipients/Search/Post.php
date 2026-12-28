<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbSegmentsConditionsArray;

final class Post extends DTO
{
    #[Required]
    public ContactdbSegmentsConditionsArray $conditions;

    #[Required, Format('int32')]
    public int $list_id;
}
