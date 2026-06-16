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

/* @bundles/LeadBundle/Form/Type/CampaignEventPointType.php */
class __TwigTemplate_35d1a6be8b8357d663f9d18e2bd5c6c0 extends Template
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

use Mautic\\LeadBundle\\Provider\\TypeOperatorProviderInterface;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\PointBundle\\Form\\Type\\GroupListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<CampaignEventPointType>
 */
class CampaignEventPointType extends AbstractType
{
    public function __construct(
        private TypeOperatorProviderInterface \$typeOperatorProvider,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27operator\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.campaign.event.point_operator\x27,
                \x27multiple\x27          => false,
                \x27choices\x27           => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27required\x27   => true,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            ]
        );

        \$builder->add(
            \x27score\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.lead.campaign.event.point_score\x27,
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27scale\x27      => 0,
                \x27required\x27   => true,
            ]
        );

        \$builder->add(\x27group\x27, GroupListType::class, [
            \x27label\x27            => \x27mautic.lead.campaign.event.point_group\x27,
            \x27label_attr\x27       => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27             => [
                \x27class\x27    => \x27form-control\x27,
                \x27tooltip\x27  => \x27mautic.lead.campaign.event.point_group.help\x27,
            ],
            \x27required\x27         => false,
            \x27by_reference\x27     => false,
            \x27return_entity\x27    => false,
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventPointType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventPointType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventPointType.php");
    }
}
