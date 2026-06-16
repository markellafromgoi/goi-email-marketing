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

/* @bundles/DynamicContentBundle/Model/DynamicContentModel.php */
class __TwigTemplate_5d41a03d68e54d76f3b66db3d0c67842 extends Template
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

namespace Mautic\\DynamicContentBundle\\Model;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Model\\TranslationModelTrait;
use Mautic\\CoreBundle\\Model\\VariantModelTrait;
use Mautic\\DynamicContentBundle\\DynamicContentEvents;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContentRepository;
use Mautic\\DynamicContentBundle\\Entity\\Stat;
use Mautic\\DynamicContentBundle\\Event\\DynamicContentEvent;
use Mautic\\DynamicContentBundle\\Form\\Type\\DynamicContentType;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<DynamicContent>
 *
 * @implements AjaxLookupModelInterface<DynamicContent>
 */
class DynamicContentModel extends FormModel implements AjaxLookupModelInterface, GlobalSearchInterface
{
    use VariantModelTrait;
    use TranslationModelTrait;

    /**
     * Retrieve the permissions base.
     */
    public function getPermissionBase(): string
    {
        return \x27dynamiccontent:dynamiccontents\x27;
    }

    /**
     * @return DynamicContentRepository
     */
    public function getRepository()
    {
        /** @var DynamicContentRepository \$repo */
        \$repo = \$this->em->getRepository(DynamicContent::class);

        \$repo->setTranslator(\$this->translator);
        \$repo->setCurrentUser(\$this->userHelper->getUser());

        return \$repo;
    }

    /**
     * @return \\Mautic\\DynamicContentBundle\\Entity\\StatRepository
     */
    public function getStatRepository()
    {
        return \$this->em->getRepository(Stat::class);
    }

    /**
     * @param object \$entity
     * @param bool   \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        parent::saveEntity(\$entity, \$unlock);

        \$this->postTranslationEntitySave(\$entity);
    }

    public function getEntity(\$id = null): ?DynamicContent
    {
        if (null === \$id) {
            return new DynamicContent();
        }

        return parent::getEntity(\$id);
    }

    public function checkEntityBySlotName(string \$slotName, ?string \$type = null, string \$typeCondition = \x27=\x27,
        ?int \$skipId = null): bool
    {
        \$qb = \$this->em->getConnection()->createQueryBuilder();

        \$qb->select(\x271\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content\x27)
            ->where(\$qb->expr()->eq(\x27slot_name\x27, \x27:slot_name\x27))
            ->setParameter(\x27slot_name\x27, \$slotName)
            ->setMaxResults(1);

        if (!empty(\$type)) {
            if (!in_array(\$typeCondition, [\x27=\x27, \x27<>\x27, \x27!=\x27], true)) {
                throw new \\InvalidArgumentException(\"Invalid operator \x27\$typeCondition\x27\");
            }

            \$qb->andWhere(\"type {\$typeCondition} :type\");
            \$qb->setParameter(\x27type\x27, \$type);
        }

        if (null !== \$skipId) {
            \$qb->andWhere(\x27id != :id\x27);
            \$qb->setParameter(\x27id\x27, \$skipId);
        }

        return (bool) \$qb->executeQuery()->fetchOne();
    }

    /**
     * @param string|null \$action
     * @param array       \$options
     *
     * @throws \\InvalidArgumentException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof DynamicContent) {
            throw new \\InvalidArgumentException(\x27Entity must be of class DynamicContent\x27);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(DynamicContentType::class, \$entity, \$options);
    }

    public function setSlotContentForLead(DynamicContent \$dwc, Lead \$lead, \$slot): void
    {
        \$qb = \$this->em->getConnection()->createQueryBuilder();

        \$qb->insert(MAUTIC_TABLE_PREFIX.\x27dynamic_content_lead_data\x27)
            ->values([
                \x27lead_id\x27            => \$lead->getId(),
                \x27dynamic_content_id\x27 => \$dwc->getId(),
                \x27slot\x27               => \x27:slot\x27,
                \x27date_added\x27         => \$qb->expr()->literal((new \\DateTime())->format(\x27Y-m-d H:i:s\x27)),
            ])->setParameter(\x27slot\x27, \$slot);

        \$qb->executeStatement();
    }

    /**
     * @param string     \$slot
     * @param Lead|array \$lead
     *
     * @return array<string, mixed>|false
     */
    public function getSlotContentForLead(\$slot, \$lead)
    {
        if (!\$lead) {
            return [];
        }

        \$qb = \$this->em->getConnection()->createQueryBuilder();

        \$id = \$lead instanceof Lead ? \$lead->getId() : \$lead[\x27id\x27];

        \$qb->select(\x27dc.id, dc.content\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27dynamic_content\x27, \x27dc\x27)
            ->leftJoin(\x27dc\x27, MAUTIC_TABLE_PREFIX.\x27dynamic_content_lead_data\x27, \x27dcld\x27, \x27dcld.dynamic_content_id = dc.id\x27)
            ->andWhere(\$qb->expr()->eq(\x27dcld.slot\x27, \x27:slot\x27))
            ->andWhere(\$qb->expr()->eq(\x27dcld.lead_id\x27, \x27:lead_id\x27))
            ->andWhere(\$qb->expr()->eq(\x27dc.is_published\x27, 1))
            ->setParameter(\x27slot\x27, \$slot)
            ->setParameter(\x27lead_id\x27, \$id)
            ->orderBy(\x27dcld.date_added\x27, \x27DESC\x27)
            ->addOrderBy(\x27dcld.id\x27, \x27DESC\x27);

        return \$qb->executeQuery()->fetchAssociative();
    }

    /**
     * @param Lead|array \$lead
     * @param string     \$source
     *
     * @return Stat|null
     */
    public function createStatEntry(DynamicContent \$dynamicContent, \$lead, \$source = null)
    {
        if (empty(\$lead)) {
            return null;
        }

        if (\$lead instanceof Lead && !\$lead->getId()) {
            return null;
        }

        if (is_array(\$lead)) {
            if (empty(\$lead[\x27id\x27])) {
                return null;
            }

            \$lead = \$this->em->getReference(Lead::class, \$lead[\x27id\x27]);
        }

        \$stat = new Stat();
        \$stat->setDateSent(new \\DateTime());
        \$stat->setLead(\$lead);
        \$stat->setDynamicContent(\$dynamicContent);
        \$stat->setSource(\$source);

        \$this->getStatRepository()->saveEntity(\$stat);

        return \$stat;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof DynamicContent) {
            throw new MethodNotAllowedHttpException([\x27Dynamic Content\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = DynamicContentEvents::PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = DynamicContentEvents::POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = DynamicContentEvents::PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = DynamicContentEvents::POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new DynamicContentEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Joins the page table and limits created_by to currently logged in user.
     */
    public function limitQueryToCreator(QueryBuilder &\$q): void
    {
        \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27dynamic_content\x27, \x27d\x27, \x27d.id = t.dynamic_content_id\x27)
            ->andWhere(\x27d.created_by = :userId\x27)
            ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
    }

    /**
     * Get line chart data of hits.
     *
     * @param ?string \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string  \$dateFormat
     * @param array   \$filter
     * @param bool    \$canViewOthers
     */
    public function getHitsLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$flag = null;

        if (isset(\$filter[\x27flag\x27])) {
            \$flag = \$filter[\x27flag\x27];
            unset(\$filter[\x27flag\x27]);
        }

        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        if (!\$flag || \x27total_and_unique\x27 === \$flag) {
            \$q = \$query->prepareTimeDataQuery(\x27dynamic_content_stats\x27, \x27date_sent\x27, \$filter);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.dynamicContent.show.total.views\x27), \$data);
        }

        if (\x27unique\x27 === \$flag || \x27total_and_unique\x27 === \$flag) {
            \$q = \$query->prepareTimeDataQuery(\x27dynamic_content_stats\x27, \x27date_sent\x27, \$filter);
            \$q->groupBy(\x27t.lead_id, t.date_sent\x27);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.dynamicContent.show.unique.views\x27), \$data);
        }

        return \$chart->render();
    }

    /**
     * @param string \$filter
     * @param int    \$limit
     * @param int    \$start
     * @param array  \$options
     *
     * @return mixed[]
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, \$options = []): array
    {
        \$results = [];
        switch (\$type) {
            case \x27dynamicContent\x27:
                \$entities = \$this->getRepository()->getDynamicContentList(
                    \$filter,
                    \$limit,
                    \$start,
                    \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27),
                    \$options[\x27top_level\x27] ?? false,
                    \$options[\x27ignore_ids\x27] ?? [],
                    \$options[\x27where\x27] ?? \x27\x27
                );

                foreach (\$entities as \$entity) {
                    \$results[\$entity[\x27language\x27]][\$entity[\x27id\x27]] = \$entity[\x27name\x27];
                }

                // sort by language
                ksort(\$results);

                break;
        }

        return \$results;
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
        return "@bundles/DynamicContentBundle/Model/DynamicContentModel.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Model/DynamicContentModel.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Model/DynamicContentModel.php");
    }
}
