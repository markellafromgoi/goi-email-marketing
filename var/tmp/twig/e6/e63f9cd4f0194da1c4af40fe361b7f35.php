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

/* @bundles/LeadBundle/Form/Type/PointActionType.php */
class __TwigTemplate_175f0fc003261145292c1ffef2e57f76 extends Template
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

use Mautic\\PointBundle\\Form\\Type\\GroupListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotEqualTo;

/**
 * @extends AbstractType<mixed>
 */
class PointActionType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27points\x27,
            NumberType::class,
            [
                \x27label\x27       => \x27mautic.lead.lead.event.points\x27,
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27scale\x27       => 0,
                \x27data\x27        => \$options[\x27data\x27][\x27points\x27] ?? 0,
                \x27constraints\x27 => [
                    new NotEqualTo(
                        [
                            \x27value\x27   => \x270\x27,
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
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

    public function getBlockPrefix(): string
    {
        return \x27leadpoints_action\x27;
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
        return "@bundles/LeadBundle/Form/Type/PointActionType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/PointActionType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/PointActionType.php");
    }
}
