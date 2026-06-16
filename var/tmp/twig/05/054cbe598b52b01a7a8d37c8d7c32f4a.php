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

/* @bundles/NotificationBundle/Model/NotificationModel.php */
class __TwigTemplate_9d2dd3d4a55212c1a6aff5ca4217efc0 extends Template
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

namespace Mautic\\NotificationBundle\\Model;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Model\\TranslationModelTrait;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\NotificationBundle\\Entity\\Notification;
use Mautic\\NotificationBundle\\Entity\\Stat;
use Mautic\\NotificationBundle\\Event\\NotificationEvent;
use Mautic\\NotificationBundle\\Form\\Type\\MobileNotificationType;
use Mautic\\NotificationBundle\\Form\\Type\\NotificationType;
use Mautic\\NotificationBundle\\NotificationEvents;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Notification>
 *
 * @implements AjaxLookupModelInterface<Notification>
 */
class NotificationModel extends FormModel implements AjaxLookupModelInterface, GlobalSearchInterface
{
    use TranslationModelTrait;

    public function __construct(
        protected TrackableModel \$pageTrackableModel,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return \\Mautic\\NotificationBundle\\Entity\\NotificationRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Notification::class);
    }

    /**
     * @return \\Mautic\\NotificationBundle\\Entity\\StatRepository
     */
    public function getStatRepository()
    {
        return \$this->em->getRepository(Stat::class);
    }

    public function getPermissionBase(): string
    {
        return \x27notification:notifications\x27;
    }

    public function saveEntities(\$entities, \$unlock = true): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        \$i         = 0;
        foreach (\$entities as \$entity) {
            \$isNew = (\$entity->getId()) ? false : true;

            // set some defaults
            \$this->setTimestamps(\$entity, \$isNew, \$unlock);

            if (\$dispatchEvent = \$entity instanceof Notification) {
                \$event = \$this->dispatchEvent(\x27pre_save\x27, \$entity, \$isNew);
            }

            \$this->getRepository()->saveEntity(\$entity, false);

            if (\$dispatchEvent) {
                \$this->dispatchEvent(\x27post_save\x27, \$entity, \$isNew, \$event);
            }

            if (0 === ++\$i % \$batchSize) {
                \$this->em->flush();
            }
        }
        \$this->em->flush();
    }

    /**
     * @param Notification|null \$entity
     * @param string|null       \$action
     * @param array             \$options
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof Notification) {
            throw new MethodNotAllowedHttpException([\x27Notification\x27]);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        \$type = str_contains(\$action, \x27mobile_\x27) ? MobileNotificationType::class : NotificationType::class;

        return \$formFactory->create(\$type, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Notification
    {
        if (null === \$id) {
            \$entity = new Notification();
        } else {
            \$entity = parent::getEntity(\$id);
        }

        return \$entity;
    }

    public function saveEntity(\$entity, \$unlock = true): void
    {
        parent::saveEntity(\$entity, \$unlock);

        \$this->postTranslationEntitySave(\$entity);
    }

    /**
     * @param string \$source
     * @param int    \$sourceId
     */
    public function createStatEntry(Notification \$notification, Lead \$lead, \$source = null, \$sourceId = null): void
    {
        \$stat = new Stat();
        \$stat->setDateSent(new \\DateTime());
        \$stat->setLead(\$lead);
        \$stat->setNotification(\$notification);
        \$stat->setSource(\$source);
        \$stat->setSourceId(\$sourceId);

        \$this->getStatRepository()->saveEntity(\$stat);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Notification) {
            throw new MethodNotAllowedHttpException([\x27Notification\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = NotificationEvents::NOTIFICATION_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = NotificationEvents::NOTIFICATION_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = NotificationEvents::NOTIFICATION_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = NotificationEvents::NOTIFICATION_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new NotificationEvent(\$entity, \$isNew);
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
        \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27push_notifications\x27, \x27p\x27, \x27p.id = t.notification_id\x27)
            ->andWhere(\x27p.created_by = :userId\x27)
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
            \$q = \$query->prepareTimeDataQuery(\x27push_notification_stats\x27, \x27date_sent\x27, \$filter);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.notification.show.total.sent\x27), \$data);
        }

        return \$chart->render();
    }

    /**
     * @return Stat
     */
    public function getNotificationStatus(\$idHash)
    {
        return \$this->getStatRepository()->getNotificationStatus(\$idHash);
    }

    /**
     * Search for an notification stat by notification and lead IDs.
     *
     * @return array
     */
    public function getNotificationStatByLeadId(\$notificationId, \$leadId)
    {
        return \$this->getStatRepository()->findBy(
            [
                \x27notification\x27 => (int) \$notificationId,
                \x27lead\x27         => (int) \$leadId,
            ],
            [\x27dateSent\x27 => \x27DESC\x27]
        );
    }

    /**
     * Get an array of tracked links.
     */
    public function getNotificationClickStats(\$notificationId): array
    {
        return \$this->pageTrackableModel->getTrackableList(\x27notification\x27, \$notificationId);
    }

    /**
     * @param string \$filter
     * @param int    \$limit
     * @param int    \$start
     * @param array  \$options
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, \$options = []): array
    {
        \$results = [];
        switch (\$type) {
            case \x27notification\x27:
                \$entities = \$this->getRepository()->getNotificationList(
                    \$filter,
                    \$limit,
                    \$start,
                    \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27),
                    \$options[\x27notification_type\x27] ?? null
                );

                foreach (\$entities as \$entity) {
                    \$results[\$entity[\x27language\x27]][\$entity[\x27id\x27]] = \$entity[\x27name\x27];
                }

                // sort by language
                ksort(\$results);

                break;
            case \x27mobile_notification\x27:
                \$entities = \$this->getRepository()->getMobileNotificationList(
                    \$filter,
                    \$limit,
                    \$start,
                    \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27),
                    \$options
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
        return "@bundles/NotificationBundle/Model/NotificationModel.php";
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
        return new Source("", "@bundles/NotificationBundle/Model/NotificationModel.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Model/NotificationModel.php");
    }
}
