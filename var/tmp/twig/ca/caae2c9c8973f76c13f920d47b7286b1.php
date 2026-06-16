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

/* @bundles/CampaignBundle/Event/CampaignBuilderEvent.php */
class __TwigTemplate_086a5e08090fa8ceefbadfbb85aa0858 extends Template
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

namespace Mautic\\CampaignBundle\\Event;

use Mautic\\CampaignBundle\\Event\\Exception\\KeyAlreadyRegisteredException;
use Mautic\\CoreBundle\\Event\\ComponentValidationTrait;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CampaignBuilderEvent extends Event
{
    use ComponentValidationTrait;

    private array \$decisions = [];

    private array \$conditions = [];

    private array \$actions = [];

    /**
     * Holds info if some property has been already sorted or not.
     */
    private array \$sortCache = [];

    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * Add an lead decision to the list of available .
     *
     * @param string \$key      a unique identifier; it is recommended that it be namespaced i.e. lead.mytrigger
     * @param array  \$decision can contain the following keys:
     *                         \$decision = [
     *                         \x27label\x27                   => (required) what to display in the list
     *                         \x27eventName\x27               => (required) The event name to fire when this event is triggered.
     *                         \x27description\x27             => (optional) short description of event
     *                         \x27formType\x27                => (optional) name of the form type SERVICE for the action
     *                         \x27formTypeOptions\x27         => (optional) array of options to pass to the formType service
     *                         \x27formTheme\x27               => (optional) form theme
     *                         \x27connectionRestrictions\x27  => (optional) Array of events to restrict this event to. Implicit events
     *                         [
     *                         \x27anchor\x27 => [], // array of anchors this event should _not_ be allowed to connect to in the format of eventType.anchorName, e.g. decision.no
     *                         \x27source\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to connect into this event
     *                         \x27target\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to flow from this event
     *                         ]
     *                         ]
     */
    public function addDecision(\$key, array \$decision): void
    {
        if (array_key_exists(\$key, \$this->decisions)) {
            throw new KeyAlreadyRegisteredException(\"The key, \x27\$key\x27 is already used by another contact action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27label\x27, [\x27eventName\x27, \x27callback\x27]],
            \$decision,
            [\x27callback\x27]
        );

        \$decision[\x27label\x27]       = \$this->translator->trans(\$decision[\x27label\x27]);
        \$decision[\x27description\x27] = (isset(\$decision[\x27description\x27])) ? \$this->translator->trans(\$decision[\x27description\x27]) : \x27\x27;

        \$this->decisions[\$key] = \$decision;
    }

    /**
     * @return mixed
     */
    public function getDecisions()
    {
        return \$this->sort(\x27decisions\x27);
    }

    /**
     * Add an lead condition to the list of available conditions.
     *
     * @param string \$key   a unique identifier; it is recommended that it be namespaced i.e. lead.mytrigger
     * @param array  \$event can contain the following keys:
     *                      \$condition = [
     *                      \x27label\x27                   => (required) what to display in the list
     *                      \x27eventName\x27               => (required) The event name to fire when this event is triggered.
     *                      \x27description\x27             => (optional) short description of event
     *                      \x27formType\x27                => (optional) name of the form type SERVICE for the action
     *                      \x27formTypeOptions\x27         => (optional) array of options to pass to the formType service
     *                      \x27formTheme\x27               => (optional) form theme
     *                      \x27connectionRestrictions\x27  => (optional) Array of events to restrict this event to. Implicit events
     *                      [
     *                      \x27anchor\x27 => [], // array of anchors this event should _not_ be allowed to connect to in the format of eventType.anchorName, e.g. decision.no
     *                      \x27source\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to connect into this event
     *                      \x27target\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to flow from this event
     *                      ]
     *                      ]
     */
    public function addCondition(\$key, array \$event): void
    {
        if (array_key_exists(\$key, \$this->conditions)) {
            throw new KeyAlreadyRegisteredException(\"The key, \x27\$key\x27 is already used by another contact action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27label\x27, [\x27eventName\x27, \x27callback\x27]],
            \$event,
            [\x27callback\x27]
        );

        \$event[\x27label\x27]       = \$this->translator->trans(\$event[\x27label\x27]);
        \$event[\x27description\x27] = (isset(\$event[\x27description\x27])) ? \$this->translator->trans(\$event[\x27description\x27]) : \x27\x27;

        \$this->conditions[\$key] = \$event;
    }

    /**
     * Get lead conditions.
     *
     * @return array
     */
    public function getConditions()
    {
        return \$this->sort(\x27conditions\x27);
    }

    /**
     * Add an action to the list of available .
     *
     * @param string \$key    a unique identifier; it is recommended that it be namespaced i.e. lead.action
     * @param array  \$action can contain the following keys:
     *                       \$action = [
     *                       \x27label\x27               => (required) what to display in the list
     *                       \x27eventName\x27           => (required) The event to fire when this event is triggered.
     *                       \x27description\x27         => (optional) short description of event
     *                       \x27formType\x27            => (optional) name of the form type SERVICE for the action
     *                       \x27formTypeOptions\x27     => (optional) array of options to pass to the formType service
     *                       \x27formTheme\x27           => (optional) form theme
     *                       \x27timelineTemplate\x27    => (optional) custom template for the lead timeline
     *                       \x27connectionRestrictions\x27  => (optional) Array of events to restrict this event to. Implicit events
     *                       [
     *                       \x27anchor\x27 => [], // array of anchors this event should _not_ be allowed to connect to in the format of eventType.anchorName, e.g. decision.no
     *                       \x27source\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to connect into this event
     *                       \x27target\x27 => [\x27action\x27 => [], \x27decision\x27 => [], \x27condition\x27 => []], // array of event keys allowed to flow from this event
     *                       ]
     *                       ]
     */
    public function addAction(\$key, array \$action): void
    {
        if (array_key_exists(\$key, \$this->actions)) {
            throw new KeyAlreadyRegisteredException(\"The key, \x27\$key\x27 is already used by another action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27label\x27, [\x27batchEventName\x27, \x27eventName\x27, \x27callback\x27]],
            \$action,
            [\x27callback\x27]
        );

        // translate the group
        \$action[\x27label\x27]       = \$this->translator->trans(\$action[\x27label\x27]);
        \$action[\x27description\x27] = (isset(\$action[\x27description\x27])) ? \$this->translator->trans(\$action[\x27description\x27]) : \x27\x27;

        \$this->actions[\$key] = \$action;
    }

    /**
     * Get actions.
     *
     * @return array
     */
    public function getActions()
    {
        return \$this->sort(\x27actions\x27);
    }

    /**
     * Sort internal actions, decisions and conditions arrays.
     *
     * @param string \$property name
     *
     * @return array
     */
    protected function sort(\$property)
    {
        if (empty(\$this->sortCache[\$property])) {
            uasort(
                \$this->{\$property},
                fn (\$a, \$b): int => strnatcasecmp(
                    \$a[\x27label\x27],
                    \$b[\x27label\x27]
                )
            );
            \$this->sortCache[\$property] = true;
        }

        return \$this->{\$property};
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
        return "@bundles/CampaignBundle/Event/CampaignBuilderEvent.php";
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
        return new Source("", "@bundles/CampaignBundle/Event/CampaignBuilderEvent.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Event/CampaignBuilderEvent.php");
    }
}
