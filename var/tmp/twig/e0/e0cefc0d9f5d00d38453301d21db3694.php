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

/* @bundles/CoreBundle/Helper/DataExporterHelper.php */
class __TwigTemplate_548c09ad766a854f97d11b6a2a5eb149 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Mautic\\CoreBundle\\Model\\AbstractCommonModel;

class DataExporterHelper
{
    /**
     * Standard function to generate an array of data via any model\x27s \"getEntities\" method.
     *
     * Overwrite in your controller if required.
     *
     * @param int|null               \$start
     * @param AbstractCommonModel<T> \$model
     *
     * @template T of object
     *
     * @return mixed[]|null
     */
    public function getDataForExport(
        \$start,
        AbstractCommonModel \$model,
        array \$args,
        ?callable \$resultsCallback = null,
        bool \$skipOrdering = false,
    ) {
        \$args[\x27limit\x27]        = max(\$args[\x27limit\x27], 200);
        \$args[\x27start\x27]        = \$start;
        \$args[\x27skipOrdering\x27] = \$skipOrdering;

        \$results = \$model->getEntities(\$args);
        \$items   = \$results[\x27results\x27];
        if (0 === count(\$items)) {
            return null;
        }
        unset(\$results);

        \$toExport = [];

        unset(\$args[\x27withTotalCount\x27]);

        if (is_callable(\$resultsCallback)) {
            foreach (\$items as \$item) {
                \$row = array_map(fn (\$itemEncode) => html_entity_decode((string) \$itemEncode, ENT_QUOTES), \$resultsCallback(\$item));

                \$toExport[] = \$this->secureAgainstCsvInjection(\$row);
            }
        } else {
            foreach (\$items as \$item) {
                \$toExport[] = \$this->secureAgainstCsvInjection((array) \$item);
            }
        }

        \$model->getRepository()->detachEntities(\$items);

        return \$toExport;
    }

    private function secureAgainstCsvInjection(array \$row): array
    {
        foreach (\$row as \$colNum => \$colVal) {
            if (\$colVal && in_array(substr(\$colVal, 0, 1), [\x27+\x27, \x27-\x27, \x27=\x27, \x27@\x27])) {
                \$row[\$colNum] = \x27 \x27.\$colVal;
            }
        }

        return \$row;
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
        return "@bundles/CoreBundle/Helper/DataExporterHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/DataExporterHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/DataExporterHelper.php");
    }
}
