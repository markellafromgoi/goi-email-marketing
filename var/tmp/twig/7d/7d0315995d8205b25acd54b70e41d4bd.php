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

/* @bundles/LeadBundle/Event/ListTypeaheadEvent.php */
class __TwigTemplate_f93da7d57df8bdce08fec4b3aaae30b8 extends Template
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

namespace Mautic\\LeadBundle\\Event;

use Symfony\\Contracts\\EventDispatcher\\Event;

final class ListTypeaheadEvent extends Event
{
    /**
     * @var mixed[]
     */
    private array \$dataArray = [];

    public function __construct(private string \$fieldAlias, private string \$filter)
    {
    }

    public function getFieldAlias(): string
    {
        return \$this->fieldAlias;
    }

    public function getFilter(): string
    {
        return \$this->filter;
    }

    /**
     * @return mixed[]
     */
    public function getDataArray(): array
    {
        return \$this->dataArray;
    }

    /**
     * @param mixed[] \$dataArray
     */
    public function setDataArray(array \$dataArray): void
    {
        \$this->dataArray = \$dataArray;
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
        return "@bundles/LeadBundle/Event/ListTypeaheadEvent.php";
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
        return new Source("", "@bundles/LeadBundle/Event/ListTypeaheadEvent.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/ListTypeaheadEvent.php");
    }
}
