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

/* @bundles/EmailBundle/Validator/TextOnlyDynamicContentValidator.php */
class __TwigTemplate_62ff4e919eca88e8a7594f7d2eb2f085 extends Template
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

use Mautic\\DynamicContentBundle\\DynamicContent\\TypeList;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class TextOnlyDynamicContentValidator extends ConstraintValidator
{
    public function __construct(private DynamicContentModel \$dynamicContentModel)
    {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        // Skip validation for null or empty values
        if (null === \$value || \x27\x27 === \$value) {
            return;
        }

        if (!is_string(\$value)) {
            throw new UnexpectedTypeException(\$value, \x27string\x27);
        }

        if (!\$constraint instanceof TextOnlyDynamicContent) {
            throw new UnexpectedTypeException(\$constraint, TextOnlyDynamicContent::class);
        }

        // Pattern to match DWC tokens in the format {dwc=slotname}
        preg_match_all(\x27/{dwc=([^}]*)}/\x27, \$value, \$matches);

        foreach (\$matches[1] as \$slotName) {
            // Retrieve DWC item by slot name
            \$dwcItem = \$this->dynamicContentModel->checkEntityBySlotName(\$slotName, TypeList::HTML);

            // Perform the validation against the type
            if (\$dwcItem) {
                \$this->context->buildViolation(
                    \$constraint->message, [\x27%slotName%\x27 => \$slotName])
                    ->addViolation();
            }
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
        return "@bundles/EmailBundle/Validator/TextOnlyDynamicContentValidator.php";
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
        return new Source("", "@bundles/EmailBundle/Validator/TextOnlyDynamicContentValidator.php", "/var/www/html/mautic/app/bundles/EmailBundle/Validator/TextOnlyDynamicContentValidator.php");
    }
}
