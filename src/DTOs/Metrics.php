<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Metrics extends DTO
{
    #[Required]
    public int $bounce_drops;

    #[Required]
    public int $bounces;

    #[Required]
    public int $clicks;

    #[Required]
    public int $delivered;

    #[Required]
    public int $invalid_emails;

    #[Required]
    public int $opens;

    #[Required]
    public int $requests;

    #[Required]
    public int $spam_report_drops;

    #[Required]
    public int $spam_reports;

    #[Required]
    public int $unique_clicks;

    #[Required]
    public int $unique_opens;

    #[Required]
    public int $unsubscribes;
}
