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

/* @bundles/FormBundle/Validator/Constraint/SliderStepLessThanMaxValidator.php */
class __TwigTemplate_d5559ee4689af4d8052fc1ad7f7ba060 extends Template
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

final class SliderStepLessThanMaxValidator extends ConstraintValidator
{
    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof SliderStepLessThanMax) {
            throw new UnexpectedTypeException(\$constraint, SliderStepLessThanMax::class);
        }

        \$form = \$this->resolveParentForm();
        if (!\$form instanceof FormInterface) {
            return;
        }

        \$max = \$form->has(\x27max\x27) ? \$form->get(\x27max\x27)->getData() : null;
        if (null === \$max || \x27\x27 === \$max) {
            return;
        }

        if (!is_numeric(\$max) || !is_numeric(\$value)) {
            return;
        }

        \$max  = (int) \$max;
        \$step = (int) \$value;

        if (\$step >= \$max) {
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
        return "@bundles/FormBundle/Validator/Constraint/SliderStepLessThanMaxValidator.php";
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
        return new Source("", "@bundles/FormBundle/Validator/Constraint/SliderStepLessThanMaxValidator.php", "/var/www/html/mautic/app/bundles/FormBundle/Validator/Constraint/SliderStepLessThanMaxValidator.php");
    }
}
