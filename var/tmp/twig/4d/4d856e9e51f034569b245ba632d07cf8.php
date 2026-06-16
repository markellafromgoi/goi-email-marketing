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

/* @bundles/LeadBundle/Form/Type/CampaignEventLeadCampaignsType.php */
class __TwigTemplate_48fb9952c781c1265f2bc5349bd0a1ce extends Template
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

use Mautic\\CampaignBundle\\Form\\Type\\CampaignListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventLeadCampaignsType extends AbstractType
{
    public function __construct(
        protected ListModel \$listModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27campaigns\x27,
            CampaignListType::class, [
                \x27label\x27      => \x27mautic.lead.lead.events.campaigns.membership\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => true,
            ]);

        \$builder->add(
            \x27dataAddedLimit\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.lead.lead.events.campaigns.date.added.filter\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27dataAddedLimit\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27expr\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.lead.events.campaigns.expression\x27,
                \x27multiple\x27          => false,
                \x27choices\x27           => \$this->listModel->getOperatorsForFieldType([
                    \x27include\x27 => [
                        \x27gt\x27,
                        \x27lt\x27,
                    ],
                ]),
                \x27required\x27   => false,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"campaignevent_properties_dataAddedLimit_1\":\"checked\"}\x27,
                ],
            ]
        );

        \$builder->add(
            \x27dateAdded\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.lead.events.campaigns.date\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-toggle\x27  => \x27datetime\x27,
                    \x27data-show-on\x27 => \x27{\"campaignevent_properties_dataAddedLimit_1\":\"checked\"}\x27,
                ],
                \x27required\x27 => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_lead_campaigns\x27;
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventLeadCampaignsType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventLeadCampaignsType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventLeadCampaignsType.php");
    }
}
