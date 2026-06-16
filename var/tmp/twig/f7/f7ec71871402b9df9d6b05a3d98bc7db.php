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

/* @bundles/StageBundle/Form/Type/GenericStageActionType.php */
class __TwigTemplate_8b51655aa9041c9459dfda2eab1a5fa8 extends Template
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

namespace Mautic\\StageBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class GenericStageActionType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$default = (empty(\$options[\x27data\x27][\x27weight\x27])) ? 0 : (int) \$options[\x27data\x27][\x27weight\x27];
        \$builder->add(\x27weight\x27, NumberType::class, [
            \x27label\x27      => \x27mautic.stage.action.weight\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.stage.action.weight.help\x27,
            ],
            \x27scale\x27 => 0,
            \x27data\x27  => \$default,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27genericstage_settings\x27;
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
        return "@bundles/StageBundle/Form/Type/GenericStageActionType.php";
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
        return new Source("", "@bundles/StageBundle/Form/Type/GenericStageActionType.php", "/var/www/html/mautic/app/bundles/StageBundle/Form/Type/GenericStageActionType.php");
    }
}
