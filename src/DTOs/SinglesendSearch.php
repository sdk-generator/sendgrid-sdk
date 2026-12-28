<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\SinglesendSearch\Status;

final class SinglesendSearch extends DTO
{
    public Strings $categories;

    #[Length(min: 1, max: 100)]
    public string $name;

    public Status $status;
}
