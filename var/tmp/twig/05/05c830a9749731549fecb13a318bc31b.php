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

/* @bundles/CoreBundle/Model/BuilderModelTrait.php */
class __TwigTemplate_171620645c3bbace15c33ea20912428f extends Template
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

namespace Mautic\\CoreBundle\\Model;

use Mautic\\CoreBundle\\Event\\BuilderEvent;

trait BuilderModelTrait
{
    /**
     * Get array of page builder tokens from bundles subscribed PageEvents::PAGE_ON_BUILD.
     *
     * @param array|string \$requestedComponents all | tokens | abTestWinnerCriteria
     *
     * @return array
     */
    public function getCommonBuilderComponents(\$requestedComponents, BuilderEvent \$event)
    {
        \$singleComponent = (!is_array(\$requestedComponents) && \x27all\x27 != \$requestedComponents);
        \$components      = [];

        if (!is_array(\$requestedComponents)) {
            \$requestedComponents = [\$requestedComponents];
        }
        foreach (\$requestedComponents as \$requested) {
            switch (\$requested) {
                case \x27tokens\x27:
                    \$components[\$requested] = \$event->getTokens();
                    break;
                case \x27abTestWinnerCriteria\x27:
                    \$components[\$requested] = \$event->getAbTestWinnerCriteria();
                    break;
                default:
                    \$components[\x27tokens\x27]               = \$event->getTokens();
                    \$components[\x27abTestWinnerCriteria\x27] = \$event->getAbTestWinnerCriteria();
                    break;
            }
        }

        return (\$singleComponent) ? \$components[\$requestedComponents[0]] : \$components;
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
        return "@bundles/CoreBundle/Model/BuilderModelTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Model/BuilderModelTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Model/BuilderModelTrait.php");
    }
}
