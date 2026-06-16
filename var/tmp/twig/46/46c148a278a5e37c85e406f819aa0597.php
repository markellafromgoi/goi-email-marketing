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

/* @bundles/CoreBundle/Twig/Helper/ContentHelper.php */
class __TwigTemplate_9b7132439d550da435f802a4c8e85a71 extends Template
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

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomContentEvent;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Twig\\Environment;

final class ContentHelper
{
    public function __construct(
        private Environment \$twig,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * Dispatch an event to collect custom content.
     *
     * @param string|null          \$context  Context of the content requested for the viewName
     * @param array<string,string> \$vars     twig vars
     * @param string|null          \$viewName The main identifier for the content requested. Will be etracted from \$vars if get_
     *defined
     */
    public function getCustomContent(\$context = null, array \$vars = [], \$viewName = null): string
    {
        if (null === \$viewName && isset(\$vars[\x27mauticTemplate\x27])) {
            \$viewName = \$vars[\x27mauticTemplate\x27];
        }

        /** @var CustomContentEvent \$event */
        \$event = \$this->dispatcher->dispatch(
            new CustomContentEvent(\$viewName, \$context, \$vars),
            CoreEvents::VIEW_INJECT_CUSTOM_CONTENT
        );

        \$content = \$event->getContent();

        if (\$templatProps = \$event->getTemplates()) {
            foreach (\$templatProps as \$props) {
                \$content[] = \$this->twig->render(\$props[\x27template\x27], array_merge(\$vars, \$props[\x27vars\x27]));
            }
        }

        return implode(\"\\n\\n\", \$content);
    }

    /**
     * Replaces HTML script tags with non HTML tags so the JS inside them won\x27t execute and will be readable.
     *
     * @param string \$html
     */
    public function showScriptTags(\$html): string
    {
        \$tagsToShow = [\x27script\x27, \x27style\x27];

        foreach (\$tagsToShow as \$tag) {
            \$html = preg_replace(\x27/<\x27.\$tag.\x27(.*?)>(.*?)<\\/\x27.\$tag.\x27>/s\x27, \x27[\x27.\$tag.\x27\$1]\$2[/\x27.\$tag.\x27]\x27, \$html);
        }

        return \$html;
    }

    public function getName(): string
    {
        return \x27content\x27;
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
        return "@bundles/CoreBundle/Twig/Helper/ContentHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/ContentHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/ContentHelper.php");
    }
}
