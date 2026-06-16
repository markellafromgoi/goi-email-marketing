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

/* @bundles/FormBundle/Form/Type/ActionType.php */
class __TwigTemplate_cad5ddb5332a6ae79e33ba169792da36 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class ActionType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$masks = [\x27description\x27 => \x27html\x27];

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.core.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
                \x27required\x27   => false,
            ]
        );

        \$properties      = (!empty(\$options[\x27data\x27][\x27properties\x27])) ? \$options[\x27data\x27][\x27properties\x27] : null;
        \$formType        = \$options[\x27settings\x27][\x27formType\x27];
        \$formTypeOptions = [
            \x27label\x27 => false,
            \x27data\x27  => \$properties,
            \x27attr\x27  => [
                \x27data-formid\x27 => \$options[\x27formId\x27], // sneaky way of feeding the formId without requiring the option
            ],
        ];
        if (isset(\$options[\x27settings\x27][\x27formTypeCleanMasks\x27])) {
            \$masks[\x27properties\x27] = \$options[\x27settings\x27][\x27formTypeCleanMasks\x27];
        }
        if (!empty(\$options[\x27settings\x27][\x27formTypeOptions\x27])) {
            // Ensure that attr is not overwritten
            if (isset(\$options[\x27settings\x27][\x27formTypeOptions\x27][\x27attr\x27])) {
                \$options[\x27settings\x27][\x27formTypeOptions\x27][\x27attr\x27][\x27data-formid\x27] = \$options[\x27formId\x27];
            }
            \$formTypeOptions = array_merge(\$formTypeOptions, \$options[\x27settings\x27][\x27formTypeOptions\x27]);
        }
        \$builder->add(\x27properties\x27, \$formType, \$formTypeOptions);

        \$builder->add(\x27type\x27, HiddenType::class);

        \$update = !empty(\$properties);
        if (!empty(\$update)) {
            \$btnValue = \x27mautic.core.form.update\x27;
            \$btnIcon  = \x27ri-edit-line\x27;
        } else {
            \$btnValue = \x27mautic.core.form.add\x27;
            \$btnIcon  = \x27ri-add-line\x27;
        }

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27save_text\x27       => \$btnValue,
                \x27save_icon\x27       => \$btnIcon,
                \x27apply_text\x27      => false,
                \x27container_class\x27 => \x27bottom-form-buttons\x27,
            ]
        );

        \$builder->add(
            \x27formId\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        \$builder->addEventSubscriber(new CleanFormSubscriber(\$masks));

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27settings\x27, \x27formId\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27formaction\x27;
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
        return "@bundles/FormBundle/Form/Type/ActionType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/ActionType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/ActionType.php");
    }
}
