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

/* @bundles/CoreBundle/Controller/Api/StatsApiController.php */
class __TwigTemplate_e060b96d0441a3a9ede1a6a274e6e3c5 extends Template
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

namespace Mautic\\CoreBundle\\Controller\\Api;

use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\StatsEvent;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Symfony\\Component\\HttpFoundation\\Request;

/**
 * @extends CommonApiController<object>
 */
class StatsApiController extends CommonApiController
{
    /**
     * Lists stats for a database table.
     *
     * @param string \$table
     * @param string \$itemsName
     * @param array  \$order
     * @param array  \$where
     *
     * @return \\Symfony\\Component\\HttpFoundation\\Response
     */
    public function listAction(Request \$request, UserHelper \$userHelper, \$table = null, \$itemsName = \x27stats\x27, \$order = [], \$where = [], \$start = 0, \$limit = 100)
    {
        \$response = [];
        \$where    = InputHelper::cleanArray(empty(\$where) ? \$request->query->all()[\x27where\x27] ?? [] : \$where);
        \$order    = InputHelper::cleanArray(empty(\$order) ? \$request->query->all()[\x27order\x27] ?? [] : \$order);
        \$start    = (int) \$request->query->get(\x27start\x27, \$start);
        \$limit    = (int) \$request->query->get(\x27limit\x27, \$limit);

        // Ensure internal flag is not spoofed
        \$this->sanitizeWhereClauseArrayFromRequest(\$where);

        try {
            \$event = new StatsEvent(\$table, \$start, \$limit, \$order, \$where, \$userHelper->getUser());
            \$this->dispatcher->dispatch(\$event, CoreEvents::LIST_STATS);

            // Return available tables if no result was set
            if (!\$event->hasResults()) {
                \$response[\x27availableTables\x27] = \$event->getTables();
                \$response[\x27tableColumns\x27]    = \$event->getTableColumns();
            } else {
                \$results              = \$event->getResults();
                \$response[\x27total\x27]    = \$results[\x27total\x27];
                \$response[\$itemsName] = \$results[\x27results\x27];
            }
        } catch (\\Exception \$e) {
            \$response[\x27errors\x27] = [
                [
                    \x27message\x27 => \$e->getMessage(),
                    \x27code\x27    => \$e->getCode(),
                ],
            ];
        }

        \$view = \$this->view(\$response);

        return \$this->handleView(\$view);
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
        return "@bundles/CoreBundle/Controller/Api/StatsApiController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/Api/StatsApiController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/Api/StatsApiController.php");
    }
}
