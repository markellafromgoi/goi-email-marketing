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

/* @bundles/CoreBundle/Twig/Helper/MenuHelper.php */
class __TwigTemplate_91b7113068b4dd39ec87da3016e2187a extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Knp\\Menu\\ItemInterface;
use Knp\\Menu\\Matcher\\MatcherInterface;
use Knp\\Menu\\Twig\\Helper as KnpHelper;

/**
 * final class MenuHelper.
 */
final class MenuHelper
{
    public function __construct(
        private KnpHelper \$helper,
    ) {
    }

    public function getName(): string
    {
        return \x27menu\x27;
    }

    /**
     * Parses attributes for the menu view.
     *
     * @param array<string, mixed> \$attributes
     * @param array<string, mixed> \$overrides
     */
    public function parseAttributes(\$attributes, \$overrides = []): string
    {
        if (!is_array(\$attributes)) {
            \$attributes = [];
        }

        \$attributes = array_merge(\$attributes, \$overrides);

        \$string = \x27\x27;
        foreach (\$attributes as \$name => \$value) {
            \$name  = trim(\$name);
            \$value = trim(\$value);
            if (\$name == \$value) {
                \$string .= \" \$name\";
            } else {
                \$string .= \" \$name=\\\"\$value\\\"\";
            }
        }

        return \$string;
    }

    /**
     * Concats the appropriate classes for menu links.
     *
     * @param array<string, mixed> \$options
     */
    public function buildClasses(ItemInterface &\$item, MatcherInterface &\$matcher, \$options): void
    {
        \$isAncestor = \$matcher->isAncestor(\$item, \$options[\x27matchingDepth\x27]);
        \$isCurrent  = \$matcher->isCurrent(\$item);

        \$class   = \$item->getAttribute(\x27class\x27);
        \$classes = (\$class) ? \" {\$class}\" : \x27\x27;
        \$classes .= (\$isCurrent) ? \" {\$options[\x27currentClass\x27]}\" : \x27\x27;
        \$classes .= (\$isAncestor) ? \" {\$options[\x27ancestorClass\x27]}\" : \x27\x27;
        \$classes .= (\$isAncestor && \$this->invisibleChildSelected(\$item, \$matcher)) ? \" {\$options[\x27currentClass\x27]}\" : \x27\x27;
        \$classes .= (\$item->actsLikeFirst()) ? \" {\$options[\x27firstClass\x27]}\" : \x27\x27;
        \$classes .= (\$item->actsLikeLast()) ? \" {\$options[\x27lastClass\x27]}\" : \x27\x27;
        \$item->setAttribute(\x27class\x27, trim(\$classes));
    }

    /**
     * @param ItemInterface \$menu
     */
    public function invisibleChildSelected(\$menu, MatcherInterface \$matcher): bool
    {
        /** @var ItemInterface \$item */
        foreach (\$menu as \$item) {
            if (\$matcher->isCurrent(\$item)) {
                return (\$item->isDisplayed()) ? false : true;
            }
        }

        return false;
    }

    /**
     * Retrieves an item following a path in the tree.
     *
     * @param ItemInterface|string \$menu
     * @param array<int, string>   \$path
     * @param array<string, mixed> \$options
     */
    public function get(\$menu, array \$path = [], array \$options = []): ItemInterface
    {
        return \$this->helper->get(\$menu, \$path, \$options);
    }

    /**
     * Renders a menu with the specified renderer.
     *
     * @param ItemInterface|string|array<ItemInterface|string> \$menu
     * @param array<string, mixed>                             \$options
     * @param string                                           \$renderer
     */
    public function render(\$menu, array \$options = [], \$renderer = null): string
    {
        if (null === \$renderer) {
            \$renderer = \$menu;
        }
        \$options[\x27menu\x27] = \$menu;

        return \$this->helper->render(\$menu, \$options, \$renderer);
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
        return "@bundles/CoreBundle/Twig/Helper/MenuHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/MenuHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/MenuHelper.php");
    }
}
