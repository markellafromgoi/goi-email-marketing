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

/* @bundles/FormBundle/Form/Type/FormFieldTelType.php */
class __TwigTemplate_07ffec89b63b81cb7218588b8245ad4c extends Template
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
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class FormFieldTelType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27international\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.type.tel.international\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27international\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27international_validationmsg\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.form.validationmsg\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \$this->translator->trans(\x27mautic.core.form.default\x27).\x27: \x27.\$this->translator->trans(\x27mautic.form.submission.phone.invalid\x27, [], \x27validators\x27),
                    \x27data-show-on\x27 => \x27{\"formfield_validation_international_1\": \"checked\"}\x27,
                ],
                \x27required\x27 => false,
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
        return "@bundles/FormBundle/Form/Type/FormFieldTelType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldTelType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldTelType.php");
    }
}
