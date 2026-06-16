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

/* @bundles/LeadBundle/Form/Type/CampaignEventLeadDeviceType.php */
class __TwigTemplate_a979a11808011799654ce01c78c6e465 extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use DeviceDetector\\Parser\\Device\\AbstractDeviceParser as DeviceParser;
use DeviceDetector\\Parser\\OperatingSystem;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventLeadDeviceType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27device_type\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.campaign.event.device_type\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27          => true,
                \x27choices\x27           => array_combine(DeviceParser::getAvailableDeviceTypeNames(), DeviceParser::getAvailableDeviceTypeNames()),
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27          => false,
            ]
        );

        \$builder->add(
            \x27device_brand\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.campaign.event.device_brand\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27          => true,
                \x27choices\x27           => array_flip(DeviceParser::\$deviceBrands),
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27          => false,
            ]
        );

        \$builder->add(
            \x27device_os\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.campaign.event.device_os\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27          => true,
                \x27choices\x27           => array_combine(array_keys(OperatingSystem::getAvailableOperatingSystemFamilies()), array_keys(OperatingSystem::getAvailableOperatingSystemFamilies())),
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27          => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_lead_device\x27;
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventLeadDeviceType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventLeadDeviceType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventLeadDeviceType.php");
    }
}
