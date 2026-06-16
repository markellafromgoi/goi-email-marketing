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

/* @bundles/LeadBundle/Form/Type/BatchType.php */
class __TwigTemplate_10e4b4632eb9afeb674e2dfca0f57cab extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class BatchType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27add\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.batch.add_to\x27,
                \x27multiple\x27          => true,
                \x27choices\x27           => \$options[\x27items\x27],
                \x27required\x27          => false,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27remove\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.batch.remove_from\x27,
                \x27multiple\x27          => true,
                \x27choices\x27           => \$options[\x27items\x27],
                \x27required\x27          => false,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(\x27ids\x27, HiddenType::class);

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27     => false,
                \x27save_text\x27      => \x27mautic.core.form.save\x27,
                \x27cancel_onclick\x27 => \x27javascript:void(0);\x27,
                \x27cancel_attr\x27    => [
                    \x27data-dismiss\x27 => \x27modal\x27,
                ],
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired(
            [
                \x27items\x27,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27lead_batch\x27;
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
        return "@bundles/LeadBundle/Form/Type/BatchType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/BatchType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/BatchType.php");
    }
}
