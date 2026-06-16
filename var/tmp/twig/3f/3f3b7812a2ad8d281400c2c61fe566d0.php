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

/* @bundles/CampaignBundle/Helper/CampaignEventHelper.php */
class __TwigTemplate_fd564103d63a7c8212cd27f8e2156c37 extends Template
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

namespace Mautic\\CampaignBundle\\Helper;

use Mautic\\CampaignBundle\\Event\\CampaignLeadChangeEvent;

class CampaignEventHelper
{
    /**
     * Determine if this campaign applies.
     */
    public static function validateLeadChangeTrigger(?CampaignLeadChangeEvent \$eventDetails = null, array \$event = []): bool
    {
        if (null == \$eventDetails) {
            return true;
        }

        \$limitToCampaigns = \$event[\x27properties\x27][\x27campaigns\x27];
        \$action           = \$event[\x27properties\x27][\x27action\x27];

        // check against selected campaigns
        if (!empty(\$limitToCampaigns) && !in_array(\$event[\x27campaign\x27][\x27id\x27], \$limitToCampaigns)) {
            return false;
        }

        // check against the selected action (was lead removed or added)
        \$func = \x27was\x27.ucfirst(\$action);
        if (!method_exists(\$eventDetails, \$func) || !\$eventDetails->\$func()) {
            return false;
        }

        return true;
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
        return "@bundles/CampaignBundle/Helper/CampaignEventHelper.php";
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
        return new Source("", "@bundles/CampaignBundle/Helper/CampaignEventHelper.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Helper/CampaignEventHelper.php");
    }
}
