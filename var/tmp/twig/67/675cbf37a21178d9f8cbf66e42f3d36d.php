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

/* @bundles/FormBundle/Form/Type/ConstrainedIntegerType.php */
class __TwigTemplate_e2a0e4f9d37ec3caae242e78f5cc9692 extends Template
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

use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraint;

/**
 * Custom IntegerType that supports constraints.
 */
final class ConstrainedIntegerType extends IntegerType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        parent::configureOptions(\$resolver);

        \$resolver->setDefined(\x27constraints\x27);
        \$resolver->setAllowedTypes(\x27constraints\x27, [\x27array\x27]);
        \$resolver->setAllowedValues(\x27constraints\x27, function (\$constraints) {
            if (!is_array(\$constraints)) {
                return false;
            }

            foreach (\$constraints as \$constraint) {
                if (!\$constraint instanceof Constraint) {
                    return false;
                }
            }

            return true;
        });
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
        return "@bundles/FormBundle/Form/Type/ConstrainedIntegerType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/ConstrainedIntegerType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/ConstrainedIntegerType.php");
    }
}
