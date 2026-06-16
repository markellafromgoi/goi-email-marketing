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

/* @bundles/FormBundle/Form/Type/FormFieldConditionType.php */
class __TwigTemplate_667310eb5f8df648251fa602cc84d303 extends Template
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

declare(strict_types=1);

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\FormBundle\\Helper\\PropertiesAccessor;
use Mautic\\FormBundle\\Model\\FieldModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class FormFieldConditionType extends AbstractType
{
    public function __construct(
        private FieldModel \$fieldModel,
        private PropertiesAccessor \$propertiesAccessor,
    ) {
    }

    /**
     * @param FormBuilderInterface<string|FormBuilderInterface> \$builder
     * @param mixed[]                                           \$options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27values\x27 => \x27clean\x27]));

        \$choices = [];
        if (!empty(\$options[\x27parent\x27])) {
            \$fields = \$this->fieldModel->getSessionFields(\$options[\x27formId\x27]);
            if (isset(\$fields[\$options[\x27parent\x27]])) {
                \$choices = \$this->propertiesAccessor->getChoices(
                    \$this->propertiesAccessor->getProperties(\$fields[\$options[\x27parent\x27]])
                );
            }
        }

        \$builder->add(
            \x27values\x27,
            ChoiceType::class,
            [
                \x27choices\x27  => \$choices,
                \x27multiple\x27 => true,
                \x27label\x27    => false,
                \x27attr\x27     => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"formfield_conditions_any_0\": \"checked\",\"formfield_conditions_expr\": \"notIn\"}\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27any\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.form.condition.any_value\x27,
                \x27attr\x27  => [
                    \x27data-show-on\x27 => \x27{\"formfield_conditions_expr\": \"in\"}\x27,
                ],
                \x27data\x27 => \$options[\x27data\x27][\x27any\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27expr\x27,
            ChoiceType::class,
            [
                \x27choices\x27  => [
                    \x27mautic.core.operator.in\x27    => \x27in\x27,
                    \x27mautic.core.operator.notin\x27 => \x27notIn\x27,
                ],
                \x27label\x27       => false,
                \x27placeholder\x27 => false,
                \x27attr\x27        => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27formId\x27 => null,
                \x27parent\x27 => null,
            ]
        );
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
        return "@bundles/FormBundle/Form/Type/FormFieldConditionType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldConditionType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldConditionType.php");
    }
}
