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

/* @bundles/AssetBundle/Model/AssetModel.php */
class __TwigTemplate_d2c6988e740552e3cce1127740578eeb extends Template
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

namespace Mautic\\AssetBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\PersistentCollection;
use Mautic\\AssetBundle\\AssetEvents;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Entity\\Download;
use Mautic\\AssetBundle\\Event\\AssetEvent;
use Mautic\\AssetBundle\\Event\\AssetLoadEvent;
use Mautic\\AssetBundle\\Form\\Type\\AssetType;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\FileHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\Factory\\DeviceDetectorFactory\\DeviceDetectorFactoryInterface;
use Mautic\\LeadBundle\\Tracker\\Service\\DeviceCreatorService\\DeviceCreatorServiceInterface;
use Mautic\\LeadBundle\\Tracker\\Service\\DeviceTrackingService\\DeviceTrackingServiceInterface;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Asset>
 */
class AssetModel extends FormModel implements GlobalSearchInterface
{
    /**
     * @var int
     */
    protected \$maxAssetSize;

    public function __construct(
        protected LeadModel \$leadModel,
        protected CategoryModel \$categoryModel,
        private RequestStack \$requestStack,
        protected IpLookupHelper \$ipLookupHelper,
        private DeviceCreatorServiceInterface \$deviceCreatorService,
        private DeviceDetectorFactoryInterface \$deviceDetectorFactory,
        private DeviceTrackingServiceInterface \$deviceTrackingService,
        private ContactTracker \$contactTracker,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$logger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$this->maxAssetSize           = \$coreParametersHelper->get(\x27max_size\x27);

        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$logger, \$coreParametersHelper);
    }

    public function saveEntity(\$entity, \$unlock = true): void
    {
        if (!\$entity->isNew()) {
            // increase the revision
            \$revision = \$entity->getRevision();
            ++\$revision;
            \$entity->setRevision(\$revision);
        }

        parent::saveEntity(\$entity, \$unlock);
    }

    /**
     * @param array \$systemEntry
     *
     * @throws \\Doctrine\\ORM\\ORMException
     * @throws \\Exception
     */
    public function trackDownload(\$asset, \$request = null, int \$code = 200, \$systemEntry = []): void
    {
        // Don\x27t skew results with in-house downloads
        if (empty(\$systemEntry) && !\$this->security->isAnonymous()) {
            return;
        }

        if (null == \$request) {
            \$request = \$this->requestStack->getCurrentRequest();
        }

        if (!\$request instanceof Request) {
            // likely this download came via a cron (no request), do not bother logging the download.
            // https://github.com/mautic/mautic/issues/13577
            return;
        }

        \$download = new Download();
        \$download->setDateDownload(new \\DateTime());
        \$download->setUtmCampaign(\$request->get(\x27utm_campaign\x27));
        \$download->setUtmContent(\$request->get(\x27utm_content\x27));
        \$download->setUtmMedium(\$request->get(\x27utm_medium\x27));
        \$download->setUtmSource(\$request->get(\x27utm_source\x27));
        \$download->setUtmTerm(\$request->get(\x27utm_term\x27));

        // Check if request is trackable (includes IP, bot, privacy signal, and prefetch checks)
        if (!\$this->ipLookupHelper->isRequestTrackable()) {
            return;
        }

        \$ipAddress = \$this->ipLookupHelper->getIpAddress();

        // Download triggered by lead
        if (empty(\$systemEntry)) {
            // check for any clickthrough info
            \$clickthrough = \$request->get(\x27ct\x27, false);
            if (!empty(\$clickthrough)) {
                \$clickthrough = \$this->decodeArrayFromUrl(\$clickthrough);

                if (!empty(\$clickthrough[\x27lead\x27])) {
                    \$lead = \$this->leadModel->getEntity(\$clickthrough[\x27lead\x27]);
                    if (null !== \$lead) {
                        \$wasTrackedAlready                    = \$this->deviceTrackingService->isTracked();
                        \$deviceDetector                       = \$this->deviceDetectorFactory->create(\$request->server->get(\x27HTTP_USER_AGENT\x27));
                        \$deviceDetector->parse();
                        \$currentDevice                             = \$this->deviceCreatorService->getCurrentFromDetector(\$deviceDetector, \$lead);
                        \$trackedDevice                             = \$this->deviceTrackingService->trackCurrentDevice(\$currentDevice, false);
                        \$trackingId                                = \$trackedDevice->getTrackingId();
                        \$trackingNewlyGenerated                    = !\$wasTrackedAlready;
                        \$leadClickthrough                          = true;

                        \$this->contactTracker->setTrackedContact(\$lead);
                    }
                }
                if (!empty(\$clickthrough[\x27channel\x27])) {
                    if (1 === count(\$clickthrough[\x27channel\x27])) {
                        \$channelId = reset(\$clickthrough[\x27channel\x27]);
                        \$channel   = key(\$clickthrough[\x27channel\x27]);
                    } else {
                        \$channel   = \$clickthrough[\x27channel\x27][0];
                        \$channelId = (int) \$clickthrough[\x27channel\x27][1];
                    }
                    \$download->setSource(\$channel);
                    \$download->setSourceId(\$channelId);
                } elseif (!empty(\$clickthrough[\x27source\x27])) {
                    \$download->setSource(\$clickthrough[\x27source\x27][0]);
                    \$download->setSourceId(\$clickthrough[\x27source\x27][1]);
                }

                if (!empty(\$clickthrough[\x27email\x27])) {
                    \$emailRepo = \$this->em->getRepository(Email::class);
                    if (\$emailEntity = \$emailRepo->getEntity(\$clickthrough[\x27email\x27])) {
                        \$download->setEmail(\$emailEntity);
                    }
                }
            }

            if (empty(\$leadClickthrough)) {
                \$wasTrackedAlready         = \$this->deviceTrackingService->isTracked();
                \$lead                      = \$this->contactTracker->getContact();
                \$trackedDevice             = \$this->deviceTrackingService->getTrackedDevice();
                \$trackingId                = null;
                \$trackingNewlyGenerated    = false;
                if (null !== \$trackedDevice) {
                    \$trackingId             = \$trackedDevice->getTrackingId();
                    \$trackingNewlyGenerated = !\$wasTrackedAlready;
                }
            }

            \$download->setLead(\$lead);
        } else {
            \$trackingId = \x27\x27;

            if (isset(\$systemEntry[\x27lead\x27])) {
                \$lead = \$systemEntry[\x27lead\x27];
                if (!\$lead instanceof Lead) {
                    \$leadId = is_array(\$lead) ? \$lead[\x27id\x27] : \$lead;
                    \$lead   = \$this->em->getReference(Lead::class, \$leadId);
                }

                \$download->setLead(\$lead);
            }

            if (!empty(\$systemEntry[\x27source\x27])) {
                \$download->setSource(\$systemEntry[\x27source\x27][0]);
                \$download->setSourceId(\$systemEntry[\x27source\x27][1]);
            }

            if (isset(\$systemEntry[\x27email\x27])) {
                \$email = \$systemEntry[\x27email\x27];
                if (!\$email instanceof Email) {
                    \$emailId = is_array(\$email) ? \$email[\x27id\x27] : \$email;
                    \$email   = \$this->em->getReference(Email::class, \$emailId);
                }

                \$download->setEmail(\$email);
            }

            if (isset(\$systemEntry[\x27tracking_id\x27])) {
                \$trackingId             = \$systemEntry[\x27tracking_id\x27];
                \$trackingNewlyGenerated = false;
            } elseif (\$this->security->isAnonymous() && !defined(\x27IN_MAUTIC_CONSOLE\x27)) {
                // If the session is anonymous and not triggered via CLI, assume the lead did something to trigger the
                // system forced download such as an email
                \$deviceWasTracked       = \$this->deviceTrackingService->isTracked();
                \$deviceDetector         = \$this->deviceDetectorFactory->create(\$request->server->get(\x27HTTP_USER_AGENT\x27));
                \$deviceDetector->parse();
                \$currentDevice          = \$this->deviceCreatorService->getCurrentFromDetector(\$deviceDetector, \$lead);
                \$trackedDevice          = \$this->deviceTrackingService->trackCurrentDevice(\$currentDevice, false);
                \$trackingId             = \$trackedDevice->getTrackingId();
                \$trackingNewlyGenerated = !\$deviceWasTracked;
            }
        }

        \$isUnique = true;
        if (!empty(\$trackingNewlyGenerated)) {
            // Cookie was just generated so this is definitely a unique download
            \$isUnique = \$trackingNewlyGenerated;
        } elseif (!empty(\$trackingId)) {
            // Determine if this is a unique download
            \$isUnique = \$this->getDownloadRepository()->isUniqueDownload(\$asset->getId(), \$trackingId);
        }

        \$download->setTrackingId(\$trackingId);

        if (empty(\$systemEntry)) {
            \$download->setAsset(\$asset);

            \$this->getRepository()->upDownloadCount(\$asset->getId(), 1, \$isUnique);
        }

        // check for existing IP
        \$ipAddress = \$this->ipLookupHelper->getIpAddress();

        \$download->setCode(\$code);
        \$download->setIpAddress(\$ipAddress);
        \$download->setReferer(\$request->server->get(\x27HTTP_REFERER\x27));

        // Dispatch event
        if (\$this->dispatcher->hasListeners(AssetEvents::ASSET_ON_LOAD)) {
            \$event = new AssetLoadEvent(\$download, \$isUnique);
            \$this->dispatcher->dispatch(\$event, AssetEvents::ASSET_ON_LOAD);
        }

        // Wrap in a try/catch to prevent deadlock errors on busy servers
        try {
            \$this->em->persist(\$download);
            \$this->em->flush();
        } catch (\\Exception \$e) {
            if (MAUTIC_ENV === \x27dev\x27) {
                throw \$e;
            }
            error_log(\$e);
        }

        \$this->em->detach(\$download);
    }

    /**
     * Increase the download count.
     *
     * @param int        \$increaseBy
     * @param bool|false \$unique
     */
    public function upDownloadCount(\$asset, \$increaseBy = 1, \$unique = false): void
    {
        \$id = (\$asset instanceof Asset) ? \$asset->getId() : (int) \$asset;

        \$this->getRepository()->upDownloadCount(\$id, \$increaseBy, \$unique);
    }

    /**
     * @return \\Mautic\\AssetBundle\\Entity\\AssetRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Asset::class);
    }

    /**
     * @return \\Mautic\\AssetBundle\\Entity\\DownloadRepository
     */
    public function getDownloadRepository()
    {
        return \$this->em->getRepository(Download::class);
    }

    public function getPermissionBase(): string
    {
        return \x27asset:assets\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getTitle\x27;
    }

    /**
     * @throws NotFoundHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Asset) {
            throw new MethodNotAllowedHttpException([\x27Asset\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(AssetType::class, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Asset
    {
        if (null === \$id) {
            \$entity = new Asset();
        } else {
            \$entity = parent::getEntity(\$id);
        }

        return \$entity;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Asset) {
            throw new MethodNotAllowedHttpException([\x27Asset\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = AssetEvents::ASSET_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = AssetEvents::ASSET_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = AssetEvents::ASSET_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = AssetEvents::ASSET_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new AssetEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Get list of entities for autopopulate fields.
     *
     * @return array
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10)
    {
        \$results = [];
        switch (\$type) {
            case \x27asset\x27:
                \$viewOther = \$this->security->isGranted(\x27asset:assets:viewother\x27);
                \$request   = \$this->requestStack->getCurrentRequest();
                \$repo      = \$this->getRepository();
                \$repo->setCurrentUser(\$this->userHelper->getUser());
                // During the form submit & edit, make sure that the data is checked against available assets
                if (\x27mautic_segment_action\x27 === \$request->get(\x27_route\x27)
                    && (Request::METHOD_POST === \$request->getMethod() || \x27edit\x27 === \$request->get(\x27objectAction\x27))
                ) {
                    \$limit = 0;
                }
                \$results = \$repo->getAssetList(\$filter, \$limit, 0, \$viewOther);
                break;
            case \x27category\x27:
                \$results = \$this->categoryModel->getRepository()->getCategoryList(\$filter, \$limit, 0);
                break;
        }

        return \$results;
    }

    /**
     * Generate url for an asset.
     *
     * @param array<string, mixed> \$clickthrough
     */
    public function generateUrl(Asset \$entity, bool \$absolute = true, array \$clickthrough = [], ?string \$stream = null): string
    {
        \$routeParams = [\x27slug\x27 => \$entity->getSlug()];
        if (!is_null(\$stream)) {
            \$routeParams[\x27stream\x27] = \$stream;
        }

        \$referenceType = (\$absolute) ? UrlGeneratorInterface::ABSOLUTE_URL : UrlGeneratorInterface::ABSOLUTE_PATH;
        \$url           = \$this->router->generate(\x27mautic_asset_download\x27, \$routeParams, \$referenceType);

        if (empty(\$clickthrough)) {
            return \$url;
        }

        \$ct        = \$this->encodeArrayForUrl(\$clickthrough);
        \$separator = (null !== parse_url(\$url, PHP_URL_QUERY)) ? \x27&\x27 : \x27?\x27;

        return \$url.\$separator.\x27ct=\x27.\$ct;
    }

    /**
     * Determine the max upload size based on PHP restrictions and config.
     *
     * @param string     \$unit          If \x27\x27, determine the best unit based on the number
     * @param bool|false \$humanReadable Return as a human readable filesize
     *
     * @return float
     */
    public function getMaxUploadSize(\$unit = \x27M\x27, \$humanReadable = false)
    {
        \$maxAssetSize  = \$this->maxAssetSize;
        \$maxAssetSize  = (-1 == \$maxAssetSize || 0 === \$maxAssetSize) ? PHP_INT_MAX : FileHelper::convertMegabytesToBytes(\$maxAssetSize);
        \$maxPostSize   = Asset::getIniValue(\x27post_max_size\x27);
        \$maxUploadSize = Asset::getIniValue(\x27upload_max_filesize\x27);
        \$memoryLimit   = Asset::getIniValue(\x27memory_limit\x27);
        \$maxAllowed    = min(array_filter([\$maxAssetSize, \$maxPostSize, \$maxUploadSize, \$memoryLimit]));

        if (\$humanReadable) {
            \$number = Asset::convertBytesToHumanReadable(\$maxAllowed);
        } else {
            [\$number, \$unit] = Asset::convertBytesToUnit(\$maxAllowed, \$unit);
        }

        return \$number;
    }

    /**
     * @return int|string
     */
    public function getTotalFilesize(\$assets)
    {
        \$firstAsset = is_array(\$assets) ? reset(\$assets) : false;
        if (\$assets instanceof PersistentCollection || is_object(\$firstAsset)) {
            \$assetIds = [];
            foreach (\$assets as \$asset) {
                \$assetIds[] = \$asset->getId();
            }
            \$assets = \$assetIds;
        }

        if (!is_array(\$assets)) {
            \$assets = [\$assets];
        }

        if (empty(\$assets)) {
            return 0;
        }

        \$repo = \$this->getRepository();
        \$size = \$repo->getAssetSize(\$assets);

        if (\$size) {
            \$size = Asset::convertBytesToHumanReadable(\$size);
        }

        return \$size;
    }

    /**
     * Get line chart data of downloads.
     *
     * @param string|null \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string      \$dateFormat
     * @param array       \$filter
     * @param bool        \$canViewOthers
     */
    public function getDownloadsLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27asset_downloads\x27, \x27date_download\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27a.id = t.asset_id\x27)
                ->andWhere(\x27a.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);

        \$chart->setDataset(\$this->translator->trans(\x27mautic.asset.downloadcount\x27), \$data);

        return \$chart->render();
    }

    /**
     * Get pie chart data of unique vs repetitive downloads.
     * Repetitive in this case mean if a lead downloaded any of the assets more than once.
     *
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getUniqueVsRepetitivePieChartData(\$dateFrom, \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        \$chart   = new PieChart();
        \$query   = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$allQ    = \$query->getCountQuery(\x27asset_downloads\x27, \x27id\x27, \x27date_download\x27, \$filters);
        \$uniqueQ = \$query->getCountQuery(\x27asset_downloads\x27, \x27lead_id\x27, \x27date_download\x27, \$filters, [\x27getUnique\x27 => true]);

        if (!\$canViewOthers) {
            \$allQ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27a.id = t.asset_id\x27)
                ->andWhere(\x27a.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
            \$uniqueQ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27a.id = t.asset_id\x27)
                ->andWhere(\x27a.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$all    = \$query->fetchCount(\$allQ);
        \$unique = \$query->fetchCount(\$uniqueQ);

        \$repetitive = \$all - \$unique;
        \$chart->setDataset(\$this->translator->trans(\x27mautic.asset.unique\x27), \$unique);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.asset.repetitive\x27), \$repetitive);

        return \$chart->render();
    }

    /**
     * Get a list of popular (by downloads) assets.
     *
     * @param int    \$limit
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getPopularAssets(\$limit = 10, \$dateFrom = null, \$dateTo = null, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(DISTINCT t.id) AS download_count, a.id, a.title\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27asset_downloads\x27, \x27t\x27)
            ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27, \x27a.id = t.asset_id\x27)
            ->orderBy(\x27download_count\x27, \x27DESC\x27)
            ->groupBy(\x27a.id\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->andWhere(\x27a.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_download\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of assets in a date range.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param array \$options
     */
    public function getAssetList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$options = []): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27t.id, t.title as name, t.date_added, t.date_modified\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27t\x27)
            ->setMaxResults(\$limit);

        if (!empty(\$options[\x27canViewOthers\x27])) {
            \$q->andWhere(\x27t.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * {@inheritdoc}
     *
     * Asset-specific override for legacy public asset URLs.
     *
     * Backward compatibility rules:
     * - Supports `{id}:{alias}` without validating the alias value
     * - Allows `{id}:` and `{id}:<any>` only for assets that already have a
     *   non-null alias, for BC
     *
     * @note The alias portion of the slug is no longer used for matching or validation.
     */
    public function getEntityBySlugs(\$slug): Asset|bool
    {
        if (!is_string(\$slug) || !str_contains(\$slug, \x27:\x27)) {
            return false;
        }

        [\$id] = array_pad(explode(\x27:\x27, \$slug, 2), 1, null);

        if (empty(\$id) || !ctype_digit((string) \$id)) {
            return false;
        }

        \$entity = \$this->getEntity((int) \$id);
        if (\$entity && null !== \$entity->getAlias()) {
            return \$entity;
        }

        return false;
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
        return "@bundles/AssetBundle/Model/AssetModel.php";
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
        return new Source("", "@bundles/AssetBundle/Model/AssetModel.php", "/var/www/html/mautic/app/bundles/AssetBundle/Model/AssetModel.php");
    }
}
