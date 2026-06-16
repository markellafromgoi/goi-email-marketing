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

/* @bundles/ProjectBundle/Entity/ProjectTrait.php */
class __TwigTemplate_10a8a60ecf67ce26f00d1ff51f73d677 extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\ORM\\Mapping\\Builder\\ClassMetadataBuilder;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;

trait ProjectTrait
{
    /**
     * @var Collection<int, Project>
     */
    private Collection \$projects;

    private function initializeProjects(): void
    {
        \$this->projects = new ArrayCollection();
    }

    private static function addProjectsField(ClassMetadataBuilder \$builder, string \$tableName, string \$columnName): void
    {
        \$builder->createManyToMany(\x27projects\x27, Project::class)
            ->setJoinTable(\$tableName)
            ->addInverseJoinColumn(\x27project_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\$columnName, \x27id\x27, false, false, \x27CASCADE\x27)
            ->setOrderBy([\x27name\x27 => \x27ASC\x27])
            ->setIndexBy(\x27name\x27)
            ->fetchLazy()
            ->cascadeMerge()
            ->cascadePersist()
            ->cascadeDetach()
            ->build();
    }

    private static function addProjectsInLoadApiMetadata(ApiMetadataDriver \$metadata, string \$groupPrefix): void
    {
        \$metadata->setGroupPrefix(\$groupPrefix)->addProperties([\x27projects\x27])->build();
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
     */
    protected function isChanged(\$prop, \$val): void
    {
        if (\x27projects\x27 === \$prop) {
            if (\$val instanceof Project) {
                \$this->changes[\x27projects\x27][\x27added\x27][] = \$val->getName();
            } else {
                \$this->changes[\x27projects\x27][\x27removed\x27][] = \$val;
            }
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    public function addProject(Project \$project): void
    {
        \$this->isChanged(\x27projects\x27, \$project);
        \$this->projects[] = \$project;
    }

    public function removeProject(Project \$project): bool
    {
        \$this->isChanged(\x27projects\x27, \$project->getName());

        return \$this->projects->removeElement(\$project);
    }

    public function getProjects(): Collection
    {
        return \$this->projects;
    }

    public function setProjects(Collection \$projects): self
    {
        \$this->projects = \$projects;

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
        return "@bundles/ProjectBundle/Entity/ProjectTrait.php";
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
        return new Source("", "@bundles/ProjectBundle/Entity/ProjectTrait.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Entity/ProjectTrait.php");
    }
}
