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

/* @bundles/ProjectBundle/Entity/ProjectRepository.php */
class __TwigTemplate_ba02a34cb84e2afc789a72df3838eb97 extends Template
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

namespace Mautic\\ProjectBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;

class ProjectRepository extends CommonRepository
{
    /**
     * @return array<string[]>
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27p.date_modified\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27p\x27;
    }

    public function checkProjectNameExists(string \$name, ?int \$ignoredId = null): bool
    {
        \$q = \$this->createQueryBuilder(\$this->getTableAlias());
        \$q->select(\x271\x27);
        \$q->where(\$this->getTableAlias().\x27.name = :name\x27);
        \$q->setParameter(\x27name\x27, \$name);
        \$q->setMaxResults(1);

        if (null !== \$ignoredId) {
            \$q->andWhere(\$q->expr()->neq(\$this->getTableAlias().\x27.id\x27, \x27:ignoredId\x27));
            \$q->setParameter(\x27ignoredId\x27, \$ignoredId);
        }

        return !empty(\$q->getQuery()->getResult());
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
        return "@bundles/ProjectBundle/Entity/ProjectRepository.php";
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
        return new Source("", "@bundles/ProjectBundle/Entity/ProjectRepository.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Entity/ProjectRepository.php");
    }
}
