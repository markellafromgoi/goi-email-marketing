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

/* @bundles/FormBundle/Form/Type/FormFieldEmailType.php */
class __TwigTemplate_8c51fd0a9a31dc7aa05d19bf5d2b927d extends Template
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
class FormFieldEmailType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27donotsubmit\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.type.donotsubmit\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27donotsubmit\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27donotsubmit_validationmsg\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.form.validationmsg\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"formfield_validation_donotsubmit_1\": \"checked\"}\x27,
                ],
                \x27data\x27     => \$options[\x27data\x27][\x27donotsubmit_validationmsg\x27] ?? \$this->translator->trans(\x27mautic.form.submission.email.donotsubmit.invalid\x27, [], \x27validators\x27),
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27blockfreeemail\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.type.blockfreeemail\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.form.field.type.blockfreeemail.tooltip\x27,
                ],
                \x27data\x27  => \$options[\x27data\x27][\x27blockfreeemail\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27blockfreeemail_validationmsg\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.form.validationmsg\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"formfield_validation_blockfreeemail_1\": \"checked\"}\x27,
                ],
                \x27data\x27     => \$options[\x27data\x27][\x27blockfreeemail_validationmsg\x27] ?? \$this->translator->trans(\x27mautic.form.submission.email.freeproviders.invalid\x27, [], \x27validators\x27),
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
        return "@bundles/FormBundle/Form/Type/FormFieldEmailType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldEmailType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldEmailType.php");
    }
}
