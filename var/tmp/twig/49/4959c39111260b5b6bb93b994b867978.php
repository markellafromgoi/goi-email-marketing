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

/* @bundles/DynamicContentBundle/Validator/Constraints/SlotNameTypeValidator.php */
class __TwigTemplate_e28b861d08516cecd0e30311e0ab8003 extends Template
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

use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

class SlotNameTypeValidator extends ConstraintValidator
{
    public function __construct(private DynamicContentModel \$dynamicContentModel)
    {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof SlotNameType) {
            throw new UnexpectedTypeException(\$constraint, SlotNameType::class);
        }

        if (!\$value instanceof DynamicContent) {
            return;
        }

        \$slotName = \$value->getSlotName();
        if (empty(\$slotName) || \$value->getIsCampaignBased()) {
            return;
        }

        \$existingContents = \$this->dynamicContentModel->
            checkEntityBySlotName(\$slotName, \$value->getType(), \x27!=\x27, \$value->getId());
        if (\$existingContents) {
            \$this->context->buildViolation(\$constraint->message)
                ->atPath(\x27type\x27)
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
        return "@bundles/DynamicContentBundle/Validator/Constraints/SlotNameTypeValidator.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Validator/Constraints/SlotNameTypeValidator.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Validator/Constraints/SlotNameTypeValidator.php");
    }
}
