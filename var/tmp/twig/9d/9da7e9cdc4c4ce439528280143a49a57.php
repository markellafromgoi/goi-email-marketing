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

/* @bundles/CoreBundle/Controller/AjaxLookupControllerTrait.php */
class __TwigTemplate_9ebc2289bdff362545d06d06c2fea064 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Symfony\\Component\\HttpFoundation\\Exception\\BadRequestException;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

trait AjaxLookupControllerTrait
{
    public function getLookupChoiceListAction(Request \$request): JsonResponse
    {
        \$dataArray = [];
        \$modelName = InputHelper::clean(\$request->query->get(\x27searchKey\x27));
        \$searchKey = str_replace(\x27.\x27, \x27_\x27, \$modelName);
        \$options   = \$request->query->all();
        \$search    = \$options[\$searchKey] ?? \x27\x27;
        \$limit     = (int) \$request->query->get(\x27limit\x27, \x270\x27);
        \$start     = (int) \$request->query->get(\x27start\x27, \x270\x27);

        if (!\$modelName) {
            throw new BadRequestException(\x27The searchKey parameter is required.\x27);
        }

        if (!\$search) {
            return new JsonResponse(\$dataArray);
        }

        \$model = \$this->getModel(\$modelName);

        if (!\$model instanceof AjaxLookupModelInterface) {
            throw new BadRequestException(\"The model {\$modelName} must implement the AjaxLookupModelInterface.\");
        }

        \$results = \$model->getLookupResults(\$modelName, \$search, \$limit, \$start, \$options);

        foreach (\$results as \$group => \$result) {
            \$option = [];
            if (is_array(\$result)) {
                if (!isset(\$result[\x27value\x27])) {
                    // Grouped options
                    \$option = [
                        \x27group\x27 => true,
                        \x27text\x27  => \$group,
                        \x27items\x27 => \$result,
                    ];

                    foreach (\$result as \$value => \$label) {
                        if (is_array(\$label) && isset(\$label[\x27label\x27])) {
                            \$option[\x27items\x27][\$value][\x27text\x27] = \$label[\x27label\x27];
                        }
                    }
                } else {
                    if (isset(\$result[\x27label\x27])) {
                        \$option[\x27text\x27] = \$result[\x27label\x27];
                    }

                    \$option[\x27value\x27] = \$result[\x27value\x27];
                }
            } else {
                \$option[\$group] = \$result;
            }

            \$dataArray[] = \$option;
        }

        return new JsonResponse(\$dataArray);
    }

    /**
     * Get a model instance from the service container.
     *
     * @param string \$modelNameKey
     *
     * @return AbstractCommonModel<object>
     */
    abstract protected function getModel(\$modelNameKey);

    /**
     * Get\x27s the content of error page.
     *
     * @return Response
     */
    abstract public function renderException(\\Exception \$e);
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Controller/AjaxLookupControllerTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/AjaxLookupControllerTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/AjaxLookupControllerTrait.php");
    }
}
