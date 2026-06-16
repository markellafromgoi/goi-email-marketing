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

/* @bundles/CoreBundle/Twig/Extension/ContentExtension.php */
class __TwigTemplate_d5278acc6a76e2392b396ca8a632fa3b extends Template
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

use Mautic\\CoreBundle\\Twig\\Helper\\ContentHelper;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class ContentExtension extends AbstractExtension
{
    public function __construct(
        protected ContentHelper \$contentHelper,
    ) {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27customContent\x27, [\$this, \x27getCustomContent\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27showScriptTags\x27, [\$this, \x27showScriptTags\x27], [\x27is_safe\x27 => [\x27all\x27]]),
            new TwigFunction(\x27getSortedEditorFonts\x27, [\$this, \x27sortEditorFonts\x27]),
        ];
    }

    /**
     * Dispatch an event to collect custom content.
     *
     * @param ?mixed              \$context  Context of the content requested for the viewName
     * @param array<string,mixed> \$vars     twig vars
     * @param ?string             \$viewName The main identifier for the content requested. Will be etracted from \$vars if get_defined
     */
    public function getCustomContent(\$context = null, array \$vars = [], ?string \$viewName = null): string
    {
        return \$this->contentHelper->getCustomContent(\$context, \$vars, \$viewName);
    }

    /**
     * Replaces HTML script tags with non HTML tags so the JS inside them won\x27t
     * execute and will be readable.
     */
    public function showScriptTags(string \$html): string
    {
        return \$this->contentHelper->showScriptTags(\$html);
    }

    /**
     * @param array<mixed> \$fonts
     *
     * @return array<mixed>
     */
    public function sortEditorFonts(array \$fonts): array
    {
        usort(\$fonts, static function (\$fontA, \$fontB): int {
            \$fontAName = \$fontA[\x27name\x27] ?? \x27\x27;
            \$fontBName = \$fontB[\x27name\x27] ?? \x27\x27;

            return strcasecmp(\$fontAName, \$fontBName);
        });

        return \$fonts;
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
        return "@bundles/CoreBundle/Twig/Extension/ContentExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/ContentExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/ContentExtension.php");
    }
}
