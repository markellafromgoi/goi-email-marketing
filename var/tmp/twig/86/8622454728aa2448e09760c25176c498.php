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

/* @bundles/CoreBundle/Form/Type/DateRangeType.php */
class __TwigTemplate_2722fc430b0c658fb3b5635ce1e30fbb extends Template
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

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;

/**
 * @extends AbstractType<mixed>
 */
class DateRangeType extends AbstractType
{
    public function __construct(
        private RequestStack \$requestStack,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$session         = \$this->requestStack->getSession();
        \$humanFormat     = \x27M j, Y\x27;
        \$sessionDateFrom = \$session->get(\x27mautic.daterange.form.from\x27);
        \$sessionDateTo   = \$session->get(\x27mautic.daterange.form.to\x27);
        if (!empty(\$sessionDateFrom) && !empty(\$sessionDateTo)) {
            \$defaultFrom = new \\DateTime(\$sessionDateFrom);
            \$defaultTo   = new \\DateTime(\$sessionDateTo);
        } else {
            \$dateRangeDefault = \$this->coreParametersHelper->get(\x27default_daterange_filter\x27, \x27-1 month\x27);
            \$defaultFrom      = new \\DateTime(\$dateRangeDefault);
            \$defaultTo        = new \\DateTime();
        }

        \$dateFrom = (empty(\$options[\x27data\x27][\x27date_from\x27]))
            ?
            \$defaultFrom
            :
            new \\DateTime(\$options[\x27data\x27][\x27date_from\x27]);

        \$builder->add(
            \x27date_from\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.date.from\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
                \x27data\x27       => \$dateFrom->format(\$humanFormat),
            ]
        );

        \$dateTo = (empty(\$options[\x27data\x27][\x27date_to\x27]))
            ?
            \$defaultTo
            :
            new \\DateTime(\$options[\x27data\x27][\x27date_to\x27]);

        \$builder->add(
            \x27date_to\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.date.to\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
                \x27data\x27       => \$dateTo->format(\$humanFormat),
            ]
        );

        \$builder->add(
            \x27apply\x27,
            SubmitType::class,
            [
                \x27label\x27 => \x27mautic.core.form.apply\x27,
                \x27attr\x27  => [\x27class\x27 => \x27btn btn-ghost\x27],
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        \$session->set(\x27mautic.daterange.form.from\x27, \$dateFrom->format(\$humanFormat));
        \$session->set(\x27mautic.daterange.form.to\x27, \$dateTo->format(\$humanFormat));
    }

    public function getBlockPrefix(): string
    {
        return \x27daterange\x27;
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
        return "@bundles/CoreBundle/Form/Type/DateRangeType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/DateRangeType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/DateRangeType.php");
    }
}
