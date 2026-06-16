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

/* @bundles/PointBundle/Entity/TriggerEventRepository.php */
class __TwigTemplate_3dd548a6a1c5509c74e64711c4431c72 extends Template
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

namespace Mautic\\PointBundle\\Entity;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<TriggerEvent>
 */
class TriggerEventRepository extends CommonRepository
{
    /**
     * Get array of published triggers based on point total.
     *
     * @param int \$points
     *
     * @return array
     */
    public function getPublishedByPointTotal(\$points)
    {
        \$q = \$this->createQueryBuilder(\x27a\x27)
            ->select(\x27partial a.{id, type, name, properties}, partial r.{id, name, points, color}\x27)
            ->leftJoin(\x27a.trigger\x27, \x27r\x27)
            ->orderBy(\x27a.order,r.points\x27);

        // make sure the published up and down dates are good
        \$expr = \$this->getPublishedByDateExpression(\$q, \x27r\x27);

        \$expr->add(
            \$q->expr()->lte(\x27r.points\x27, (int) \$points)
        );

        \$q->where(\$expr);
        \$q->andWhere(\x27r.group IS NULL\x27);

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * @param ArrayCollection<int,GroupContactScore> \$groupScores
     *
     * @return mixed[]
     */
    public function getPublishedByGroupScore(Collection \$groupScores)
    {
        if (\$groupScores->isEmpty()) {
            return [];
        }

        \$q = \$this->createQueryBuilder(\x27a\x27)
            ->select(\x27partial a.{id, type, name, properties}, partial r.{id, name, points, color}, partial pl.{id, name}\x27)
            ->leftJoin(\x27a.trigger\x27, \x27r\x27)
            ->leftJoin(\x27r.group\x27, \x27pl\x27)
            ->orderBy(\x27a.order\x27);

        // make sure the published up and down dates are good
        \$expr = \$this->getPublishedByDateExpression(\$q, \x27r\x27);

        \$groupsExpr = \$q->expr()->orX();
        /** @var GroupContactScore \$score */
        foreach (\$groupScores as \$score) {
            \$groupsExpr->add(
                \$q->expr()->andX(
                    \$q->expr()->eq(\x27pl.id\x27, \$score->getGroup()->getId()),
                    \$q->expr()->lte(\x27r.points\x27, \$score->getScore())
                )
            );
        }

        \$q->where(\$expr);
        \$q->andWhere(\$groupsExpr);
        \$q->andWhere(\x27r.group IS NOT NULL\x27);

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Get array of published actions based on type.
     *
     * @param string \$type
     *
     * @return array
     */
    public function getPublishedByType(\$type)
    {
        \$q = \$this->createQueryBuilder(\x27e\x27)
            ->select(\x27partial e.{id, type, name, properties}, partial t.{id, name, points, color}\x27)
            ->join(\x27e.trigger\x27, \x27t\x27)
            ->orderBy(\x27e.order\x27);

        // make sure the published up and down dates are good
        \$expr = \$this->getPublishedByDateExpression(\$q);
        \$expr->add(
            \$q->expr()->eq(\x27e.type\x27, \x27:type\x27)
        );
        \$q->where(\$expr)
            ->setParameter(\x27type\x27, \$type);

        return \$q->getQuery()->getResult();
    }

    /**
     * @param int \$leadId
     */
    public function getLeadTriggeredEvents(\$leadId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27e.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27point_lead_event_log\x27, \x27x\x27)
            ->innerJoin(\x27x\x27, MAUTIC_TABLE_PREFIX.\x27point_trigger_events\x27, \x27e\x27, \x27x.event_id = e.id\x27)
            ->innerJoin(\x27e\x27, MAUTIC_TABLE_PREFIX.\x27point_triggers\x27, \x27t\x27, \x27e.trigger_id = t.id\x27);

        // make sure the published up and down dates are good
        \$q->where(\$q->expr()->eq(\x27x.lead_id\x27, (int) \$leadId));

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];

        foreach (\$results as \$r) {
            \$return[\$r[\x27id\x27]] = \$r;
        }

        return \$return;
    }

    /**
     * @param int \$eventId
     */
    public function getLeadsForEvent(\$eventId): array
    {
        \$results = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27e.lead_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27point_lead_event_log\x27, \x27e\x27)
            ->where(\x27e.event_id = \x27.(int) \$eventId)
            ->executeQuery()
            ->fetchAllAssociative();

        \$return = [];

        foreach (\$results as \$r) {
            \$return[] = \$r[\x27lead_id\x27];
        }

        return \$return;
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
        return "@bundles/PointBundle/Entity/TriggerEventRepository.php";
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
        return new Source("", "@bundles/PointBundle/Entity/TriggerEventRepository.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/TriggerEventRepository.php");
    }
}
