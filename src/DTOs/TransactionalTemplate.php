<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\TransactionalTemplatesVersionOutputLeanArray;
use \SendGridSDK\Enums\Generation1;

final class TransactionalTemplate extends DTO
{
    #[Required]
    public Generation1 $generation;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    #[Required, Length(max: 100)]
    public string $name;

    #[Required, Pattern('^(\\d{4}-\\d{2}-\\d{2}) ((\\d{2}):(\\d{2}):(\\d{2}))$')]
    public string $updated_at;

    public TransactionalTemplatesVersionOutputLeanArray $versions;

    public TransactionalTemplateWarning $warning;
}
