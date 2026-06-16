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

/* @bundles/CampaignBundle/EventCollector/Builder/ConnectionBuilder.php */
class __TwigTemplate_667366417c32da281e55615d61ba0aa3 extends Template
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

namespace Mautic\\CampaignBundle\\EventCollector\\Builder;

use Mautic\\CampaignBundle\\Entity\\Event;

class ConnectionBuilder
{
    private static array \$eventTypes = [];

    private static array \$connectionRestrictions = [\x27anchor\x27 => []];

    /**
     * Used by JS/JsPlumb to restrict how events can be associated to each other in the UI.
     *
     * @return array
     */
    public static function buildRestrictionsArray(array \$events)
    {
        // Reset restrictions
        self::\$connectionRestrictions = [\x27anchor\x27 => []];

        // Build the restrictions
        self::\$eventTypes = array_fill_keys(array_keys(\$events), []);
        foreach (\$events as \$eventType => \$typeEvents) {
            foreach (\$typeEvents as \$key => \$event) {
                self::addTypeConnection(\$eventType, \$key, \$event);
            }
        }

        return self::\$connectionRestrictions;
    }

    /**
     * @param string \$eventType
     * @param string \$key
     */
    private static function addTypeConnection(\$eventType, \$key, array \$event): void
    {
        if (!isset(self::\$connectionRestrictions[\$key])) {
            self::\$connectionRestrictions[\$key] = [
                \x27source\x27 => self::\$eventTypes,
                \x27target\x27 => self::\$eventTypes,
            ];
        }

        if (!isset(self::\$connectionRestrictions[\$key])) {
            self::\$connectionRestrictions[\x27anchor\x27][\$key] = [];
        }

        if (isset(\$event[\x27connectionRestrictions\x27])) {
            foreach (\$event[\x27connectionRestrictions\x27] as \$restrictionType => \$restrictions) {
                self::addRestriction(\$key, \$restrictionType, \$restrictions);
            }
        }

        self::addDeprecatedAnchorRestrictions(\$eventType, \$key, \$event);
    }

    /**
     * @param string \$key
     * @param string \$restrictionType
     */
    private static function addRestriction(\$key, \$restrictionType, array \$restrictions): void
    {
        switch (\$restrictionType) {
            case \x27source\x27:
            case \x27target\x27:
                foreach (\$restrictions as \$groupType => \$groupRestrictions) {
                    self::\$connectionRestrictions[\$key][\$restrictionType][\$groupType] += \$groupRestrictions;
                }
                break;
            case \x27anchor\x27:
                foreach (\$restrictions as \$anchor) {
                    [\$group, \$anchor]                                               = explode(\x27.\x27, \$anchor);
                    self::\$connectionRestrictions[\$restrictionType][\$group][\$key][] = \$anchor;
                }

                break;
        }
    }

    /**
     * @deprecated 2.6.0 to be removed in 3.0; BC support
     *
     * @param string \$eventType
     * @param string \$key
     */
    private static function addDeprecatedAnchorRestrictions(\$eventType, \$key, array \$event): void
    {
        switch (\$eventType) {
            case Event::TYPE_DECISION:
                if (isset(\$event[\x27associatedActions\x27])) {
                    self::\$connectionRestrictions[\$key][\x27target\x27][\x27action\x27] += \$event[\x27associatedActions\x27];
                }
                break;
            case Event::TYPE_ACTION:
                if (isset(\$event[\x27associatedDecisions\x27])) {
                    self::\$connectionRestrictions[\$key][\x27source\x27][\x27decision\x27] += \$event[\x27associatedDecisions\x27];
                }
                break;
        }

        if (isset(\$event[\x27anchorRestrictions\x27])) {
            foreach (\$event[\x27anchorRestrictions\x27] as \$restriction) {
                [\$group, \$anchor]                                       = explode(\x27.\x27, \$restriction);
                self::\$connectionRestrictions[\x27anchor\x27][\$key][\$group][] = \$anchor;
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
        return "@bundles/CampaignBundle/EventCollector/Builder/ConnectionBuilder.php";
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
        return new Source("", "@bundles/CampaignBundle/EventCollector/Builder/ConnectionBuilder.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventCollector/Builder/ConnectionBuilder.php");
    }
}
