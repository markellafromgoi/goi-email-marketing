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

/* @bundles/CampaignBundle/Form/Validator/Constraints/InfiniteLoopValidator.php */
class __TwigTemplate_161149f9fb0d907cd6bef2de8fbe1bb2 extends Template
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

namespace Mautic\\CampaignBundle\\Form\\Validator\\Constraints;

use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class InfiniteLoopValidator extends ConstraintValidator
{
    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof InfiniteLoop) {
            throw new UnexpectedTypeException(\$constraint, InfiniteLoop::class);
        }

        \$data = \$this->context->getRoot()->getData();

        \$this->validateEvent(\$this->context, \$data[\x27triggerMode\x27] ?? \x27\x27, \$value, (int) (\$data[\x27triggerInterval\x27] ?? 0), \$data[\x27triggerIntervalUnit\x27] ?? \x27\x27);
    }

    /**
     * @param string[] \$addTo
     */
    public function validateEvent(ExecutionContextInterface \$context, string \$triggerMode, array \$addTo, int \$triggerInterval, string \$triggerIntervalUnit): void
    {
        if (!in_array(\x27this\x27, \$addTo)) {
            return;
        }

        if (\x27immediate\x27 === \$triggerMode) {
            \$context->buildViolation(\x27mautic.campaign.infiniteloop.immediate\x27)->addViolation();

            return;
        }

        if (\x27interval\x27 === \$triggerMode && \x27i\x27 === \$triggerIntervalUnit && \$triggerInterval < 30) {
            \$context->buildViolation(\x27mautic.campaign.infiniteloop.interval\x27)
                ->setParameter(\x27%count%\x27, (string) \$triggerInterval)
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
        return "@bundles/CampaignBundle/Form/Validator/Constraints/InfiniteLoopValidator.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Validator/Constraints/InfiniteLoopValidator.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Validator/Constraints/InfiniteLoopValidator.php");
    }
}
