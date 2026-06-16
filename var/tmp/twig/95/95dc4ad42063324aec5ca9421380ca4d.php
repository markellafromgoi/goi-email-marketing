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

/* @bundles/CoreBundle/Twig/Extension/MenuExtension.php */
class __TwigTemplate_ffa818cd5758bb37a03d75854db458cb extends Template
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

use Knp\\Menu\\ItemInterface;
use Knp\\Menu\\Matcher\\MatcherInterface;
use Mautic\\CoreBundle\\Twig\\Helper\\MenuHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class MenuExtension extends AbstractExtension
{
    public function __construct(
        protected MenuHelper \$menuHelper,
    ) {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27menuRender\x27, [\$this, \x27menuRender\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27parseMenuAttributes\x27, [\$this, \x27parseMenuAttributes\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27buildMenuClasses\x27, [\$this, \x27buildMenuClasses\x27], [\x27is_safe\x27 => [\x27all\x27]]),
        ];
    }

    /**
     * Renders a menu with the specified renderer.
     *
     * @param ItemInterface|string|array<mixed> \$menu
     * @param array<mixed>                      \$options
     */
    public function menuRender(\$menu, array \$options = [], ?string \$renderer = null): string
    {
        return \$this->menuHelper->render(\$menu, \$options, \$renderer);
    }

    /**
     * Parses attributes for the menu view.
     *
     * @param array<string,string> \$attributes
     * @param array<string,string> \$overrides
     */
    public function parseMenuAttributes(array \$attributes, array \$overrides = []): string
    {
        return \$this->menuHelper->parseAttributes(\$attributes, \$overrides);
    }

    /**
     * Concats the appropriate classes for menu links.
     *
     * @param array<string,string> \$options
     *
     * @return array<mixed>
     */
    public function buildMenuClasses(ItemInterface \$item, ?MatcherInterface \$matcher, array \$options, ?string \$extraClasses): array
    {
        \$isAncestor = null !== \$matcher && \$matcher->isAncestor(\$item, (int) \$options[\x27matchingDepth\x27]);
        \$isCurrent  = null !== \$matcher && \$matcher->isCurrent(\$item);

        \$class = \$item->getAttribute(\x27class\x27);

        \$classes      = \x27\x27;
        \$classesArray = [];

        \$classes .= (\$class) ? \" {\$class}\" : \x27\x27;
        \$classes .= (\$extraClasses) ? \" {\$extraClasses}\" : \x27\x27;
        \$classes .= (\$isCurrent) ? \" {\$options[\x27currentClass\x27]}\" : \x27\x27;
        \$classes .= (\$isAncestor) ? \" {\$options[\x27ancestorClass\x27]}\" : \x27\x27;
        \$classes .= (\$isAncestor && \$this->menuHelper->invisibleChildSelected(\$item, \$matcher)) ? \" {\$options[\x27currentClass\x27]}\" : \x27\x27;
        \$classes .= (\$item->actsLikeFirst() && isset(\$options[\x27firstClass\x27])) ? \" {\$options[\x27firstClass\x27]}\" : \x27\x27;
        \$classes .= (\$item->actsLikeLast() && isset(\$options[\x27lastClass\x27])) ? \" {\$options[\x27lastClass\x27]}\" : \x27\x27;

        if (\x27\x27 !== \$classes) {
            \$classesArray = [\x27class\x27 => trim(\$classes)];
        }

        return \$classesArray;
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
        return "@bundles/CoreBundle/Twig/Extension/MenuExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/MenuExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/MenuExtension.php");
    }
}
