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

/* @bundles/PluginBundle/Form/Constraint/CanPublishValidator.php */
class __TwigTemplate_886e058f2fb5629fb9791e3fa2549d4e extends Template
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

namespace Mautic\\PluginBundle\\Form\\Constraint;

use Mautic\\PluginBundle\\Event\\PluginIsPublishedEvent;
use Mautic\\PluginBundle\\PluginEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;

class CanPublishValidator extends ConstraintValidator
{
    public function __construct(private EventDispatcherInterface \$eventDispatcher)
    {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (1 !== \$value) {
            return;
        }
        if (!\$constraint instanceof CanPublish) {
            throw new \\Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException(\$constraint, CanPublish::class);
        }
        \$event = new PluginIsPublishedEvent(\$value, \$constraint->integrationName);
        \$event = \$this->eventDispatcher->dispatch(\$event, PluginEvents::PLUGIN_IS_PUBLISHED_STATE_CHANGING);

        if (!\$event->isCanPublish()) {
            \$this->context->buildViolation(\$event->getMessage())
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
        return "@bundles/PluginBundle/Form/Constraint/CanPublishValidator.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Constraint/CanPublishValidator.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Constraint/CanPublishValidator.php");
    }
}
