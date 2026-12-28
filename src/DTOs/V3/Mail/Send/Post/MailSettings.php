<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Mail\Send\Post\MailSettings\{
    BypassBounceManagement, BypassListManagement, BypassSpamManagement, BypassUnsubscribeManagement, Footer, SandboxMode
};

final class MailSettings extends DTO
{
    public BypassBounceManagement $bypass_bounce_management;

    public BypassListManagement $bypass_list_management;

    public BypassSpamManagement $bypass_spam_management;

    public BypassUnsubscribeManagement $bypass_unsubscribe_management;

    public Footer $footer;

    public SandboxMode $sandbox_mode;
}
