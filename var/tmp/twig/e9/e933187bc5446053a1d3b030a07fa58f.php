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

/* @bundles/LeadBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_42b8e5c8cb7a5ba994729dbb96194f14 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\LeadBundle\\Form\\Type\\ConfigCompanyType;
use Mautic\\LeadBundle\\Form\\Type\\ConfigType;
use Mautic\\LeadBundle\\Form\\Type\\SegmentConfigType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [
                [\x27onConfigGenerate\x27, 0],
                [\x27onConfigCompanyGenerate\x27, 0],
            ],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$leadParameters = \$event->getParametersFromConfig(\x27MauticLeadBundle\x27);
        unset(\$leadParameters[\x27company_unique_identifiers_operator\x27]);
        \$event->addForm([
            \x27bundle\x27     => \x27LeadBundle\x27,
            \x27formAlias\x27  => \x27leadconfig\x27,
            \x27formType\x27   => ConfigType::class,
            \x27formTheme\x27  => \x27@MauticLead/FormTheme/Config/_config_companyconfig_widget.html.twig\x27,
            \x27parameters\x27 => \$leadParameters,
        ]);

        \$segmentParameters = \$event->getParametersFromConfig(\x27MauticLeadBundle\x27);
        unset(
            \$segmentParameters[\x27contact_unique_identifiers_operator\x27],
            \$segmentParameters[\x27contact_columns\x27],
            \$segmentParameters[\x27background_import_if_more_rows_than\x27],
            \$segmentParameters[\x27contact_export_in_background\x27],
            \$segmentParameters[\x27contact_export_limit\x27],
            \$segmentParameters[\x27contact_allow_multiple_companies\x27]
        );
        \$event->addForm([
            \x27bundle\x27     => \x27LeadBundle\x27,
            \x27formAlias\x27  => \x27segment_config\x27,
            \x27formType\x27   => SegmentConfigType::class,
            \x27formTheme\x27  => \x27@MauticLead/FormTheme/Config/_config_leadconfig_widget.html.twig\x27,
            \x27parameters\x27 => \$segmentParameters,
        ]);
    }

    public function onConfigCompanyGenerate(ConfigBuilderEvent \$event): void
    {
        \$parameters = \$event->getParametersFromConfig(\x27MauticLeadBundle\x27);
        \$event->addForm([
            \x27bundle\x27     => \x27LeadBundle\x27,
            \x27formAlias\x27  => \x27companyconfig\x27,
            \x27formType\x27   => ConfigCompanyType::class,
            \x27formTheme\x27  => \x27@MauticLead/FormTheme/Config/_config_segment_config_widget.html.twig\x27,
            \x27parameters\x27 => [
                \x27company_unique_identifiers_operator\x27 => \$parameters[\x27company_unique_identifiers_operator\x27],
            ],
        ]);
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
        return "@bundles/LeadBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ConfigSubscriber.php");
    }
}
