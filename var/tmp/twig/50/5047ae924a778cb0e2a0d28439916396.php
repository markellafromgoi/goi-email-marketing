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

/* @bundles/EmailBundle/Validator/ScheduleDateRangeValidator.php */
class __TwigTemplate_fbb38887ae48333ce1140dee4be6adae extends Template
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

namespace Mautic\\EmailBundle\\Validator;

use Mautic\\EmailBundle\\Entity\\Email;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

class ScheduleDateRangeValidator extends ConstraintValidator
{
    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof ScheduleDateRange) {
            throw new UnexpectedTypeException(\$constraint, ScheduleDateRange::class);
        }

        // Handle Email entity validation
        if (\$value instanceof Email) {
            // Skip validation if continueSending is false
            if (!\$value->getContinueSending()) {
                return;
            }

            \$publishUp   = \$value->getPublishUp();
            \$publishDown = \$value->getPublishDown();
            \$pathPrefix  = \x27\x27;
        }
        // Handle form data validation
        elseif (is_array(\$value)) {
            // Skip validation if continueSending is false
            if (!(\$value[\x27continueSending\x27] ?? true)) {
                return;
            }

            \$publishUp   = \$value[\x27publishUp\x27] ?? null;
            \$publishDown = \$value[\x27publishDown\x27] ?? null;
            \$pathPrefix  = \x27[publishDown]\x27;
        }

        if (\$publishUp && \$publishDown && \$publishDown <= \$publishUp) {
            \$this->context->buildViolation(\$constraint->message)
                ->atPath(\$pathPrefix ?: \x27publishDown\x27)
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
        return "@bundles/EmailBundle/Validator/ScheduleDateRangeValidator.php";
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
        return new Source("", "@bundles/EmailBundle/Validator/ScheduleDateRangeValidator.php", "/var/www/html/mautic/app/bundles/EmailBundle/Validator/ScheduleDateRangeValidator.php");
    }
}
