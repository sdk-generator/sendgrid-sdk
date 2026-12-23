<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class IntegrationInput extends DTO
{
    #[Wire('destination')]
    public const string DESTINATION = 'Segment';

    #[Required]
    public IntegrationInputFilters $filters;

    public string $label;

    #[Required]
    public IntegrationInputProperties $properties;
}
