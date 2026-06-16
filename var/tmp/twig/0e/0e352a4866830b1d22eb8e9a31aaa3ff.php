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

/* @bundles/CoreBundle/Service/GlobalSearch.php */
class __TwigTemplate_3617c5ad96ad439ff52ff474754132d4 extends Template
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

namespace Mautic\\CoreBundle\\Service;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\DTO\\GlobalSearchFilterDTO;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Twig\\Environment;

class GlobalSearch
{
    public function __construct(
        private Environment \$twig,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function performSearch(
        GlobalSearchFilterDTO \$filterDTO,
        GlobalSearchInterface \$model,
        string \$template,
    ): array {
        if (empty(\$filterDTO->getSearchString()) || (!\$model->canViewOwnEntity() && !\$model->canViewOthersEntity())) {
            return [];
        }

        \$entities = \$model->getEntitiesForGlobalSearch(\$filterDTO);

        if (is_null(\$entities) || (\$entities instanceof Paginator && empty(\$entities->count()))) {
            return [];
        }

        return \$this->processResults(\$entities, \$filterDTO->getSearchString(), \$template);
    }

    /**
     * @return array<int|string, int|string>
     */
    private function processResults(Paginator \$entities, string \$searchString, string \$template): array
    {
        \$count           = \$entities->count();
        \$renderedResults = [];
        foreach (\$entities as \$entity) {
            \$renderedResults[] = \$this->twig->render(\$template, [\x27item\x27 => \$entity]);
        }

        if (\$count > GlobalSearchEvent::RESULTS_LIMIT) {
            \$renderedResults[] = \$this->twig->render(\$template, [
                \x27searchString\x27 => \$searchString,
                \x27showMore\x27     => true,
                \x27remaining\x27    => \$count - GlobalSearchEvent::RESULTS_LIMIT,
            ]);
        }

        \$renderedResults[\x27count\x27] = \$count;

        return \$renderedResults;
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
        return "@bundles/CoreBundle/Service/GlobalSearch.php";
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
        return new Source("", "@bundles/CoreBundle/Service/GlobalSearch.php", "/var/www/html/mautic/app/bundles/CoreBundle/Service/GlobalSearch.php");
    }
}
