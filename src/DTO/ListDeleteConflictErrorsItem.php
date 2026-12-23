<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDeleteConflictErrorsItemResources;

final class ListDeleteConflictErrorsItem extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $message;

    public ListDeleteConflictErrorsItemResources $resources;
}
