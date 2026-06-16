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

/* @bundles/CoreBundle/Menu/MenuHelper.php */
class __TwigTemplate_65103edfa6cc1a0d3392f0ae286b693b extends Template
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

namespace Mautic\\CoreBundle\\Menu;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class MenuHelper
{
    /**
     * Stores items that are assigned to another parent outside it\x27s bundle.
     */
    private array \$orphans = [];

    public function __construct(
        protected CorePermissions \$security,
        protected RequestStack \$requestStack,
        private CoreParametersHelper \$coreParametersHelper,
        protected IntegrationHelper \$integrationHelper,
    ) {
    }

    /**
     * Converts menu config into something KNP menus expects.
     *
     * @param int    \$depth
     * @param int    \$defaultPriority
     * @param string \$type
     */
    public function createMenuStructure(&\$items, \$depth = 0, \$defaultPriority = 9999, \$type = \x27main\x27): void
    {
        foreach (\$items as \$k => &\$i) {
            if (!is_array(\$i) || empty(\$i)) {
                continue;
            }

            // Remove the item if the checks fail
            if (false === \$this->handleChecks(\$i)) {
                unset(\$items[\$k]);
                continue;
            }

            // Set ID to route name
            if (!isset(\$i[\x27id\x27])) {
                if (!empty(\$i[\x27route\x27])) {
                    \$i[\x27id\x27] = \$i[\x27route\x27];
                } else {
                    \$i[\x27id\x27] = \x27menu-item-\x27.uniqid();
                }
            }

            // Set link attributes
            if (!isset(\$i[\x27linkAttributes\x27])) {
                \$i[\x27linkAttributes\x27] = [
                    \x27data-menu-link\x27 => \$i[\x27id\x27],
                    \x27id\x27             => \$i[\x27id\x27],
                ];
            } elseif (!isset(\$i[\x27linkAttributes\x27][\x27id\x27])) {
                \$i[\x27linkAttributes\x27][\x27id\x27]             = \$i[\x27id\x27];
                \$i[\x27linkAttributes\x27][\x27data-menu-link\x27] = \$i[\x27id\x27];
            } elseif (!isset(\$i[\x27linkAttributes\x27][\x27data-menu-link\x27])) {
                \$i[\x27linkAttributes\x27][\x27data-menu-link\x27] = \$i[\x27id\x27];
            }

            \$i[\x27extras\x27]          = [];
            \$i[\x27extras\x27][\x27depth\x27] = \$depth;

            // Note a divider
            if (!empty(\$i[\x27divider\x27])) {
                \$i[\x27extras\x27][\x27divider\x27] = true;
            }

            // Note a header
            if (!empty(\$i[\x27header\x27])) {
                \$i[\x27extras\x27][\x27header\x27] = \$i[\x27header\x27];
            }

            // Set the icon class for the menu item
            if (!empty(\$i[\x27iconClass\x27])) {
                \$i[\x27extras\x27][\x27iconClass\x27] = \$i[\x27iconClass\x27];
            }

            // Set the actual route name so that it\x27s available to the menu template
            if (isset(\$i[\x27route\x27])) {
                \$i[\x27extras\x27][\x27routeName\x27] = \$i[\x27route\x27];
            }

            // Repeat for sub items
            if (isset(\$i[\x27children\x27])) {
                \$this->createMenuStructure(\$i[\x27children\x27], \$depth + 1, \$defaultPriority);
            }

            // Determine if this item needs to be listed in a bundle outside it\x27s own
            if (isset(\$i[\x27parent\x27])) {
                if (!isset(\$this->orphans[\$type])) {
                    \$this->orphans[\$type] = [];
                }

                if (!isset(\$this->orphans[\$type][\$i[\x27parent\x27]])) {
                    \$this->orphans[\$type][\$i[\x27parent\x27]] = [];
                }

                \$this->orphans[\$type][\$i[\x27parent\x27]][\$k] = \$i;

                unset(\$items[\$k]);

            // Don\x27t set a default priority here as it\x27ll assume that of it\x27s parent
            } elseif (!isset(\$i[\x27priority\x27])) {
                // Ensure a priority for non-orphans
                \$i[\x27priority\x27] = \$defaultPriority;
            }
        }
    }

    /**
     * Get and reset orphaned menu items.
     *
     * @param string \$type
     *
     * @return mixed
     */
    public function resetOrphans(\$type = \x27main\x27)
    {
        \$orphans              = \$this->orphans[\$type] ?? [];
        \$this->orphans[\$type] = [];

        return \$orphans;
    }

    /**
     * Give orphaned menu items a home.
     *
     * @param bool \$appendOrphans
     * @param int  \$depth
     */
    public function placeOrphans(array &\$menuItems, \$appendOrphans = false, \$depth = 1, \$type = \x27main\x27): void
    {
        foreach (\$menuItems as \$key => &\$items) {
            if (isset(\$this->orphans[\$type]) && isset(\$this->orphans[\$type][\$key])) {
                \$priority = \$items[\x27priority\x27] ?? 9999;
                foreach (\$this->orphans[\$type][\$key] as &\$orphan) {
                    if (!isset(\$orphan[\x27extras\x27])) {
                        \$orphan[\x27extras\x27] = [];
                    }
                    \$orphan[\x27extras\x27][\x27depth\x27] = \$depth;
                    if (!isset(\$orphan[\x27priority\x27])) {
                        \$orphan[\x27priority\x27] = \$priority;
                    }
                }

                \$items[\x27children\x27] =
                    (!isset(\$items[\x27children\x27]))
                    ?
                    \$this->orphans[\$type][\$key]
                    :
                    array_merge(\$items[\x27children\x27], \$this->orphans[\$type][\$key]);
                unset(\$this->orphans[\$type][\$key]);
            } elseif (isset(\$items[\x27children\x27])) {
                foreach (\$items[\x27children\x27] as \$subItems) {
                    \$this->placeOrphans(\$subItems, false, \$depth + 1, \$type);
                }
            }
        }

        // Append orphans that couldn\x27t find a home
        if (\$appendOrphans && !empty(\$this->orphans[\$type])) {
            \$menuItems            = array_merge(\$menuItems, \$this->orphans[\$type]);
            \$this->orphans[\$type] = [];
        }
    }

    /**
     * Sort menu items by priority.
     */
    public function sortByPriority(&\$menuItems, \$defaultPriority = 9999): void
    {
        foreach (\$menuItems as &\$items) {
            \$parentPriority = \$items[\x27priority\x27] ?? \$defaultPriority;
            if (isset(\$items[\x27children\x27])) {
                \$this->sortByPriority(\$items[\x27children\x27], \$parentPriority);
            }
        }

        uasort(
            \$menuItems,
            function (\$a, \$b) use (\$defaultPriority): int {
                \$ap = (isset(\$a[\x27priority\x27]) ? (int) \$a[\x27priority\x27] : \$defaultPriority);
                \$bp = (isset(\$b[\x27priority\x27]) ? (int) \$b[\x27priority\x27] : \$defaultPriority);

                return \$bp <=> \$ap;
            }
        );
    }

    /**
     * @return mixed
     */
    protected function getParameter(\$name)
    {
        return \$this->coreParametersHelper->get(\$name, false);
    }

    /**
     * @param string \$integrationName
     */
    protected function handleIntegrationChecks(\$integrationName, array \$config): bool
    {
        \$integration = \$this->integrationHelper->getIntegrationObject(\$integrationName);

        if (!\$integration) {
            return false;
        }

        \$settings = \$integration->getIntegrationSettings();

        \$passChecks = true;

        foreach (\$config as \$key => \$value) {
            switch (\$key) {
                case \x27enabled\x27:
                    \$passChecks = \$settings->getIsPublished() == \$value;
                    break;
                case \x27features\x27:
                    \$supportedFeatures = \$settings->getSupportedFeatures();

                    foreach (\$value as \$featureName) {
                        if (!in_array(\$featureName, \$supportedFeatures)) {
                            \$passChecks = false;
                            break;
                        }
                    }
                    break;
            }
        }

        return \$passChecks;
    }

    /**
     * @param string \$name
     * @param mixed  \$value
     */
    protected function handleParametersChecks(\$name, \$value): bool
    {
        return \$this->getParameter(\$name) == \$value;
    }

    /**
     * @param string \$name
     * @param mixed  \$value
     */
    protected function handleRequestChecks(\$name, \$value): bool
    {
        return \$this->requestStack->getCurrentRequest()->get(\$name) == \$value;
    }

    /**
     * @return bool
     */
    protected function handleAccessCheck(\$accessLevel)
    {
        return match (\$accessLevel) {
            \x27admin\x27 => \$this->security->isAdmin(),
            default => \$this->security->isGranted(\$accessLevel, \x27MATCH_ONE\x27),
        };
    }

    /**
     * Handle access check and other checks for menu items.
     *
     * @return bool Returns false if the item fails the access check or any other checks
     */
    protected function handleChecks(array \$menuItem): bool
    {
        if (isset(\$menuItem[\x27access\x27]) && false === \$this->handleAccessCheck(\$menuItem[\x27access\x27])) {
            return false;
        }

        if (isset(\$menuItem[\x27checks\x27]) && is_array(\$menuItem[\x27checks\x27])) {
            foreach (\$menuItem[\x27checks\x27] as \$checkGroup => \$checkConfig) {
                \$checkMethod = \x27handle\x27.ucfirst(\$checkGroup).\x27Checks\x27;

                if (!method_exists(\$this, \$checkMethod)) {
                    continue;
                }

                foreach (\$checkConfig as \$name => \$value) {
                    if (false === \$this->\$checkMethod(\$name, \$value)) {
                        return false;
                    }
                }
            }
        }

        return true;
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
        return "@bundles/CoreBundle/Menu/MenuHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Menu/MenuHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Menu/MenuHelper.php");
    }
}
