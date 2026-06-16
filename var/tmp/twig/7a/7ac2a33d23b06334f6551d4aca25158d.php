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

/* @bundles/PointBundle/Form/Type/TriggerEventType.php */
class __TwigTemplate_a5a483b5a43ffa2c6588960aa227c5fa extends Template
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

namespace Mautic\\PointBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class TriggerEventType extends AbstractType
{
    /**
     * @param FormBuilderInterface<array<mixed>|null> \$builder
     * @param array<string, mixed>                    \$options
     */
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

        if (!empty(\$options[\x27settings\x27][\x27formType\x27])) {
            \$properties = (!empty(\$options[\x27data\x27][\x27properties\x27])) ? \$options[\x27data\x27][\x27properties\x27] : null;

            \$formTypeOptions = [
                \x27label\x27 => false,
                \x27data\x27  => \$properties,
            ];
            if (!empty(\$options[\x27settings\x27][\x27formTypeOptions\x27])) {
                \$formTypeOptions = array_merge(\$formTypeOptions, \$options[\x27settings\x27][\x27formTypeOptions\x27]);
            }

            if (isset(\$options[\x27settings\x27][\x27formTypeCleanMasks\x27])) {
                \$masks[\x27properties\x27] = \$options[\x27settings\x27][\x27formTypeCleanMasks\x27];
            }

            \$builder->add(\x27properties\x27, \$options[\x27settings\x27][\x27formType\x27], \$formTypeOptions);
        }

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
            \x27triggerId\x27,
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
        \$resolver->setDefaults([\x27settings\x27 => false]);
        \$resolver->setRequired([\x27settings\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27pointtriggerevent\x27;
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
        return "@bundles/PointBundle/Form/Type/TriggerEventType.php";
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
        return new Source("", "@bundles/PointBundle/Form/Type/TriggerEventType.php", "/var/www/html/mautic/app/bundles/PointBundle/Form/Type/TriggerEventType.php");
    }
}
