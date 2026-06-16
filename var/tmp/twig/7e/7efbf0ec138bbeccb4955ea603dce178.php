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

/* @bundles/DynamicContentBundle/Validator/Constraints/NoNestingValidator.php */
class __TwigTemplate_b0fadcd372e33da3cba307568dfcf8ab extends Template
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

namespace Mautic\\DynamicContentBundle\\Validator\\Constraints;

use Mautic\\DynamicContentBundle\\Helper\\DynamicContentHelper;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

class NoNestingValidator extends ConstraintValidator
{
    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof NoNesting) {
            throw new UnexpectedTypeException(\$constraint, NoNesting::class);
        }

        if (null === \$value) {
            return;
        }

        if (!is_string(\$value)) {
            throw new UnexpectedTypeException(\$value, \x27string\x27);
        }

        if (preg_match(DynamicContentHelper::DYNAMIC_WEB_CONTENT_REGEX, \$value)) {
            \$this->context->buildViolation(\$constraint->message)
                ->addViolation();
        }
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
        return "@bundles/DynamicContentBundle/Validator/Constraints/NoNestingValidator.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Validator/Constraints/NoNestingValidator.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Validator/Constraints/NoNestingValidator.php");
    }
}
