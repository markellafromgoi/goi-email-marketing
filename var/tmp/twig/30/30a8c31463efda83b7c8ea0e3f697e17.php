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

/* @bundles/PageBundle/Model/PageModel.php */
class __TwigTemplate_7a04e9d66b654b81bbc78f02627395dd extends Template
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

namespace Mautic\\PageBundle\\Model;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManager;
use GuzzleHttp\\Psr7\\Query;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Helper\\CookieHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\BuilderModelTrait;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Model\\TranslationModelTrait;
use Mautic\\CoreBundle\\Model\\VariantModelTrait;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\EmailBundle\\Helper\\BotRatioHelper;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\UtmTag;
use Mautic\\LeadBundle\\Helper\\ContactRequestHelper;
use Mautic\\LeadBundle\\Helper\\IdentifyCompanyHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\DeviceTracker;
use Mautic\\MessengerBundle\\Message\\PageHitNotification;
use Mautic\\PageBundle\\Entity\\Hit;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Entity\\Redirect;
use Mautic\\PageBundle\\Event\\PageBuilderEvent;
use Mautic\\PageBundle\\Event\\PageEvent;
use Mautic\\PageBundle\\Event\\PageHitEvent;
use Mautic\\PageBundle\\Form\\Type\\PageType;
use Mautic\\PageBundle\\PageEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Cookie;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Messenger\\MessageBusInterface;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Page>
 */
class PageModel extends FormModel implements GlobalSearchInterface
{
    use TranslationModelTrait;
    use VariantModelTrait;
    use BuilderModelTrait;

    /**
     * We have to limit length of some fields
     * to store them in the database.
     */
    private const MAX_FIELD_LENGTH = 191;

    /**
     * An encoding to use to calculate
     * length of a field.
     */
    private const STRING_ENCODING = \x27UTF-8\x27;

    /**
     * @var bool
     */
    protected \$catInUrl;

    protected DateTimeHelper \$dateTimeHelper;

    public function __construct(
        protected CookieHelper \$cookieHelper,
        protected IpLookupHelper \$ipLookupHelper,
        protected LeadModel \$leadModel,
        protected FieldModel \$leadFieldModel,
        protected RedirectModel \$pageRedirectModel,
        protected TrackableModel \$pageTrackableModel,
        private MessageBusInterface \$messageBus,
        private CompanyModel \$companyModel,
        private DeviceTracker \$deviceTracker,
        private ContactTracker \$contactTracker,
        CoreParametersHelper \$coreParametersHelper,
        private ContactRequestHelper \$contactRequestHelper,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        private StatRepository \$statRepository,
        private BotRatioHelper \$botRatioHelper,
    ) {
        \$this->dateTimeHelper       = new DateTimeHelper();

        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function setCatInUrl(\$catInUrl): void
    {
        \$this->catInUrl = \$catInUrl;
    }

    /**
     * @return \\Mautic\\PageBundle\\Entity\\PageRepository
     */
    public function getRepository()
    {
        \$repo = \$this->em->getRepository(Page::class);
        \$repo->setCurrentUser(\$this->userHelper->getUser());

        return \$repo;
    }

    /**
     * @return \\Mautic\\PageBundle\\Entity\\HitRepository
     */
    public function getHitRepository()
    {
        return \$this->em->getRepository(Hit::class);
    }

    public function getPermissionBase(): string
    {
        return \x27page:pages\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getTitle\x27;
    }

    /**
     * @param Page \$entity
     * @param bool \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$pageIds = \$entity->getRelatedEntityIds();

        if (empty(\$this->inConversion)) {
            \$alias = \$entity->getAlias();
            if (empty(\$alias)) {
                \$alias = \$entity->getTitle();
            }
            \$alias = \$this->cleanAlias(\$alias, \x27\x27, 0, \x27-\x27, [\x27_\x27]);

            // make sure alias is not already taken
            \$repo      = \$this->getRepository();
            \$testAlias = \$alias;
            \$count     = \$repo->checkPageUniqueAlias(\$testAlias, \$pageIds);
            \$aliasTag  = 1;

            while (\$count) {
                \$testAlias = \$alias.\$aliasTag;
                \$count     = \$repo->checkPageUniqueAlias(\$testAlias, \$pageIds);
                ++\$aliasTag;
            }
            if (\$testAlias != \$alias) {
                \$alias = \$testAlias;
            }
            \$entity->setAlias(\$alias);
        }

        // Set the author for new pages
        \$isNew = \$entity->isNew();
        if (!\$isNew) {
            // increase the revision
            \$revision = \$entity->getRevision();
            ++\$revision;
            \$entity->setRevision(\$revision);
        }

        // Reset a/b test if applicable
        \$variantStartDate = new \\DateTime();
        \$resetVariants    = \$this->preVariantSaveEntity(\$entity, [\x27setVariantHits\x27], \$variantStartDate);

        parent::saveEntity(\$entity, \$unlock);

        \$this->postVariantSaveEntity(\$entity, \$resetVariants, \$pageIds, \$variantStartDate);
        \$this->postTranslationEntitySave(\$entity);
    }

    /**
     * @param Page \$entity
     */
    public function deleteEntity(\$entity): void
    {
        if (\$entity->isVariant() && \$entity->getIsPublished()) {
            \$this->resetVariants(\$entity);
        }

        parent::deleteEntity(\$entity);
    }

    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Page) {
            throw new MethodNotAllowedHttpException([\x27Page\x27]);
        }

        \$formClass = PageType::class;

        if (!empty(\$options[\x27formName\x27])) {
            \$formClass = \$options[\x27formName\x27];
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(\$formClass, \$entity, \$options);
    }

    public function getEntity(\$id = null): ?Page
    {
        if (null === \$id) {
            \$entity = new Page();
            \$entity->setSessionId(\x27new_\x27.hash(\x27sha1\x27, uniqid(mt_rand())));
        } else {
            \$entity = parent::getEntity(\$id);
            if (null !== \$entity) {
                \$entity->setSessionId(\$entity->getId());
            }
        }

        return \$entity;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Page) {
            throw new MethodNotAllowedHttpException([\x27Page\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = PageEvents::PAGE_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = PageEvents::PAGE_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = PageEvents::PAGE_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = PageEvents::PAGE_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new PageEvent(\$entity, \$isNew);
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
     * @param string \$type
     * @param string \$filter
     * @param int    \$limit
     *
     * @return array
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10)
    {
        \$results = [];
        switch (\$type) {
            case \x27page\x27:
                \$viewOther = \$this->security->isGranted(\x27page:pages:viewother\x27);
                \$repo      = \$this->getRepository();
                \$repo->setCurrentUser(\$this->userHelper->getUser());
                \$results = \$repo->getPageList(\$filter, \$limit, 0, \$viewOther);
                break;
        }

        return \$results;
    }

    /**
     * Generate URL for a page.
     *
     * @param Page  \$entity
     * @param bool  \$absolute
     * @param array \$clickthrough
     *
     * @return string
     */
    public function generateUrl(\$entity, \$absolute = true, \$clickthrough = [])
    {
        // If this is a variant, then get the parent\x27s URL
        \$parent = \$entity->getVariantParent();
        if (null != \$parent) {
            \$entity = \$parent;
        }

        \$slug = \$this->generateSlug(\$entity);

        return \$this->buildUrl(\x27mautic_page_public\x27, [\x27slug\x27 => \$slug], \$absolute, \$clickthrough);
    }

    /**
     * Generates slug string.
     */
    public function generateSlug(\$entity): string
    {
        \$pageSlug = \$entity->getAlias();

        // should the url include the category
        if (\$this->catInUrl) {
            \$category = \$entity->getCategory();
            \$catSlug  = (!empty(\$category))
                ? \$category->getAlias()
                :
                \$this->translator->trans(\x27mautic.core.url.uncategorized\x27);
        }

        \$parent = \$entity->getTranslationParent();
        \$slugs  = [];
        if (\$parent) {
            // multiple languages so tack on the language
            \$slugs[] = \$entity->getLanguage();
        }

        if (!empty(\$catSlug)) {
            // Insert category slug
            \$slugs[] = \$catSlug;
            \$slugs[] = \$pageSlug;
        } else {
            // Insert just the page slug
            \$slugs[] = \$pageSlug;
        }

        return implode(\x27/\x27, \$slugs);
    }

    /**
     * @return array|mixed
     */
    protected function generateClickThrough(Hit \$hit)
    {
        \$query = \$hit->getQuery();

        // Check for any clickthrough info
        \$clickthrough = [];
        if (!empty(\$query[\x27ct\x27])) {
            \$clickthrough = \$query[\x27ct\x27];
            if (!is_array(\$clickthrough)) {
                \$clickthrough = \$this->decodeArrayFromUrl(\$clickthrough);
            }
        }

        return \$clickthrough;
    }

    /**
     * @param string|int \$code
     * @param array      \$query
     *
     * @return bool If hit is tracked or not
     *
     * @throws \\Exception
     */
    public function hitPage(Redirect|Page|null \$page, Request \$request, \$code = \x27200\x27, ?Lead \$lead = null, \$query = [], ?\\DateTime \$dateTime = null): bool
    {
        // Don\x27t skew results with user hits
        if (!\$this->security->isAnonymous() || \$request->cookies->get(\x27Blocked-Tracking\x27)) {
            return false;
        }

        if (!\$this->ipLookupHelper->isRequestTrackable()) {
            return false;
        }

        \$ipAddress = \$this->ipLookupHelper->getIpAddress();

        // Process the query
        if (empty(\$query) || !is_array(\$query)) {
            \$query = \$this->getHitQuery(\$request, \$page);
        }

        \$dateTime  = \$dateTime ?: new \\DateTime();
        \$userAgent = \$request->server->get(\x27HTTP_USER_AGENT\x27);
        if (array_key_exists(\x27ct\x27, \$query) && is_array(\$query[\x27ct\x27]) && array_key_exists(\x27email\x27, \$query[\x27ct\x27]) && array_key_exists(\x27stat\x27, \$query[\x27ct\x27])) {
            /** @var Stat \$stat */
            \$stat = \$this->statRepository->findOneBy([\x27trackingHash\x27 => \$query[\x27ct\x27][\x27stat\x27]]);
            if (null !== \$stat && \$this->botRatioHelper->isHitByBot(\$stat, \$dateTime, \$ipAddress, (string) \$userAgent)) {
                return false;
            }
        }

        // Get lead if required
        if (null == \$lead) {
            \$lead = \$this->contactRequestHelper->getContactFromQuery(\$query);

            // company
            [\$company, \$leadAdded, \$companyEntity] = IdentifyCompanyHelper::identifyLeadsCompany(\$query, \$lead, \$this->companyModel);
            \$companyChangeLog                      = null;
            if (\$leadAdded) {
                \$companyChangeLog = \$lead->addCompanyChangeLogEntry(\x27form\x27, \x27Identify Company\x27, \x27Lead added to the company, \x27.\$company[\x27companyname\x27], \$company[\x27id\x27]);
            } elseif (\$companyEntity instanceof Company) {
                \$this->companyModel->setFieldValues(\$companyEntity, \$query);
                \$this->companyModel->saveEntity(\$companyEntity);
            }

            if (!empty(\$company) and \$companyEntity instanceof Company) {
                // Save after the lead in for new leads created through the API and maybe other places
                \$this->companyModel->addLeadToCompany(\$companyEntity, \$lead);
                \$this->leadModel->setPrimaryCompany(\$companyEntity->getId(), \$lead->getId());
            }

            if (null !== \$companyChangeLog) {
                \$this->companyModel->getCompanyLeadRepository()->detachEntity(\$companyChangeLog);
            }
        }

        if (!\$lead || !\$lead->getId()) {
            // Lead came from a non-trackable IP so ignore
            return false;
        }

        \$hit = new Hit();
        \$hit->setDateHit(\$dateTime);
        \$hit->setIpAddress(\$ipAddress);

        // Set info from request
        \$hit->setQuery(\$query);
        \$hit->setCode(\$code);

        \$trackedDevice = \$this->deviceTracker->createDeviceFromUserAgent(\$lead, \$userAgent);

        \$hit->setTrackingId(\$this->limitString(\$trackedDevice->getTrackingId()));
        \$hit->setDeviceStat(\$trackedDevice);

        // Wrap in a try/catch to prevent deadlock errors on busy servers
        try {
            \$this->em->persist(\$hit);
            \$this->em->flush();
        } catch (\\Exception \$exception) {
            if (MAUTIC_ENV !== \x27prod\x27) {
                throw \$exception;
            }
            \$this->logger->error(
                \$exception->getMessage(),
                [\x27exception\x27 => \$exception]
            );
        }

        // save hit to the cookie to use to update the exit time
        if (\$hit) {
            \$this->cookieHelper->setCookie(
                name: \x27mautic_referer_id\x27,
                value: \$hit->getId() ?: null,
                sameSite: Cookie::SAMESITE_NONE
            );
        }

        \$message = new PageHitNotification(
            \$hit->getId(),
            \$request,
            \$this->deviceTracker->wasDeviceChanged(),
            \$page instanceof Redirect,
            \$page?->getId(),
            \$lead->getId()
        );

        try {
            \$this->messageBus->dispatch(\$message);
        } catch (\\Exception \$exception) {
            \$this->logger->error(\x27Failed to dispatch a message to messenger. \x27.\$exception->getMessage());
            // Fallback measure
            \$this->processPageHit(\$hit, \$page, \$request, \$lead, \$this->deviceTracker->wasDeviceChanged());
        }

        return true;
    }

    /**
     * Process page hit.
     *
     * @throws \\Exception
     */
    public function processPageHit(
        Hit \$hit,
        Redirect|Page|null \$page,
        Request \$request,
        Lead \$lead,
        bool \$trackingNewlyGenerated,
        bool \$activeRequest = true,
        ?\\DateTimeInterface \$hitDate = null,
    ): void {
        // Store Page/Redirect association
        if (\$page) {
            if (\$page instanceof Page) {
                \$hit->setPage(\$page);
            } else {
                \$hit->setRedirect(\$page);
            }
        }

        // Check for any clickthrough info
        \$clickthrough = \$this->generateClickThrough(\$hit);
        if (!empty(\$clickthrough)) {
            if (!empty(\$clickthrough[\x27channel\x27])) {
                if (1 === count(\$clickthrough[\x27channel\x27])) {
                    \$channelId = reset(\$clickthrough[\x27channel\x27]);
                    \$channel   = key(\$clickthrough[\x27channel\x27]);
                } else {
                    \$channel   = \$clickthrough[\x27channel\x27][0];
                    \$channelId = (int) \$clickthrough[\x27channel\x27][1];
                }
                \$hit->setSource(\$this->limitString(\$channel));
                \$hit->setSourceId(\$channelId);
            } elseif (!empty(\$clickthrough[\x27source\x27])) {
                \$hit->setSource(\$this->limitString(\$clickthrough[\x27source\x27][0]));
                \$hit->setSourceId(\$clickthrough[\x27source\x27][1]);
            }

            if (!empty(\$clickthrough[\x27email\x27])) {
                \$emailRepo = \$this->em->getRepository(\\Mautic\\EmailBundle\\Entity\\Email::class);
                if (\$emailEntity = \$emailRepo->getEntity(\$clickthrough[\x27email\x27])) {
                    \$hit->setEmail(\$emailEntity);
                }
            }
        }

        \$query = \$hit->getQuery() ?: [];

        if (isset(\$query[\x27timezone_offset\x27]) && !\$lead->getTimezone()) {
            // timezone_offset holds timezone offset in minutes. Multiply by 60 to get seconds.
            // Multiply by -1 because Firgerprint2 seems to have it the other way around.
            \$timezone = (-1 * \$query[\x27timezone_offset\x27] * 60);
            \$lead->setTimezone(\$this->dateTimeHelper->guessTimezoneFromOffset(\$timezone));
        }

        \$query = \$this->cleanQuery(\$query);

        if (isset(\$query[\x27page_referrer\x27])) {
            \$hit->setReferer(\$query[\x27page_referrer\x27]);
        }
        if (isset(\$query[\x27page_language\x27])) {
            \$hit->setPageLanguage(\$this->limitString(\$query[\x27page_language\x27]));
        }

        if (\$pageTitle = \$query[\x27page_title\x27] ?? (\$page instanceof Page ? \$page->getTitle() : false)) {
            // Transliterate page titles.
            if (\$this->coreParametersHelper->get(\x27transliterate_page_title\x27)) {
                \$pageTitle = InputHelper::transliterate(\$pageTitle);
            }

            \$query[\x27page_title\x27] = \$pageTitle;
            \$hit->setUrlTitle(\$this->limitString(\$pageTitle));
        }

        \$hit->setQuery(\$query);
        \$hit->setUrl(\$query[\x27page_url\x27] ?? \$request->getRequestUri());

        // Add entry to contact log table
        \$this->setLeadManipulator(\$page, \$hit, \$lead);

        // Store tracking ID
        \$hit->setLead(\$lead);

        if (!\$activeRequest) {
            // Queue is consuming this hit outside of the lead\x27s active request so this must be set in order for listeners to know who the request belongs to
            \$this->contactTracker->setSystemContact(\$lead);
        }
        \$trackingId = \$hit->getTrackingId();
        if (!\$trackingNewlyGenerated) {
            \$lastHit = \$request->cookies->get(\x27mautic_referer_id\x27);
            if (!empty(\$lastHit) && is_numeric(\$lastHit)) {
                // this is not a new session so update the last hit if applicable with the date/time the user left
                \$this->getHitRepository()->updateHitDateLeft((int) \$lastHit);
            }
        }

        // Check if this is a unique page hit
        \$isUnique = \$this->getHitRepository()->isUniquePageHit(\$page, \$trackingId, \$lead);

        if (!empty(\$page)) {
            if (\$page instanceof Page) {
                \$hit->setPageLanguage(\$this->limitString(\$page->getLanguage()));

                \$isVariant = (\$isUnique) ? \$page->getVariantStartDate() : false;

                try {
                    \$this->getRepository()->upHitCount(\$page->getId(), 1, \$isUnique, !empty(\$isVariant));
                } catch (\\Exception \$exception) {
                    \$this->logger->error(
                        \$exception->getMessage(),
                        [\x27exception\x27 => \$exception]
                    );
                }
            } elseif (\$page instanceof Redirect) {
                try {
                    \$this->pageRedirectModel->getRepository()->upHitCount(\$page->getId(), 1, \$isUnique);

                    // If this is a trackable, up the trackable counts as well
                    if (\$hit->getSource() && \$hit->getSourceId()) {
                        \$this->pageTrackableModel->getRepository()->upHitCount(
                            \$page->getId(),
                            \$hit->getSource(),
                            \$hit->getSourceId(),
                            1,
                            \$isUnique
                        );
                    }
                } catch (\\Exception \$exception) {
                    if (MAUTIC_ENV !== \x27prod\x27) {
                        throw \$exception;
                    }
                    \$this->logger->error(
                        \$exception->getMessage(),
                        [\x27exception\x27 => \$exception]
                    );
                }
            }
        }

        // glean info from the IP address
        \$ipAddress = \$hit->getIpAddress();
        if (\$ipAddress && \$details = \$ipAddress->getIpDetails()) {
            \$hit->setCountry(\$this->limitString(\$details[\x27country\x27]));
            \$hit->setRegion(\$this->limitString(\$details[\x27region\x27]));
            \$hit->setCity(\$this->limitString(\$details[\x27city\x27]));
            \$hit->setIsp(\$this->limitString(\$details[\x27isp\x27]));
            \$hit->setOrganization(\$this->limitString(\$details[\x27organization\x27]));
        }

        if (!\$hit->getReferer()) {
            \$hit->setReferer(\$request->server->get(\x27HTTP_REFERER\x27));
        }

        \$hit->setUserAgent(\$request->server->get(\x27HTTP_USER_AGENT\x27));
        \$hit->setRemoteHost(\$this->limitString(\$request->server->get(\x27REMOTE_HOST\x27)));

        \$this->setUtmTags(\$hit, \$lead);

        // get a list of the languages the user prefers
        \$browserLanguages = \$request->server->get(\x27HTTP_ACCEPT_LANGUAGE\x27);
        if (!empty(\$browserLanguages)) {
            \$languages = explode(\x27,\x27, \$browserLanguages);
            foreach (\$languages as \$k => \$l) {
                if ((\$pos = strpos(\x27;q=\x27, \$l)) !== false) {
                    // remove weights
                    \$languages[\$k] = substr(\$l, 0, \$pos);
                }
            }
            \$hit->setBrowserLanguages(\$languages);
        }

        // Wrap in a try/catch to prevent deadlock errors on busy servers
        try {
            \$this->em->persist(\$hit);
            \$this->em->flush();
        } catch (\\Exception \$exception) {
            if (MAUTIC_ENV === \x27dev\x27) {
                throw \$exception;
            }
            \$this->logger->error(
                \$exception->getMessage(),
                [\x27exception\x27 => \$exception]
            );
        }

        if (\$this->dispatcher->hasListeners(PageEvents::PAGE_ON_HIT)) {
            \$event = new PageHitEvent(\$hit, \$request, \$hit->getCode(), \$clickthrough, \$isUnique);
            \$this->dispatcher->dispatch(\$event, PageEvents::PAGE_ON_HIT);
        }

        if (null !== \$hitDate) {
            if (null === \$lead->getLastActive() || \$lead->getLastActive() < \$hitDate) {
                try {
                    \$this->leadModel->getRepository()->updateLastActive(\$lead->getId(), \$hitDate);
                } catch (\\Exception \$e) {
                    \$data = [
                        \x27unique\x27             => (\$isUnique ? \x27true\x27 : \x27false\x27),
                        \x27lead\x27               => \$lead->getId(),
                        \x27page\x27               => \$page->getId(),
                        \x27hit\x27                => \$hit->getId(),
                        \x27lastActiveOriginal\x27 => \$lead->getLastActive(),
                        \x27newLastActive\x27      => \$hitDate,
                    ];

                    \$this->logger->error(
                        \x27Failed to update event time due to \x27.\$e->getMessage(),
                        [\x27context\x27 => \$data, \x27exception\x27 => (array) \$e]
                    );
                }
            }
        }
    }

    /**
     * @param Redirect|Page|null \$page
     */
    public function getHitQuery(Request \$request, \$page = null): array
    {
        \$get  = \$request->query->all();
        \$post = \$request->request->all();

        \$query = \\array_merge(\$get, \$post);

        // Set generated page url
        \$query[\x27page_url\x27] = \$this->getPageUrl(\$request, \$page);

        // get all params from the url (actual url or passed in as page_url)
        if (!empty(\$query[\x27page_url\x27])) {
            \$queryUrl = \$this->getQueryFromUrl(\$query[\x27page_url\x27]);
            \$query    = \\array_merge(\$queryUrl, \$query);
        }

        // Process clickthrough if applicable
        if (!empty(\$query[\x27ct\x27])) {
            \$query[\x27ct\x27] = \$this->decodeArrayFromUrl(\$query[\x27ct\x27]);
        }

        return \$query;
    }

    /**
     * Get array of page builder tokens from bundles subscribed PageEvents::PAGE_ON_BUILD.
     *
     * @param array|string \$requestedComponents all | tokens | abTestWinnerCriteria
     *
     * @return array
     */
    public function getBuilderComponents(?Page \$page = null, \$requestedComponents = \x27all\x27, string \$tokenFilter = \x27\x27)
    {
        \$event = new PageBuilderEvent(\$this->translator, \$page, \$requestedComponents, \$tokenFilter);
        \$this->dispatcher->dispatch(\$event, PageEvents::PAGE_ON_BUILD);

        return \$this->getCommonBuilderComponents(\$requestedComponents, \$event);
    }

    /**
     * Get number of page bounces.
     *
     * @return mixed[]
     */
    public function getBounces(Page \$page, ?\\DateTime \$fromDate = null): array
    {
        return \$this->getHitRepository()->getBounces(\$page->getId(), \$fromDate);
    }

    /**
     * Joins the page table and limits created_by to currently logged in user.
     */
    public function limitQueryToCreator(QueryBuilder &\$q): void
    {
        \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27p.id = t.page_id\x27)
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

        if (!\$flag || \x27total_and_unique\x27 == \$flag) {
            \$q = \$query->prepareTimeDataQuery(\x27page_hits\x27, \x27date_hit\x27, \$filter);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.page.show.total.visits\x27), \$data);
        }

        if (\x27unique\x27 == \$flag || \x27total_and_unique\x27 == \$flag) {
            \$q = \$query->prepareTimeDataQuery(
                \x27page_hits\x27,
                \x27date_hit\x27,
                \$filter,
                \x27distinct(t.lead_id)\x27,
                true,
                false
            );

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->loadAndBuildTimeData(\$q);
            \$chart->setDataset(\$this->translator->trans(\x27mautic.page.show.unique.visits\x27), \$data);
        }

        return \$chart->render();
    }

    /**
     * Get data for pie chart showing new vs returning leads.
     * Returning leads are even leads who visits 2 different page once.
     *
     * @return array<string, array<int|string>>
     */
    public function getUniqueVsReturningPieChartData(\\DateTime \$dateFrom, \\DateTime \$dateTo, bool \$canViewOthers = true): array
    {
        \$chart              = new PieChart();
        \$query              = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        \$filters = [
            \x27lead_id\x27 => [
                \x27expression\x27 => \x27isNotNull\x27,
            ],
            \x27date_left\x27 => [
                \x27expression\x27 => \x27isNull\x27,
            ],
            \x27redirect_id\x27 => [
                \x27expression\x27 => \x27isNull\x27,
            ],
            \x27email_id\x27 => [
                \x27expression\x27 => \x27isNull\x27,
            ],
        ];

        \$allQ               = \$query->getCountQuery(\x27page_hits\x27, \x27id\x27, \x27date_hit\x27, \$filters);

        if (!\$canViewOthers) {
            \$this->limitQueryToCreator(\$allQ);
        }

        \$allQ->resetQueryPart(\x27select\x27)->select(\x27t.lead_id\x27);
        \$allQ->groupBy(\x27t.lead_id\x27);

        // fetch all group by lead_id
        \$q  = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(*) as count\x27)
            ->from(
                sprintf(\x27(%s)\x27, \$allQ->getSQL()), \x27tt\x27
            );
        \$q->setParameters(\$allQ->getParameters());
        \$all       = \$query->fetchCount(\$q);

        // date_left is NULL more like 1 mean returned visitor
        \$allQ->having(\x27COUNT(t.id) > 1\x27);
        \$q  = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(*) as count\x27)
            ->from(
                sprintf(\x27(%s)\x27, \$allQ->getSQL()), \x27tt\x27
            );
        \$q->setParameters(\$allQ->getParameters());
        \$returning = \$query->fetchCount(\$q);

        \$unique    = \$all - \$returning;
        \$chart->setDataset(\$this->translator->trans(\x27mautic.page.unique\x27), \$unique);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.page.graph.pie.new.vs.returning.returning\x27), \$returning);

        return \$chart->render();
    }

    /**
     * Get pie chart data of dwell times.
     *
     * @param array \$filters
     * @param bool  \$canViewOthers
     */
    public function getDwellTimesPieChartData(\\DateTime \$dateFrom, \\DateTime \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        \$timesOnSite = \$this->getHitRepository()->getDwellTimeLabels();
        \$chart       = new PieChart();
        \$query       = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);

        foreach (\$timesOnSite as \$time) {
            \$q = \$query->getCountDateDiffQuery(\x27page_hits\x27, \x27date_hit\x27, \x27date_left\x27, \$time[\x27from\x27], \$time[\x27till\x27], \$filters);

            if (!\$canViewOthers) {
                \$this->limitQueryToCreator(\$q);
            }

            \$data = \$query->fetchCountDateDiff(\$q);
            \$chart->setDataset(\$time[\x27label\x27], \$data);
        }

        return \$chart->render();
    }

    /**
     * Get bar chart data of hits.
     */
    public function getDeviceGranularityData(\\DateTime \$dateFrom, \\DateTime \$dateTo, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(h.id) as count, ds.device as device\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27h\x27)
            ->join(\x27h\x27, MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27ds\x27, \x27ds.id=h.device_id\x27)
            ->orderBy(\x27device\x27, \x27DESC\x27)
            ->andWhere(\$q->expr()->gte(\x27h.date_hit\x27, \x27:date_from\x27))
            ->setParameter(\x27date_from\x27, \$dateFrom->format(\x27Y-m-d\x27))
            ->andWhere(\$q->expr()->lte(\x27h.date_hit\x27, \x27:date_to\x27))
            ->setParameter(\x27date_to\x27, \$dateTo->format(\x27Y-m-d 23:59:59\x27));
        \$q->groupBy(\x27ds.device\x27);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$chart   = new PieChart();

        if (empty(\$results)) {
            \$results[] = [
                \x27device\x27 => \$this->translator->trans(\x27mautic.report.report.noresults\x27),
                \x27count\x27  => 0,
            ];
        }

        foreach (\$results as \$result) {
            \$label = empty(\$result[\x27device\x27]) ? \$this->translator->trans(\x27mautic.core.no.info\x27) : \$result[\x27device\x27];

            \$chart->setDataset(\$label, \$result[\x27count\x27]);
        }

        return \$chart->render();
    }

    /**
     * Get a list of popular (by hits) pages.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param bool  \$canViewOthers
     */
    public function getPopularPages(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(DISTINCT t.id) AS hits, p.id, p.title, p.alias\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \x27t\x27)
            ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27p\x27, \x27p.id = t.page_id\x27)
            ->orderBy(\x27hits\x27, \x27DESC\x27)
            ->groupBy(\x27p.id\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->andWhere(\x27p.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_hit\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of pages created in a date range.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param bool  \$canViewOthers
     */
    public function getPageList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27t.id, t.title AS name, t.date_added, t.date_modified\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27pages\x27, \x27t\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->andWhere(\x27t.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get all params (e.g. UTM tags) from a url.
     */
    private function getQueryFromUrl(string \$pageUrl): array
    {
        \$query    = [];
        \$urlQuery = parse_url(\$pageUrl, PHP_URL_QUERY);

        if (empty(\$urlQuery)) {
            return \$query;
        }

        if (is_string(\$urlQuery)) {
            \$urlQueryArray = Query::parse(\$urlQuery);

            foreach (\$urlQueryArray as \$key => \$value) {
                if (is_string(\$value)) {
                    \$key         = strtolower(\$key);
                    \$query[\$key] = urldecode(\$value);
                }
            }
        }

        return \$query;
    }

    /**
     * Set UTM Tags based on the query of a page hit.
     */
    private function setUtmTags(Hit \$hit, Lead \$lead): void
    {
        // Add UTM tags entry if a UTM tag exist
        \$queryHasUtmTags = false;
        \$query           = \$hit->getQuery();
        foreach (\$query as \$key => \$value) {
            if (str_contains(\$key, \x27utm_\x27)) {
                \$queryHasUtmTags = true;
                break;
            }
        }

        if (\$queryHasUtmTags && \$lead) {
            \$utmTags = new UtmTag();
            \$utmTags->setDateAdded(\$hit->getDateHit());
            \$utmTags->setUrl(\$hit->getUrl());
            \$utmTags->setReferer(\$hit->getReferer());
            \$utmTags->setQuery(\$hit->getQuery());
            \$utmTags->setUserAgent(\$hit->getUserAgent());
            \$utmTags->setRemoteHost(\$hit->getRemoteHost());
            \$utmTags->setLead(\$lead);

            if (array_key_exists(\x27utm_campaign\x27, \$query)) {
                \$utmTags->setUtmCampaign(\$query[\x27utm_campaign\x27]);
            }
            if (array_key_exists(\x27utm_term\x27, \$query)) {
                \$utmTags->setUtmTerm(\$query[\x27utm_term\x27]);
            }
            if (array_key_exists(\x27utm_content\x27, \$query)) {
                \$utmTags->setUtmContent(\$query[\x27utm_content\x27]);
            }
            if (array_key_exists(\x27utm_medium\x27, \$query)) {
                \$utmTags->setUtmMedium(\$query[\x27utm_medium\x27]);
            }
            if (array_key_exists(\x27utm_source\x27, \$query)) {
                \$utmTags->setUtmSource(\$query[\x27utm_source\x27]);
            }

            \$repo = \$this->em->getRepository(UtmTag::class);
            \$repo->saveEntity(\$utmTags);

            \$this->leadModel->setUtmTags(\$lead, \$utmTags);
        }
    }

    private function setLeadManipulator(\$page, Hit \$hit, Lead \$lead): void
    {
        // Only save the lead and dispatch events if needed
        \$source   = \x27hit\x27;
        \$sourceId = \$hit->getId();
        if (\$page) {
            \$source   = \$page instanceof Page ? \x27page\x27 : \x27redirect\x27;
            \$sourceId = \$page->getId();
        }

        \$lead->setManipulator(
            new LeadManipulator(
                \x27page\x27,
                \$source,
                \$sourceId,
                \$hit->getUrl()
            )
        );

        \$this->leadModel->saveEntity(\$lead);
    }

    /**
     * @return mixed|string
     */
    private function getPageUrl(Request \$request, \$page)
    {
        // Default to page_url set in the query from tracking pixel and/or contactfield token
        if (\$pageURL = \$request->get(\x27page_url\x27)) {
            return \$pageURL;
        }

        if (\$page instanceof Redirect) {
            // use the configured redirect URL
            return \$page->getUrl();
        }

        // Use the current URL
        \$isPageEvent = false;
        if (str_contains(\$request->server->get(\x27REQUEST_URI\x27), \$this->router->generate(\x27mautic_page_tracker\x27))) {
            // Tracking pixel is used
            if (\$request->server->get(\x27QUERY_STRING\x27)) {
                parse_str(\$request->server->get(\x27QUERY_STRING\x27), \$query);
                \$isPageEvent = true;
            }
        } elseif (str_contains(\$request->server->get(\x27REQUEST_URI\x27), \$this->router->generate(\x27mautic_page_tracker_cors\x27))) {
            \$query       = \$request->request->all();
            \$isPageEvent = true;
        }

        if (\$isPageEvent) {
            \$pageURL = \$request->server->get(\x27HTTP_REFERER\x27);

            // if additional data were sent with the tracking pixel
            if (isset(\$query)) {
                // URL attr \x27d\x27 is encoded so let\x27s decode it first.
                \$decoded = false;
                if (isset(\$query[\x27d\x27])) {
                    // parse_str auto urldecodes
                    \$query   = \$this->decodeArrayFromUrl(\$query[\x27d\x27], false);
                    \$decoded = true;
                }

                if (is_array(\$query) && !empty(\$query)) {
                    if (isset(\$query[\x27page_url\x27])) {
                        \$pageURL = \$query[\x27page_url\x27];
                        if (!\$decoded) {
                            \$pageURL = urldecode(\$pageURL);
                        }
                    }

                    if (isset(\$query[\x27page_referrer\x27])) {
                        if (!\$decoded) {
                            \$query[\x27page_referrer\x27] = urldecode(\$query[\x27page_referrer\x27]);
                        }
                    }

                    if (isset(\$query[\x27page_language\x27])) {
                        if (!\$decoded) {
                            \$query[\x27page_language\x27] = urldecode(\$query[\x27page_language\x27]);
                        }
                    }

                    if (isset(\$query[\x27page_title\x27])) {
                        if (!\$decoded) {
                            \$query[\x27page_title\x27] = urldecode(\$query[\x27page_title\x27]);
                        }
                    }

                    if (isset(\$query[\x27tags\x27])) {
                        if (!\$decoded) {
                            \$query[\x27tags\x27] = urldecode(\$query[\x27tags\x27]);
                        }
                    }
                }
            }

            return \$pageURL;
        }

        \$pageURL = \x27http\x27;
        if (\x27on\x27 == \$request->server->get(\x27HTTPS\x27)) {
            \$pageURL .= \x27s\x27;
        }
        \$pageURL .= \x27://\x27;

        if (!in_array((int) \$request->server->get(\x27SERVER_PORT\x27, 80), [80, 8080, 443])) {
            return \$pageURL.\$request->server->get(\x27SERVER_NAME\x27).\x27:\x27.\$request->server->get(\x27SERVER_PORT\x27).
                \$request->server->get(\x27REQUEST_URI\x27);
        }

        return \$pageURL.\$request->server->get(\x27SERVER_NAME\x27).\$request->server->get(\x27REQUEST_URI\x27);
    }

    /*
     * Cleans query params saving url values.
     *
     * @param \$query array
     *
     * @return array
     */
    private function cleanQuery(array \$query): array
    {
        foreach (\$query as \$key => \$value) {
            if (filter_var(\$value, FILTER_VALIDATE_URL)) {
                \$query[\$key] = InputHelper::url(\$value);
            } else {
                \$query[\$key] = InputHelper::clean(\$value);
            }
        }

        return \$query;
    }

    /**
     * This function limits \$value to desired length.
     *
     * @param mixed \$value The string to limit or other value to return as-is
     *
     * @return mixed The limited string or the original value if not a string
     */
    private function limitString(\$value)
    {
        if (!is_string(\$value)) {
            return \$value;
        }

        if (self::MAX_FIELD_LENGTH >= mb_strwidth(\$value, self::STRING_ENCODING)) {
            return \$value;
        }

        return rtrim(mb_strimwidth(\$value, 0, self::MAX_FIELD_LENGTH, \x27\x27, self::STRING_ENCODING));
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
        return "@bundles/PageBundle/Model/PageModel.php";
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
        return new Source("", "@bundles/PageBundle/Model/PageModel.php", "/var/www/html/mautic/app/bundles/PageBundle/Model/PageModel.php");
    }
}
