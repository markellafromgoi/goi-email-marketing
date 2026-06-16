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

/* @bundles/CoreBundle/Controller/JsController.php */
class __TwigTemplate_9720f42873a4eb735bd2e8569d2dbb48 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\BuildJsEvent;
use Symfony\\Component\\DependencyInjection\\Attribute\\Autowire;
use Symfony\\Component\\HttpFoundation\\Response;

class JsController extends CommonController
{
    public function indexAction(
        #[Autowire(param: \x27kernel.debug\x27)]
        bool \$kernelDebug,
    ): Response {
        // Don\x27t store a visitor with this request
        defined(\x27MAUTIC_NON_TRACKABLE_REQUEST\x27) || define(\x27MAUTIC_NON_TRACKABLE_REQUEST\x27, 1);

        \$dispatcher = \$this->dispatcher;
        \$event      = new BuildJsEvent(\$this->getJsHeader(), \$kernelDebug);

        if (\$dispatcher->hasListeners(CoreEvents::BUILD_MAUTIC_JS)) {
            \$dispatcher->dispatch(\$event, CoreEvents::BUILD_MAUTIC_JS);
        }

        return new Response(\$event->getJs(), 200, [\x27Content-Type\x27 => \x27application/javascript\x27]);
    }

    /**
     * Build a JS header for the Mautic embedded JS.
     */
    protected function getJsHeader(): string
    {
        \$year = date(\x27Y\x27);

        return <<<JS
/**
 * @package     MauticJS
 * @copyright   {\$year} Mautic Contributors. All rights reserved.
 * @author      Mautic
 * @link        http://mautic.org
 * @license     GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 */
JS;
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
        return "@bundles/CoreBundle/Controller/JsController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/JsController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/JsController.php");
    }
}
