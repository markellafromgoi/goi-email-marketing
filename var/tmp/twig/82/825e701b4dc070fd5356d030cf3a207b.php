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

/* @bundles/CoreBundle/Event/MenuEvent.php */
class __TwigTemplate_d27a035374e3708f67159282a2f72fc2 extends Template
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

namespace Mautic\\CoreBundle\\Event;

use Mautic\\CoreBundle\\Menu\\MenuHelper;
use Symfony\\Contracts\\EventDispatcher\\Event;

class MenuEvent extends Event
{
    /**
     * @var array
     */
    protected \$menuItems = [\x27children\x27 => []];

    /**
     * @param string \$type
     */
    public function __construct(
        protected MenuHelper \$helper,
        protected \$type = \x27main\x27,
    ) {
    }

    public function setMenuItems(array \$menuItems): void
    {
        \$this->menuItems = \$menuItems;
    }

    /**
     * Add items to the menu.
     */
    public function addMenuItems(array \$menuItems): void
    {
        \$defaultPriority = \$menuItems[\x27priority\x27] ?? 9999;
        \$items           = \$menuItems[\x27items\x27] ?? \$menuItems;

        \$isRoot = isset(\$items[\x27name\x27]) && (\x27root\x27 == \$items[\x27name\x27] || \$items[\x27name\x27] == \$items[\x27name\x27]);
        if (!\$isRoot) {
            \$this->helper->createMenuStructure(\$items, 0, \$defaultPriority, \$this->type);

            \$this->menuItems[\x27children\x27] = array_merge_recursive(\$this->menuItems[\x27children\x27], \$items);
        } else {
            // make sure the root does not override the children
            if (isset(\$this->menuItems[\x27children\x27])) {
                if (isset(\$items[\x27children\x27])) {
                    \$items[\x27children\x27] = array_merge_recursive(\$this->menuItems[\x27children\x27], \$items[\x27children\x27]);
                } else {
                    \$items[\x27children\x27] = \$this->menuItems[\x27children\x27];
                }
            }
            \$this->menuItems = \$items;
        }
    }

    /**
     * Return the menu items.
     *
     * @return array
     */
    public function getMenuItems()
    {
        \$this->helper->placeOrphans(\$this->menuItems[\x27children\x27], true, 1, \$this->type);
        \$this->helper->sortByPriority(\$this->menuItems[\x27children\x27]);
        \$this->helper->resetOrphans(\$this->type);

        return \$this->menuItems;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return \$this->type;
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
        return "@bundles/CoreBundle/Event/MenuEvent.php";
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
        return new Source("", "@bundles/CoreBundle/Event/MenuEvent.php", "/var/www/html/mautic/app/bundles/CoreBundle/Event/MenuEvent.php");
    }
}
