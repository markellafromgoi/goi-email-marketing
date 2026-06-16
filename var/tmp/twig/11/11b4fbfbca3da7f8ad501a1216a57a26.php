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

/* @bundles/CoreBundle/Twig/Extension/OverrideIncludeExtension.php */
class __TwigTemplate_8999dd21fe20feafdf52bc2d012121a7 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomTemplateEvent;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Twig\\Environment;
use Twig\\Extension\\AbstractExtension;
use Twig\\Extension\\CoreExtension;
use Twig\\TwigFunction;

final class OverrideIncludeExtension extends AbstractExtension
{
    public function __construct(
        private EventDispatcherInterface \$eventDispatcher,
        private RequestStack \$requestStack,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            // Override the built-in include function with higher priority
            new TwigFunction(\x27include\x27, [\$this, \x27includeWithEvent\x27], [
                \x27needs_environment\x27 => true,
                \x27needs_context\x27     => true,
                \x27is_safe\x27           => [\x27html\x27],
            ]),
        ];
    }

    /**
     * Override the built-in include() twig function with event dispatching.
     *
     * @param mixed[]         \$context
     * @param string|string[] \$template
     * @param mixed[]         \$variables
     */
    public function includeWithEvent(Environment \$env, array \$context, \$template, array \$variables = [], bool \$withContext = true, bool \$ignoreMissing = false, bool \$sandboxed = false): string
    {
        if (\$withContext) {
            \$variables = array_merge(\$context, \$variables);
        }

        // Handle array of templates (try each one)
        if (is_array(\$template)) {
            \$templates = [];
            foreach (\$template as \$templateName) {
                \$event       = \$this->dispatchCustomTemplateEvent((string) \$templateName, \$variables);
                \$templates[] = \$event->getTemplate();
            }

            // Use Twig\x27s original include for array handling
            return CoreExtension::include(\$env, \$context, \$templates, \$event->getVars(), \$withContext, \$ignoreMissing, \$sandboxed);
        }

        // Handle single template
        \$event = \$this->dispatchCustomTemplateEvent((string) \$template, \$variables);

        // Use Twig\x27s original include functionality
        return CoreExtension::include(\$env, \$context, \$event->getTemplate(), \$event->getVars(), \$withContext, \$ignoreMissing, \$sandboxed);
    }

    public function getName(): string
    {
        return \x27mautic_override_include\x27;
    }

    public function getPriority(): int
    {
        return 100; // High priority to ensure our extension overrides the core include function
    }

    /**
     * @param mixed[] \$variables
     */
    private function dispatchCustomTemplateEvent(string \$template, array \$variables): CustomTemplateEvent
    {
        return \$this->eventDispatcher->dispatch(
            new CustomTemplateEvent(\$this->requestStack->getCurrentRequest(), \$template, \$variables),
            CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE
        );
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
        return "@bundles/CoreBundle/Twig/Extension/OverrideIncludeExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/OverrideIncludeExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/OverrideIncludeExtension.php");
    }
}
