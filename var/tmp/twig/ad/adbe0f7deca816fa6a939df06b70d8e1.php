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

/* @bundles/PointBundle/Event/TriggerBuilderEvent.php */
class __TwigTemplate_961507b5d3196e5b404cf34b84ed301f extends Template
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

namespace Mautic\\PointBundle\\Event;

use Symfony\\Component\\Process\\Exception\\InvalidArgumentException;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class TriggerBuilderEvent extends Event
{
    private array \$events = [];

    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * Adds an action to the list of available .
     *
     * @param string \$key   - a unique identifier; it is recommended that it be namespaced i.e. lead.action
     * @param array  \$event - can contain the following keys:
     *                      \x27label\x27           => (required) what to display in the list
     *                      \x27description\x27     => (optional) short description of event
     *                      \x27template\x27        => (optional) template to use for the action\x27s HTML in the point builder
     *                      i.e AcmeMyBundle:PointAction:theaction.html.twig
     *                      \x27formType\x27        => (optional) name of the form type SERVICE for the action
     *                      \x27formTypeOptions\x27 => (optional) array of options to pass to formType
     *                      \x27callback\x27        => (required) callback function that will be passed when the action is triggered
     *                      The callback function can receive the following arguments by name (via ReflectionMethod::invokeArgs())
     *                      Mautic\\PointBundle\\Entity\\TriggerEvent  \$event
     *                      Mautic\\LeadBundle\\Entity\\Lead           \$lead
     *
     * @throws InvalidArgumentException
     */
    public function addEvent(\$key, array \$event): void
    {
        if (array_key_exists(\$key, \$this->events)) {
            throw new InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27group\x27, \x27label\x27],
            [\x27callback\x27],
            \$event
        );

        // Support for old way with callback and new event based system
        // Could be removed after all events will be refactored to events. The key \x27eventName\x27 will be mandatory and \x27callback\x27 will be removed.
        if (!array_key_exists(\x27callback\x27, \$event) && !array_key_exists(\x27eventName\x27, \$event)) {
            throw new InvalidArgumentException(\"One of the \x27callback\x27 or \x27eventName\x27 has to be provided. Use \x27eventName\x27 for new code\");
        }

        \$event[\x27label\x27]       = \$this->translator->trans(\$event[\x27label\x27]);
        \$event[\x27group\x27]       = \$this->translator->trans(\$event[\x27group\x27]);
        \$event[\x27description\x27] = (isset(\$event[\x27description\x27])) ? \$this->translator->trans(\$event[\x27description\x27]) : \x27\x27;

        \$this->events[\$key] = \$event;
    }

    /**
     * @return array
     */
    public function getEvents()
    {
        uasort(\$this->events, fn (\$a, \$b): int => strnatcasecmp(
            \$a[\x27label\x27], \$b[\x27label\x27]));

        return \$this->events;
    }

    /**
     * @throws InvalidArgumentException
     */
    private function verifyComponent(array \$keys, array \$methods, array \$component): void
    {
        foreach (\$keys as \$k) {
            if (!array_key_exists(\$k, \$component)) {
                throw new InvalidArgumentException(\"The key, \x27\$k\x27 is missing.\");
            }
        }

        foreach (\$methods as \$m) {
            if (isset(\$component[\$m]) && !is_callable(\$component[\$m], true)) {
                throw new InvalidArgumentException(\$component[\$m].\x27 is not callable.  Please ensure that it exists and that it is a fully qualified namespace.\x27);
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
        return "@bundles/PointBundle/Event/TriggerBuilderEvent.php";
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
        return new Source("", "@bundles/PointBundle/Event/TriggerBuilderEvent.php", "/var/www/html/mautic/app/bundles/PointBundle/Event/TriggerBuilderEvent.php");
    }
}
