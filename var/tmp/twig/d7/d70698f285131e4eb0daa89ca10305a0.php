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

/* @bundles/StageBundle/Event/StageBuilderEvent.php */
class __TwigTemplate_84abe3a4921604aeb3e0222ba1656841 extends Template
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

namespace Mautic\\StageBundle\\Event;

use Symfony\\Component\\Process\\Exception\\InvalidArgumentException;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class StageBuilderEvent extends Event
{
    private array \$actions = [];

    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * Adds an action to the list of available .
     *
     * @param string \$key    - a unique identifier; it is recommended that it be namespaced i.e. lead.action
     * @param array  \$action - can contain the following keys:
     *                       \x27label\x27           => (required) what to display in the list
     *                       \x27description\x27     => (optional) short description of event
     *                       \x27template\x27        => (optional) template to use for the action\x27s HTML in the stage builder
     *                       i.e AcmeMyBundle:StageAction:theaction.html.twig
     *                       \x27formType\x27        => (optional) name of the form type SERVICE for the action; will use a default form with stage change only
     *                       \x27formTypeOptions\x27 => (optional) array of options to pass to formType
     *                       \x27callback\x27        => (optional) callback function that will be passed when the action is triggered; return true to
     *                       change the configured stages or false to ignore the action
     *                       The callback function can receive the following arguments by name (via ReflectionMethod::invokeArgs())
     *                       Mautic\\LeadBundle\\Entity\\Lead \$lead
     *                       \$eventDetails - variable sent from firing function to call back function
     *                       array \$action = array(
     *                       \x27id\x27 => int
     *                       \x27type\x27 => string
     *                       \x27name\x27 => string
     *                       \x27properties\x27 => array()
     *                       )
     *
     * @throws InvalidArgumentException
     */
    public function addAction(\$key, array \$action): void
    {
        if (array_key_exists(\$key, \$this->actions)) {
            throw new InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27group\x27, \x27label\x27],
            [\x27callback\x27],
            \$action
        );

        // translate the label and group
        \$action[\x27label\x27] = \$this->translator->trans(\$action[\x27label\x27]);
        \$action[\x27group\x27] = \$this->translator->trans(\$action[\x27group\x27]);

        \$this->actions[\$key] = \$action;
    }

    /**
     * Get actions.
     *
     * @return array
     */
    public function getActions()
    {
        uasort(\$this->actions, fn (\$a, \$b): int => strnatcasecmp(
            \$a[\x27label\x27], \$b[\x27label\x27]));

        return \$this->actions;
    }

    /**
     * Gets a list of actions supported by the choice form field.
     */
    public function getActionList(): array
    {
        \$list    = [];
        \$actions = \$this->getActions();
        foreach (\$actions as \$k => \$a) {
            \$list[\$k] = \$a[\x27label\x27];
        }

        return \$list;
    }

    /**
     * @return mixed[]
     */
    public function getActionChoices(): array
    {
        \$choices = [];
        \$this->getActions();
        foreach (\$this->actions as \$k => \$c) {
            \$choices[\$c[\x27group\x27]][\$k] = \$c[\x27label\x27];
        }

        return \$choices;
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
        return "@bundles/StageBundle/Event/StageBuilderEvent.php";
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
        return new Source("", "@bundles/StageBundle/Event/StageBuilderEvent.php", "/var/www/html/mautic/app/bundles/StageBundle/Event/StageBuilderEvent.php");
    }
}
