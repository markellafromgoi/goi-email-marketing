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

/* @bundles/EmailBundle/Form/Type/EmailOpenType.php */
class __TwigTemplate_c816ab9f4f9e9663b4ded30c54a37b22 extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class EmailOpenType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$defaultOptions = [
            \x27label\x27      => \x27mautic.email.open.limittoemails\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.email.open.limittoemails_descr\x27,
            ],
            \x27required\x27   => false,
            \x27email_type\x27 => null,
        ];

        if (isset(\$options[\x27list_options\x27])) {
            if (isset(\$options[\x27list_options\x27][\x27attr\x27])) {
                \$defaultOptions[\x27attr\x27] = array_merge(\$defaultOptions[\x27attr\x27], \$options[\x27list_options\x27][\x27attr\x27]);
                unset(\$options[\x27list_options\x27][\x27attr\x27]);
            }

            \$defaultOptions = array_merge(\$defaultOptions, \$options[\x27list_options\x27]);
        }

        \$builder->add(\x27emails\x27, EmailListType::class, \$defaultOptions);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefined([\x27list_options\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27emailopen_list\x27;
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
        return "@bundles/EmailBundle/Form/Type/EmailOpenType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailOpenType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailOpenType.php");
    }
}
