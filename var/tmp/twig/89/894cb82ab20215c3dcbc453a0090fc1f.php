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

/* @bundles/CoreBundle/DTO/GlobalSearchFilterDTO.php */
class __TwigTemplate_04ccf1736ceace8b930a6e78de63fe09 extends Template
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

namespace Mautic\\CoreBundle\\DTO;

final class GlobalSearchFilterDTO
{
    /**
     * @var array<int|string, mixed>
     */
    private array \$filters = [];

    public function __construct(private string \$searchString)
    {
    }

    public function getSearchString(): string
    {
        return \$this->searchString;
    }

    /**
     * @return array<string, string|array<int, mixed>>
     */
    public function getFilters(): array
    {
        \$filter = [
            \x27string\x27 => \$this->searchString,
            \x27force\x27  => [],
        ];

        return array_merge(\$filter, \$this->filters);
    }

    /**
     * @param array<mixed> \$filters
     */
    public function setFilters(array \$filters): self
    {
        \$this->filters = \$filters;

        return \$this;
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
        return "@bundles/CoreBundle/DTO/GlobalSearchFilterDTO.php";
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
        return new Source("", "@bundles/CoreBundle/DTO/GlobalSearchFilterDTO.php", "/var/www/html/mautic/app/bundles/CoreBundle/DTO/GlobalSearchFilterDTO.php");
    }
}
