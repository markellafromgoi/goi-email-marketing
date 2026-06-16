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

/* @bundles/CoreBundle/Form/Type/FormButtonsType.php */
class __TwigTemplate_f95ce485f91003cc1ffa092851bc6962 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class FormButtonsType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        foreach (\$options[\x27pre_extra_buttons\x27] as \$btn) {
            \$type = (empty(\$btn[\x27type\x27])) ? ButtonType::class : SubmitType::class;
            \$builder->add(
                \$btn[\x27name\x27],
                \$type,
                [
                    \x27label\x27 => \$btn[\x27label\x27],
                    \x27attr\x27  => \$btn[\x27attr\x27],
                ]
            );
        }

        if (!empty(\$options[\x27apply_text\x27])) {
            \$builder->add(
                \x27apply\x27,
                \$options[\x27apply_type\x27],
                [
                    \x27label\x27 => \$options[\x27apply_text\x27],
                    \x27attr\x27  => array_merge(
                        \$options[\x27apply_attr\x27],
                        [
                            \x27class\x27   => \$options[\x27apply_class\x27],
                            \x27icon\x27    => \$options[\x27apply_icon\x27],
                            \x27onclick\x27 => \$options[\x27apply_onclick\x27],
                        ]
                    ),
                ]
            );
        }

        if (!empty(\$options[\x27save_text\x27])) {
            \$builder->add(
                \x27save\x27,
                \$options[\x27save_type\x27],
                [
                    \x27label\x27 => \$options[\x27save_text\x27],
                    \x27attr\x27  => array_merge(
                        \$options[\x27save_attr\x27],
                        [
                            \x27class\x27   => \$options[\x27save_class\x27],
                            \x27icon\x27    => \$options[\x27save_icon\x27],
                            \x27onclick\x27 => \$options[\x27save_onclick\x27],
                        ]
                    ),
                ]
            );
        }

        if (!empty(\$options[\x27cancel_text\x27])) {
            \$builder->add(
                \x27cancel\x27,
                \$options[\x27cancel_type\x27],
                [
                    \x27label\x27 => \$options[\x27cancel_text\x27],
                    \x27attr\x27  => array_merge(
                        \$options[\x27cancel_attr\x27],
                        [
                            \x27class\x27   => \$options[\x27cancel_class\x27],
                            \x27icon\x27    => \$options[\x27cancel_icon\x27],
                            \x27onclick\x27 => \$options[\x27cancel_onclick\x27],
                        ]
                    ),
                ]
            );
        }

        foreach (\$options[\x27post_extra_buttons\x27] as \$btn) {
            \$type = (empty(\$btn[\x27type\x27])) ? ButtonType::class : SubmitType::class;
            \$builder->add(
                \$btn[\x27name\x27],
                \$type,
                [
                    \x27label\x27 => \$btn[\x27label\x27],
                    \x27attr\x27  => \$btn[\x27attr\x27],
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27apply_text\x27         => \x27mautic.core.form.apply\x27,
                \x27apply_icon\x27         => \x27ri-check-line\x27,
                \x27apply_class\x27        => \x27btn btn-primary btn-apply\x27,
                \x27apply_onclick\x27      => false,
                \x27apply_attr\x27         => [],
                \x27apply_type\x27         => SubmitType::class,
                \x27save_text\x27          => \x27mautic.core.form.saveandclose\x27,
                \x27save_icon\x27          => \x27ri-save-line\x27,
                \x27save_class\x27         => \x27btn btn-primary btn-save\x27,
                \x27save_onclick\x27       => false,
                \x27save_attr\x27          => [],
                \x27save_type\x27          => SubmitType::class,
                \x27cancel_text\x27        => \x27mautic.core.form.cancel\x27,
                \x27cancel_icon\x27        => \x27ri-close-line\x27,
                \x27cancel_class\x27       => \x27btn btn-secondary btn-cancel\x27,
                \x27cancel_onclick\x27     => false,
                \x27cancel_attr\x27        => [],
                \x27cancel_type\x27        => SubmitType::class,
                \x27mapped\x27             => false,
                \x27label\x27              => false,
                \x27required\x27           => false,
                \x27pre_extra_buttons\x27  => [],
                \x27post_extra_buttons\x27 => [],
                \x27container_class\x27    => \x27bottom-form-buttons\x27,
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27containerClass\x27] = \$options[\x27container_class\x27];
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
        return "@bundles/CoreBundle/Form/Type/FormButtonsType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/FormButtonsType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/FormButtonsType.php");
    }
}
