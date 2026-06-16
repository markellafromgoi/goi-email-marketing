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

/* @bundles/SmsBundle/Model/SmsModel.php */
class __TwigTemplate_fa20b6d43df675174e872f6cdd8464f4 extends Template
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

namespace Mautic\\SmsBundle\\Model;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\ChannelBundle\\Entity\\MessageQueue;
use Mautic\\ChannelBundle\\Model\\MessageQueueModel;
use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\CoreBundle\\Helper\\CacheStorageHelper;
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
use Mautic\\LeadBundle\\Entity\\DoNotContactRepository;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Mautic\\SmsBundle\\Entity\\Sms;
use Mautic\\SmsBundle\\Entity\\Stat;
use Mautic\\SmsBundle\\Event\\SmsEvent;
use Mautic\\SmsBundle\\Event\\SmsSendEvent;
use Mautic\\SmsBundle\\Form\\Type\\SmsType;
use Mautic\\SmsBundle\\Sms\\TransportChain;
use Mautic\\SmsBundle\\SmsEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Sms>
 *
 * @implements AjaxLookupModelInterface<Sms>
 */
class SmsModel extends FormModel implements AjaxLookupModelInterface, GlobalSearchInterface
{
    use TranslationModelTrait;

    public function __construct(
        protected TrackableModel \$pageTrackableModel,
        protected LeadModel \$leadModel,
        protected MessageQueueModel \$messageQueueModel,
        protected TransportChain \$transport,
        private CacheStorageHelper \$cacheStorageHelper,
        EntityManagerInterface \$em,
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
     * @return \\Mautic\\SmsBundle\\Entity\\SmsRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Sms::class);
    }

    /**
     * @return \\Mautic\\SmsBundle\\Entity\\StatRepository
     */
    public function getStatRepository()
    {
        return \$this->em->getRepository(Stat::class);
    }

    public function getPermissionBase(): string
    {
        return \x27sms:smses\x27;
    }

    public function saveEntity(\$entity, \$unlock = true): void
    {
        parent::saveEntity(\$entity, \$unlock);

        \$this->postTranslationEntitySave(\$entity);
    }

    /**
     * Save an array of entities.
     *
     * @param iterable<Sms> \$entities
     */
    public function saveEntities(\$entities, \$unlock = true): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        \$i         = 0;
        foreach (\$entities as \$entity) {
            \$isNew = (\$entity->getId()) ? false : true;

            // set some defaults
            \$this->setTimestamps(\$entity, \$isNew, \$unlock);

            if (\$dispatchEvent = \$entity instanceof Sms) {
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
     * @param mixed[] \$options
     *
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof Sms) {
            throw new MethodNotAllowedHttpException([\x27Sms\x27]);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(SmsType::class, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Sms
    {
        if (null === \$id) {
            \$entity = new Sms();
        } else {
            \$entity = parent::getEntity(\$id);
        }

        return \$entity;
    }

    /**
     * Return a list of entities.
     *
     * @param array \$args [start, limit, filter, orderBy, orderByDir]
     *
     * @return \\Doctrine\\ORM\\Tools\\Pagination\\Paginator|array
     */
    public function getEntities(array \$args = [])
    {
        \$entities = parent::getEntities(\$args);

        foreach (\$entities as \$entity) {
            \$pending = \$this->cacheStorageHelper->get(sprintf(\x27%s|%s|%s\x27, \x27sms\x27, \$entity->getId(), \x27pending\x27));

            if (false !== \$pending) {
                \$entity->setPendingCount(\$pending);
            }
        }

        return \$entities;
    }

    /**
     * @param array            \$options
     * @param array<int, Lead> \$leads
     */
    public function sendSms(Sms \$sms, \$sendTo, \$options = [], array &\$leads = []): array
    {
        \$channel = \$options[\x27channel\x27] ?? null;
        \$listId  = \$options[\x27listId\x27] ?? null;

        if (\$sendTo instanceof Lead) {
            \$sendTo = [\$sendTo];
        } elseif (!is_array(\$sendTo)) {
            \$sendTo = [\$sendTo];
        }

        \$sentCount       = 0;
        \$failedCount     = 0;
        \$results         = [];
        \$contacts        = [];
        \$fetchContacts   = [];
        foreach (\$sendTo as \$lead) {
            if (!\$lead instanceof Lead) {
                \$fetchContacts[] = \$lead;
            } else {
                \$contacts[\$lead->getId()] = \$lead;
                \$leads[\$lead->getId()]    = \$lead;
            }
        }

        if (\$fetchContacts) {
            /** @var Lead[] \$foundContacts */
            \$foundContacts = \$this->leadModel->getEntities(
                [
                    \x27ids\x27 => \$fetchContacts,
                ]
            );

            foreach (\$foundContacts as \$contact) {
                \$contacts[\$contact->getId()] = \$contact;
                \$leads[\$contact->getId()]    = \$contact;
            }
        }

        if (!\$sms->isPublished()) {
            foreach (\$contacts as \$leadId => \$lead) {
                \$results[\$leadId] = [
                    \x27sent\x27   => false,
                    \x27status\x27 => \x27mautic.sms.campaign.failed.unpublished\x27,
                ];
            }

            return \$results;
        }

        \$contactIds = array_keys(\$contacts);

        /** @var DoNotContactRepository \$dncRepo */
        \$dncRepo = \$this->em->getRepository(\\Mautic\\LeadBundle\\Entity\\DoNotContact::class);
        \$dnc     = \$dncRepo->getChannelList(\x27sms\x27, \$contactIds);

        foreach (\$dnc as \$removeMeId => \$removeMeReason) {
            \$results[\$removeMeId] = [
                \x27sent\x27   => false,
                \x27status\x27 => \x27mautic.sms.campaign.failed.not_contactable\x27,
            ];

            unset(\$contacts[\$removeMeId], \$contactIds[\$removeMeId]);
        }

        if (!empty(\$contacts)) {
            \$messageQueue    = \$options[\x27resend_message_queue\x27] ?? null;
            \$campaignEventId = (is_array(\$channel) && \x27campaign.event\x27 === \$channel[0] && !empty(\$channel[1])) ? \$channel[1] : null;

            \$queued = \$this->messageQueueModel->processFrequencyRules(
                \$contacts,
                \x27sms\x27,
                \$sms->getId(),
                \$campaignEventId,
                3,
                MessageQueue::PRIORITY_NORMAL,
                \$messageQueue,
                \x27sms_message_stats\x27
            );

            foreach (\$queued as \$queue) {
                \$results[\$queue] = [
                    \x27sent\x27   => false,
                    \x27status\x27 => \x27mautic.sms.timeline.status.scheduled\x27,
                ];

                unset(\$contacts[\$queue]);
            }

            \$stats = [];
            // @todo we should allow batch sending based on transport, MessageBird does support 20 SMS at once
            // the transport chain is already prepared for it
            if (count(\$contacts)) {
                /** @var Lead \$lead */
                foreach (\$contacts as \$lead) {
                    \$leadId          = \$lead->getId();
                    \$stat            = \$this->createStatEntry(\$sms, \$lead, \$channel, false, \$listId);

                    \$leadPhoneNumber = \$lead->getLeadPhoneNumber();

                    if (empty(\$leadPhoneNumber)) {
                        \$results[\$leadId] = [
                            \x27sent\x27   => false,
                            \x27status\x27 => \x27mautic.sms.campaign.failed.missing_number\x27,
                        ];

                        continue;
                    }

                    [\$ignore, \$sms] = \$this->getTranslatedEntity(\$sms, \$lead);
                    \\assert(\$sms instanceof Sms);

                    \$smsEvent = new SmsSendEvent(\$sms->getMessage(), \$lead);
                    \$smsEvent->setSmsId(\$sms->getId());
                    \$this->dispatcher->dispatch(\$smsEvent, SmsEvents::SMS_ON_SEND);

                    \$tokenEvent = \$this->dispatcher->dispatch(
                        new TokenReplacementEvent(
                            \$smsEvent->getContent(),
                            \$lead,
                            [
                                \x27channel\x27 => [
                                    \x27sms\x27,          // Keep BC pre 2.14.1
                                    \$sms->getId(),  // Keep BC pre 2.14.1
                                    \x27sms\x27 => \$sms->getId(),
                                ],
                                \x27stat\x27    => \$stat->getTrackingHash(),
                            ]
                        ),
                        SmsEvents::TOKEN_REPLACEMENT
                    );

                    \$sendResult = [
                        \x27sent\x27    => false,
                        \x27type\x27    => \x27mautic.sms.sms\x27,
                        \x27status\x27  => \x27mautic.sms.timeline.status.delivered\x27,
                        \x27id\x27      => \$sms->getId(),
                        \x27name\x27    => \$sms->getName(),
                        \x27content\x27 => \$tokenEvent->getContent(),
                    ];

                    \$metadata = \$this->transport->sendSms(\$lead, \$tokenEvent->getContent(), \$stat);
                    if (true !== \$metadata) {
                        \$sendResult[\x27status\x27] = \$metadata;
                        \$stat->setIsFailed(true);
                        if (is_string(\$metadata)) {
                            \$stat->addDetail(\x27failed\x27, \$metadata);
                        }
                        ++\$failedCount;
                    } else {
                        \$sendResult[\x27sent\x27] = true;
                        ++\$sentCount;
                    }

                    \$stats[]            = \$stat;
                    unset(\$stat);
                    \$results[\$leadId] = \$sendResult;

                    unset(\$smsEvent, \$tokenEvent, \$sendResult, \$metadata);
                }
            }
        }

        if (\$sentCount || \$failedCount) {
            \$this->getRepository()->upCount(\$sms->getId(), \x27sent\x27, \$sentCount);
            \$this->getStatRepository()->saveEntities(\$stats);

            foreach (\$stats as \$stat) {
                if (!\$stat->isFailed()) {
                    \$results[\$stat->getLead()->getId()][\x27statId\x27] = \$stat->getId();
                }

                \$this->getRepository()->detachEntity(\$stat);
            }
        }

        return \$results;
    }

    /**
     * @param bool \$persist
     *
     * @throws \\Exception
     */
    public function createStatEntry(Sms \$sms, Lead \$lead, \$source = null, \$persist = true, \$listId = null): Stat
    {
        \$stat = new Stat();
        \$stat->setDateSent(new \\DateTime());
        \$stat->setLead(\$lead);
        \$stat->setSms(\$sms);
        if (null !== \$listId) {
            \$stat->setList(\$this->leadModel->getLeadListRepository()->getEntity(\$listId));
        }
        if (is_array(\$source)) {
            \$stat->setSourceId(\$source[1]);
            \$source = \$source[0];
        }
        \$stat->setSource(\$source);
        \$stat->setTrackingHash(str_replace(\x27.\x27, \x27\x27, uniqid(\x27\x27, true)));

        if (\$persist) {
            \$this->getStatRepository()->saveEntity(\$stat);
        }

        return \$stat;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Sms) {
            throw new MethodNotAllowedHttpException([\x27Sms\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = SmsEvents::SMS_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = SmsEvents::SMS_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = SmsEvents::SMS_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = SmsEvents::SMS_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new SmsEvent(\$entity, \$isNew);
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
        \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27sms_messages\x27, \x27s\x27, \x27s.id = t.sms_id\x27)
            ->andWhere(\x27s.created_by = :userId\x27)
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
            \$filter[\x27is_failed\x27] = 0;
            \$q                   = \$query->prepareTimeDataQuery(\x27sms_message_stats\x27, \x27date_sent\x27, \$filter);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.sms.show.total.sent\x27), \$data);
        }

        if (!\$flag || \x27failed\x27 === \$flag) {
            \$filter[\x27is_failed\x27] = 1;
            \$q                   = \$query->prepareTimeDataQuery(\x27sms_message_stats\x27, \x27date_sent\x27, \$filter);
            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.sms.show.failed\x27), \$data);
        }

        return \$chart->render();
    }

    /**
     * @return Stat
     */
    public function getSmsStatus(\$idHash)
    {
        return \$this->getStatRepository()->getSmsStatus(\$idHash);
    }

    /**
     * Search for an sms stat by sms and lead IDs.
     *
     * @return array
     */
    public function getSmsStatByLeadId(\$smsId, \$leadId)
    {
        return \$this->getStatRepository()->findBy(
            [
                \x27sms\x27  => (int) \$smsId,
                \x27lead\x27 => (int) \$leadId,
            ],
            [\x27dateSent\x27 => \x27DESC\x27]
        );
    }

    /**
     * Get an array of tracked links.
     */
    public function getSmsClickStats(\$smsId): array
    {
        return \$this->pageTrackableModel->getTrackableList(\x27sms\x27, \$smsId);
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
            case \x27sms\x27:
            case SmsType::class:
                \$entities = \$this->getRepository()->getSmsList(
                    \$filter,
                    \$limit,
                    \$start,
                    \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27),
                    \$options[\x27sms_type\x27] ?? null,
                    \$options[\x27top_level\x27] ?? \x27\x27,
                    \$options[\x27ignore_ids\x27] ?? [],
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
        return "@bundles/SmsBundle/Model/SmsModel.php";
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
        return new Source("", "@bundles/SmsBundle/Model/SmsModel.php", "/var/www/html/mautic/app/bundles/SmsBundle/Model/SmsModel.php");
    }
}
