<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result\Checks;
use \SendGridSDK\Enums\Verdict;

final class Result extends DTO
{
    #[Required]
    public Checks $checks;

    #[Required]
    public string $email;

    #[Required]
    public string $host;

    #[Required]
    public string $ip_address;

    #[Required]
    public string $local;

    #[Required]
    public float $score;

    public string $source;

    public string $suggestion;

    #[Required]
    public Verdict $verdict;
}
