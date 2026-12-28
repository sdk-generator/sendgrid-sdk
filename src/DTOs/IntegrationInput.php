<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\IntegrationInput\{Filters, Properties};

final class IntegrationInput extends DTO
{
    #[Wire('destination')]
    public const string DESTINATION = 'Segment';

    #[Required]
    public Filters $filters;

    public string $label;

    #[Required]
    public Properties $properties;
}
