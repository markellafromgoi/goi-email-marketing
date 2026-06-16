<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/EmailBundle/Helper/BotRatioHelper.php */
class __TwigTemplate_6c3f5753db541f10bddb6464e1cebee8 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

declare(strict_types=1);

namespace Mautic\\EmailBundle\\Helper;

use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\EmailBundle\\Entity\\Stat;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;

class BotRatioHelper
{
    /**
     * @param string[] \$blockedUserAgents
     * @param string[] \$blockedIPAddresses
     */
    public function __construct(
        #[Autowire(env: \x27float:MAUTIC_BOT_HELPER_BOT_RATIO_THRESHOLD\x27)]
        private float \$botRatioThreshold = 0.6,

        #[Autowire(env: \x27int:MAUTIC_BOT_HELPER_TIME_EMAIL_THRESHOLD\x27)]
        private int \$timeFromEmailThreshold = 2,

        #[Autowire(env: \x27json:MAUTIC_BOT_HELPER_BLOCKED_USER_AGENTS\x27)]
        private array \$blockedUserAgents = [],

        #[Autowire(env: \x27json:MAUTIC_BOT_HELPER_BLOCKED_IP_ADDRESSES\x27)]
        private array \$blockedIPAddresses = [],
    ) {
    }

    public function isHitByBot(Stat \$emailStat, \\DateTimeInterface \$emailHitDateTime, IpAddress \$ipAddress, string \$userAgent): bool
    {
        \$totalPoints = (int) \$this->isUnderTimeThreshold(\$emailStat, \$emailHitDateTime) +
            (int) \$this->isIpInIgnoreList(\$ipAddress) +
            (int) \$this->isUserAgentInIgnoreList(\$userAgent);

        return \$totalPoints / 3 >= \$this->botRatioThreshold;
    }

    private function isUnderTimeThreshold(Stat \$emailStat, \\DateTimeInterface \$emailHitDateTime): bool
    {
        \$timeFromSend = \$emailHitDateTime->getTimestamp() - \$emailStat->getDateSent()->getTimestamp();

        return \$timeFromSend < \$this->timeFromEmailThreshold;
    }

    private function isIpInIgnoreList(IpAddress \$ipAddress): bool
    {
        // Create a clone so that setting up do not track IP list here will not update original blocked Ip List
        \$ipAddressLocal = clone \$ipAddress;
        \$ipAddressLocal->setDoNotTrackList(\$this->blockedIPAddresses);

        return !\$ipAddressLocal->isTrackable();
    }

    private function isUserAgentInIgnoreList(string \$userAgent): bool
    {
        foreach (\$this->blockedUserAgents as \$blockedUserAgent) {
            if (str_contains(\$userAgent, \$blockedUserAgent)) {
                return true;
            }
        }

        return false;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Helper/BotRatioHelper.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/EmailBundle/Helper/BotRatioHelper.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/BotRatioHelper.php");
    }
}
