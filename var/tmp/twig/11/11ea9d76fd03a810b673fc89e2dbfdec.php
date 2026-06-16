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

/* @bundles/CampaignBundle/Enum/RepublishBehavior.php */
class __TwigTemplate_474873d1c421c1712b180df5211e9f24 extends Template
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

namespace Mautic\\CampaignBundle\\Enum;

/**
 * Defines how the scheduled events behave after a campaign is republished. It has 3 options:
 * - `count_all_time`: There is no counting. The original trigger date is used. The unpublished time is not counted.
 * - `restart_on_publish`: The interval starts from scratch after the campaign is published again.
 * - `count_only_while_published`: The event will only count the time while the campaign is published. If it is unpublished, the counter will not increase.
 */
enum RepublishBehavior: string
{
    case RESTART_ON_PUBLISH         = \x27restart_on_publish\x27;
    case COUNT_ONLY_WHILE_PUBLISHED = \x27count_only_while_published\x27;
    case COUNT_ALL_TIME             = \x27count_all_time\x27;

    public function getLabel(): string
    {
        return \x27mautic.campaignconfig.campaign_republish_behavior.\x27.\$this->value;
    }

    /**
     * Returns all choices as an array suitable for Symfony forms.
     *
     * @return array<string, string>
     */
    public static function getChoices(): array
    {
        \$choices = [];
        foreach (self::cases() as \$case) {
            \$choices[\$case->getLabel()] = \$case->value;
        }

        return \$choices;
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
        return "@bundles/CampaignBundle/Enum/RepublishBehavior.php";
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
        return new Source("", "@bundles/CampaignBundle/Enum/RepublishBehavior.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Enum/RepublishBehavior.php");
    }
}
