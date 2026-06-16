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

/* @bundles/FormBundle/Validator/Constraint/SliderMaxGreaterThanMinValidator.php */
class __TwigTemplate_d6562d033c35584fd2066926f6c32c0e extends Template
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

namespace Mautic\\FormBundle\\Validator\\Constraint;

use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class SliderMaxGreaterThanMinValidator extends ConstraintValidator
{
    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof SliderMaxGreaterThanMin) {
            throw new UnexpectedTypeException(\$constraint, SliderMaxGreaterThanMin::class);
        }

        \$form = \$this->resolveParentForm();
        if (!\$form instanceof FormInterface) {
            return;
        }

        \$min = \$form->has(\x27min\x27) ? \$form->get(\x27min\x27)->getData() : null;
        if (null === \$min || \x27\x27 === \$min) {
            return;
        }

        if (!is_numeric(\$min) || !is_numeric(\$value)) {
            return;
        }

        \$min = (int) \$min;
        \$max = (int) \$value;

        if (\$min >= \$max) {
            \$this->context->buildViolation(\$constraint->message)->addViolation();
        }
    }

    private function resolveParentForm(): ?FormInterface
    {
        \$object = \$this->context->getObject();
        if (\$object instanceof FormInterface) {
            \$parent = \$object->getParent();
            if (\$parent instanceof FormInterface) {
                return \$parent;
            }
        }

        \$root = \$this->context->getRoot();

        return \$root instanceof FormInterface ? \$root : null;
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
        return "@bundles/FormBundle/Validator/Constraint/SliderMaxGreaterThanMinValidator.php";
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
        return new Source("", "@bundles/FormBundle/Validator/Constraint/SliderMaxGreaterThanMinValidator.php", "/var/www/html/mautic/app/bundles/FormBundle/Validator/Constraint/SliderMaxGreaterThanMinValidator.php");
    }
}
