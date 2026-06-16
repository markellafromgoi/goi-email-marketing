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

/* @bundles/PluginBundle/Entity/PluginRepository.php */
class __TwigTemplate_237b618bb0b048aca9f86ee01580401d extends Template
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

namespace Mautic\\PluginBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Plugin>
 */
class PluginRepository extends CommonRepository
{
    /**
     * Find an addon record by bundle name.
     *
     * @param string \$bundle
     *
     * @return mixed
     *
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function findByBundle(\$bundle)
    {
        \$q = \$this->createQueryBuilder(\$this->getTableAlias());
        \$q->where(\$q->expr()->eq(\x27p.bundle\x27, \x27:bundle\x27))
            ->setParameter(\x27bundle\x27, \$bundle);

        return \$q->getQuery()->getOneOrNullResult();
    }

    public function getEntities(array \$args = [])
    {
        \$q = \$this->_em->createQueryBuilder();
        \$q->select(\$this->getTableAlias())
            ->from(Plugin::class, \$this->getTableAlias(), (!empty(\$args[\x27index\x27])) ? \$this->getTableAlias().\x27.\x27.\$args[\x27index\x27] : \$this->getTableAlias().\x27.id\x27);

        \$args[\x27qb\x27]               = \$q;
        \$args[\x27ignore_paginator\x27] = true;

        return parent::getEntities(\$args);
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27p.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27p\x27;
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
        return "@bundles/PluginBundle/Entity/PluginRepository.php";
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
        return new Source("", "@bundles/PluginBundle/Entity/PluginRepository.php", "/var/www/html/mautic/app/bundles/PluginBundle/Entity/PluginRepository.php");
    }
}
