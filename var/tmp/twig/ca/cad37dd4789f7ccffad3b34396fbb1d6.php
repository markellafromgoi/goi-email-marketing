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

/* @bundles/PluginBundle/EventListener/PushToIntegrationTrait.php */
class __TwigTemplate_46fbe3c3853e81991010a5b1de9be9aa extends Template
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

namespace Mautic\\PluginBundle\\EventListener;

use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PluginBundle\\Integration\\AbstractIntegration;

/**
 * Static methods must be used due to the Point triggers not being converted to Events yet
 * Once that happens, this can be converted to a standard method classes.
 *
 * Trait PushToIntegrationTrait
 */
trait PushToIntegrationTrait
{
    /**
     * @var IntegrationHelper
     */
    protected static \$integrationHelper;

    /**
     * Used by methodCalls to event subscribers.
     */
    public function setIntegrationHelper(IntegrationHelper \$integrationHelper): void
    {
        static::setStaticIntegrationHelper(\$integrationHelper);
    }

    /**
     * Used by callback methods such as point triggers.
     */
    public static function setStaticIntegrationHelper(IntegrationHelper \$integrationHelper): void
    {
        static::\$integrationHelper = \$integrationHelper;
    }

    protected function pushToIntegration(array \$config, Lead \$lead, array &\$errors = []): bool
    {
        return static::pushIt(\$config, \$lead, \$errors);
    }

    /**
     * Used because the the Point trigger actions have not be converted to Events yet and thus must leverage a callback.
     */
    protected static function pushIt(\$config, \$lead, &\$errors): bool
    {
        \$integration             = (!empty(\$config[\x27integration\x27])) ? \$config[\x27integration\x27] : null;
        \$integrationCampaign     = (!empty(\$config[\x27config\x27][\x27campaigns\x27])) ? \$config[\x27config\x27][\x27campaigns\x27] : null;
        \$integrationMemberStatus = (!empty(\$config[\x27campaign_member_status\x27][\x27campaign_member_status\x27]))
            ? \$config[\x27campaign_member_status\x27][\x27campaign_member_status\x27] : null;
        \$services = static::\$integrationHelper->getIntegrationObjects(\$integration);
        \$success  = true;

        foreach (\$services as \$s) {
            /** @var AbstractIntegration \$s */
            \$settings = \$s->getIntegrationSettings();
            if (!\$settings->isPublished()) {
                continue;
            }

            \$personIds = null;
            if (method_exists(\$s, \x27pushLead\x27)) {
                if (!\$personIds = \$s->resetLastIntegrationError()->pushLead(\$lead, \$config)) {
                    \$success = false;
                    if (\$error = \$s->getLastIntegrationError()) {
                        \$errors[] = \$error;
                    }
                }
            }

            if (\$success && \$integrationCampaign && method_exists(\$s, \x27pushLeadToCampaign\x27)) {
                if (!\$s->resetLastIntegrationError()->pushLeadToCampaign(\$lead, \$integrationCampaign, \$integrationMemberStatus)) {
                    \$success = false;
                    if (\$error = \$s->getLastIntegrationError()) {
                        \$errors[] = \$error;
                    }
                }
            }
        }

        return \$success;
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
        return "@bundles/PluginBundle/EventListener/PushToIntegrationTrait.php";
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
        return new Source("", "@bundles/PluginBundle/EventListener/PushToIntegrationTrait.php", "/var/www/html/mautic/app/bundles/PluginBundle/EventListener/PushToIntegrationTrait.php");
    }
}
