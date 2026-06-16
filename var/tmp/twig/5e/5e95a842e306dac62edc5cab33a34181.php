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

/* @bundles/FormBundle/Form/Type/FormFieldSelectType.php */
class __TwigTemplate_5e9998d827022414a5b988d28b841ec6 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class FormFieldSelectType extends AbstractType
{
    use SortableListTrait;

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (\x27select\x27 === \$options[\x27field_type\x27]) {
            \$this->addSortableList(\$builder, \$options);
        }

        \$builder->add(
            \x27placeholder\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.form.emptyvalue\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        if (!empty(\$options[\x27parentData\x27])) {
            \$default = (empty(\$options[\x27parentData\x27][\x27properties\x27][\x27multiple\x27])) ? false : true;
        } else {
            \$default = false;
        }
        \$builder->add(
            \x27multiple\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.form.multiple\x27,
                \x27data\x27  => \$default,
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27field_type\x27 => \x27select\x27,
                \x27parentData\x27 => [],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27formfield_select\x27;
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
        return "@bundles/FormBundle/Form/Type/FormFieldSelectType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldSelectType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldSelectType.php");
    }
}
