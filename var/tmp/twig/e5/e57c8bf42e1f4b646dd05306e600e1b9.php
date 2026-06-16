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

/* @bundles/CoreBundle/Menu/MenuRenderer.php */
class __TwigTemplate_e0932fbd40901378c59a51a727c0acb1 extends Template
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

use Knp\\Menu\\ItemInterface;
use Knp\\Menu\\Matcher\\MatcherInterface;
use Knp\\Menu\\Renderer\\RendererInterface;
use Twig\\Environment;

class MenuRenderer implements RendererInterface
{
    private array \$defaultOptions;

    public function __construct(
        private MatcherInterface \$matcher,
        private Environment \$twig,
        array \$defaultOptions = [],
    ) {
        \$this->defaultOptions = array_merge(
            [
                \x27depth\x27             => null,
                \x27matchingDepth\x27     => null,
                \x27currentAsLink\x27     => true,
                \x27currentClass\x27      => \x27active\x27,
                \x27ancestorClass\x27     => \x27open\x27,
                \x27firstClass\x27        => \x27first\x27,
                \x27lastClass\x27         => \x27last\x27,
                \x27itemAttributes\x27    => [],
                \x27template\x27          => \x27@MauticCore/Menu/main.html.twig\x27,
                \x27compressed\x27        => false,
                \x27allow_safe_labels\x27 => false,
                \x27clear_matcher\x27     => true,
            ],
            \$defaultOptions
        );
    }

    /**
     * Renders menu.
     */
    public function render(ItemInterface \$item, array \$options = []): string
    {
        \$options = array_merge(\$this->defaultOptions, \$options);

        if (\$options[\x27clear_matcher\x27]) {
            \$this->matcher->clear();
        }

        // render html
        \$html = \$this->twig->render(\$options[\x27template\x27], [
            \x27item\x27    => \$item,
            \x27options\x27 => \$options,
            \x27matcher\x27 => \$this->matcher,
        ]);

        return \$html;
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
        return "@bundles/CoreBundle/Menu/MenuRenderer.php";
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
        return new Source("", "@bundles/CoreBundle/Menu/MenuRenderer.php", "/var/www/html/mautic/app/bundles/CoreBundle/Menu/MenuRenderer.php");
    }
}
