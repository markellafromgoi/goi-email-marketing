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

/* @bundles/PageBundle/Controller/PublicController.php */
class __TwigTemplate_811eb80f10f6e5c7754061dd2a738534 extends Template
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

namespace Mautic\\PageBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Exception\\FileNotFoundException;
use Mautic\\CoreBundle\\Exception\\InvalidDecodedStringException;
use Mautic\\CoreBundle\\Helper\\CookieHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Helper\\TrackingPixelHelper;
use Mautic\\CoreBundle\\Helper\\UrlHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Helper\\ContactRequestHelper;
use Mautic\\LeadBundle\\Helper\\PrimaryCompanyHelper;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\Service\\DeviceTrackingService\\DeviceTrackingServiceInterface;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event\\PageDisplayEvent;
use Mautic\\PageBundle\\Event\\TrackingEvent;
use Mautic\\PageBundle\\Event\\UrlTokenReplaceEvent;
use Mautic\\PageBundle\\Helper\\PageConfig;
use Mautic\\PageBundle\\Helper\\TrackingHelper;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\Model\\RedirectModel;
use Mautic\\PageBundle\\Model\\Tracking404Model;
use Mautic\\PageBundle\\Model\\VideoModel;
use Mautic\\PageBundle\\PageEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\HttpFoundation\\Cookie;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class PublicController extends AbstractFormController
{
    /**
     * @param string \$slug
     *
     * @return Response
     *
     * @throws \\Exception
     * @throws FileNotFoundException
     */
    public function indexAction(
        Request \$request,
        ContactRequestHelper \$contactRequestHelper,
        CookieHelper \$cookieHelper,
        AnalyticsHelper \$analyticsHelper,
        AssetsHelper \$assetsHelper,
        ThemeHelper \$themeHelper,
        Tracking404Model \$tracking404Model,
        RouterInterface \$router,
        DeviceTrackingServiceInterface \$deviceTrackingService,
        PageModel \$model,
        \$slug)
    {
        /** @var Page|bool \$entity */
        \$entity = \$model->getEntityBySlugs(\$slug);

        // Do not hit preference center pages
        if (!empty(\$entity) && !\$entity->getIsPreferenceCenter()) {
            \$userAccess = \$this->security->hasEntityAccess(\x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$entity->getCreatedBy());
            \$published  = \$entity->isPublished();

            // Make sure the page is published or deny access if not
            if (!\$published && !\$userAccess) {
                // If the page has a redirect type, handle it
                if (null != \$entity->getRedirectType()) {
                    \$model->hitPage(\$entity, \$request, \$entity->getRedirectType());

                    if (\$entity->getRedirectUrl()) {
                        return \$this->redirect(\$entity->getRedirectUrl(), (int) \$entity->getRedirectType());
                    }

                    return \$this->notFound();
                }
                \$model->hitPage(\$entity, \$request, 401);

                return \$this->accessDenied();
            }

            \$lead  = null;
            \$query = null;
            if (!\$userAccess) {
                // Extract the lead from the request so it can be used to determine language if applicable
                \$query = \$model->getHitQuery(\$request, \$entity);
                \$lead  = \$contactRequestHelper->getContactFromQuery(\$query);
            }

            // Correct the URL if it doesn\x27t match up
            if (!\$request->attributes->get(\x27ignore_mismatch\x27, 0)) {
                // Make sure URLs match up
                \$url        = \$model->generateUrl(\$entity, false);
                \$requestUri = \$request->getRequestUri();

                // Remove query when comparing
                \$query = \$request->getQueryString();
                if (!empty(\$query)) {
                    \$requestUri = str_replace(\"?{\$query}\", \x27\x27, \$url);
                }

                // Redirect if they don\x27t match
                if (\$requestUri != \$url) {
                    \$model->hitPage(\$entity, \$request, 301, \$lead, \$query);

                    return \$this->redirect(\$url, 301);
                }
            }

            // Check for variants
            [\$parentVariant, \$childrenVariants] = \$entity->getVariants();

            // Is this a variant of another? If so, the parent URL should be used unless a user is logged in and previewing
            if (\$parentVariant != \$entity && !\$userAccess) {
                \$model->hitPage(\$entity, \$request, 301, \$lead, \$query);
                \$url = \$model->generateUrl(\$parentVariant, false);

                return \$this->redirect(\$url, 301);
            }

            // First determine the A/B test to display if applicable
            if (!\$userAccess) {
                // Check to see if a variant should be shown versus the parent but ignore if a user is previewing
                if (count(\$childrenVariants)) {
                    \$variants      = [];
                    \$variantWeight = 0;
                    \$totalHits     = \$entity->getVariantHits();

                    foreach (\$childrenVariants as \$id => \$child) {
                        if (\$child->isPublished()) {
                            \$variantSettings = \$child->getVariantSettings();
                            \$variants[\$id]   = [
                                \x27weight\x27 => (\$variantSettings[\x27weight\x27] / 100),
                                \x27hits\x27   => \$child->getVariantHits(),
                            ];
                            \$variantWeight += \$variantSettings[\x27weight\x27];

                            // Count translations for this variant as well
                            \$translations = \$child->getTranslations(true);
                            /** @var Page \$translation */
                            foreach (\$translations as \$translation) {
                                if (\$translation->isPublished()) {
                                    \$variants[\$id][\x27hits\x27] += (int) \$translation->getVariantHits();
                                }
                            }

                            \$totalHits += \$variants[\$id][\x27hits\x27];
                        }
                    }

                    if (count(\$variants)) {
                        // check to see if this user has already been displayed a specific variant
                        \$variantCookie = \$request->cookies->get(\x27mautic_page_\x27.\$entity->getId());

                        if (!empty(\$variantCookie)) {
                            if (isset(\$variants[\$variantCookie])) {
                                // if not the parent, show the specific variant already displayed to the visitor
                                if ((string) \$variantCookie !== (string) \$entity->getId()) {
                                    \$entity = \$childrenVariants[\$variantCookie];
                                } // otherwise proceed with displaying parent
                            }
                        } else {
                            // Add parent weight
                            \$variants[\$entity->getId()] = [
                                \x27weight\x27 => ((100 - \$variantWeight) / 100),
                                \x27hits\x27   => \$entity->getVariantHits(),
                            ];

                            // Count translations for the parent as well
                            \$translations = \$entity->getTranslations(true);
                            /** @var Page \$translation */
                            foreach (\$translations as \$translation) {
                                if (\$translation->isPublished()) {
                                    \$variants[\$entity->getId()][\x27hits\x27] += (int) \$translation->getVariantHits();
                                }
                            }
                            \$totalHits += \$variants[\$id][\x27hits\x27];

                            // determine variant to show
                            foreach (\$variants as &\$variant) {
                                \$variant[\x27weight_deficit\x27] = (\$totalHits) ? \$variant[\x27weight\x27] - (\$variant[\x27hits\x27] / \$totalHits) : \$variant[\x27weight\x27];
                            }

                            // Reorder according to send_weight so that campaigns which currently send one at a time alternate
                            uasort(
                                \$variants,
                                function (\$a, \$b): int {
                                    if (\$a[\x27weight_deficit\x27] === \$b[\x27weight_deficit\x27]) {
                                        if (\$a[\x27hits\x27] === \$b[\x27hits\x27]) {
                                            return 0;
                                        }

                                        // if weight is the same - sort by least number displayed
                                        return (\$a[\x27hits\x27] < \$b[\x27hits\x27]) ? -1 : 1;
                                    }

                                    // sort by the one with the greatest deficit first
                                    return (\$a[\x27weight_deficit\x27] > \$b[\x27weight_deficit\x27]) ? -1 : 1;
                                }
                            );

                            // find the one with the most difference from weight
                            \$useId = array_key_first(\$variants);

                            // set the cookie - 14 days
                            \$cookieHelper->setCookie(
                                \x27mautic_page_\x27.\$entity->getId(),
                                \$useId,
                                3600 * 24 * 14
                            );

                            if (\$useId != \$entity->getId()) {
                                \$entity = \$childrenVariants[\$useId];
                            }
                        }
                    }
                }

                // Now show the translation for the page or a/b test - only fetch a translation if a slug was not used
                if (\$entity->isTranslation() && empty(\$entity->languageSlug)) {
                    [\$translationParent, \$translatedEntity] = \$model->getTranslatedEntity(
                        \$entity,
                        \$lead,
                        \$request
                    );
                    \\assert(\$translatedEntity instanceof Page);

                    if (\$translationParent && \$translatedEntity !== \$entity) {
                        if (!\$request->get(\x27ntrd\x27, 0)) {
                            \$url = \$model->generateUrl(\$translatedEntity, false);
                            \$model->hitPage(\$entity, \$request, 302, \$lead, \$query);

                            return \$this->redirect(\$url, 302);
                        }
                    }
                }
            }

            // Generate contents
            \$analytics = \$analyticsHelper->getCode();

            \$BCcontent = \$entity->getContent();
            \$content   = \$entity->getCustomHtml();
            // This condition remains so the Mautic v1 themes would display the content
            if (empty(\$content) && !empty(\$BCcontent)) {
                /**
                 * @deprecated  BC support to be removed in 3.0
                 */
                \$template = \$entity->getTemplate();
                // all the checks pass so display the content
                \$content = \$entity->getContent();

                // Add the GA code to the template assets
                if (!empty(\$analytics)) {
                    \$assetsHelper->addCustomDeclaration(\$analytics);
                }

                \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/page.html.twig\x27);

                \$content = \$themeHelper->renderThemeTemplate(
                    \$logicalName,
                    [
                        \x27content\x27  => \$content,
                        \x27page\x27     => \$entity,
                        \x27template\x27 => \$template,
                        \x27public\x27   => true,
                    ]
                );
            } else {
                if (!empty(\$analytics)) {
                    \$content = str_replace(\x27</head>\x27, \$analytics.\"\\n</head>\", \$content);
                }
                if (\$entity->getNoIndex()) {
                    \$content = str_replace(\x27</head>\x27, \"<meta name=\\\"robots\\\" content=\\\"noindex\\\">\\n</head>\", \$content);
                }
            }

            \$assetsHelper->addScript(
                \$router->generate(\x27mautic_js\x27, [], UrlGeneratorInterface::ABSOLUTE_URL),
                \x27onPageDisplay_headClose\x27,
                true,
                \x27mautic_js\x27
            );

            \$event = new PageDisplayEvent((string) \$content, \$entity);
            \$this->dispatcher->dispatch(\$event, PageEvents::PAGE_ON_DISPLAY);
            \$content = \$event->getContent();

            \$model->hitPage(\$entity, \$request, Response::HTTP_OK, \$lead, \$query);

            \$response = new Response(\$content);
            if (\$request->cookies->has(\x27Blocked-Tracking\x27)) {
                \$deviceTrackingService->clearTrackingCookies();
            }

            return \$response;
        }

        if (false !== \$entity && \$tracking404Model->isTrackable()) {
            \$tracking404Model->hitPage(\$entity, \$request);
        }

        return \$this->notFound();
    }

    /**
     * @return mixed[]|JsonResponse|RedirectResponse|Response
     *
     * @throws FileNotFoundException
     */
    public function previewAction(Request \$request, PageConfig \$pageConfig, CorePermissions \$security, AnalyticsHelper \$analyticsHelper, AssetsHelper \$assetsHelper, ThemeHelper \$themeHelper, PageModel \$model, LeadModel \$leadModel, int \$id, ?string \$objectType = null)
    {
        \$page = \$model->getEntity(\$id);

        if (!\$page || !\$page->getId()) {
            return \$this->notFound();
        }

        \$contactId = (int) \$request->query->get(\x27contactId\x27);
        if (\$contactId) {
            \$contact = \$leadModel->getEntity(\$contactId);
        }
        \$draftEnabled = \$pageConfig->isDraftEnabled();
        \$analytics    = \$analyticsHelper->getCode();

        \$BCcontent     = \$page->getContent();
        \$content       = \$page->getCustomHtml();
        \$publicPreview = \$page->isPublicPreview();

        if (\x27draft\x27 === \$objectType && \$draftEnabled && \$page->hasDraft()) {
            \$content       = \$page->getDraftContent();
            \$publicPreview = \$page->getDraft()->isPublicPreview();
        }

        if ((\$security->isAnonymous() && (!\$page->isPublished() || !\$publicPreview)) || (!\$security->isAnonymous(
        ) && !\$security->hasEntityAccess(
            \x27page:pages:viewown\x27,
            \x27page:pages:viewother\x27,
            \$page->getCreatedBy()
        ))) {
            return \$this->accessDenied();
        }

        if (\$contactId && (!\$security->isAdmin() || !\$security->hasEntityAccess(
            \x27lead:leads:viewown\x27,
            \x27lead:leads:viewother\x27
        ))) {
            // disallow displaying contact information
            return \$this->accessDenied();
        }

        if (empty(\$content) && !empty(\$BCcontent)) {
            \$template = \$page->getTemplate();
            // all the checks pass so display the content
            \$content = \$page->getContent();

            // Add the GA code to the template assets
            if (!empty(\$analytics)) {
                \$assetsHelper->addCustomDeclaration(\$analytics);
            }

            \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/page.html.twig\x27);

            \$content = \$themeHelper->renderThemeTemplate(
                \$logicalName,
                [
                    \x27content\x27  => \$content,
                    \x27page\x27     => \$page,
                    \x27template\x27 => \$template,
                    \x27public\x27   => true, // @deprecated Remove in 2.0
                ]
            );
        } else {
            \$content = str_replace(\x27</head>\x27, \$analytics.\"\\n</head>\", \$content);
        }

        if (\$this->dispatcher->hasListeners(PageEvents::PAGE_ON_DISPLAY)) {
            \$event = new PageDisplayEvent(\$content, \$page, \$this->getPreferenceCenterConfig());
            if (isset(\$contact) && \$contact instanceof Lead) {
                \$event->setLead(\$contact);
            }
            \$this->dispatcher->dispatch(\$event, PageEvents::PAGE_ON_DISPLAY);
            \$content = \$event->getContent();
        }

        return new Response(\$content);
    }

    public function trackingImageAction(Request \$request, PageModel \$model): Response
    {
        \$model->hitPage(null, \$request);

        return TrackingPixelHelper::getResponse(\$request);
    }

    /**
     * @return JsonResponse
     */
    public function trackingAction(
        Request \$request,
        DeviceTrackingServiceInterface \$deviceTrackingService,
        TrackingHelper \$trackingHelper,
        ContactTracker \$contactTracker,
        PageModel \$model,
    ) {
        \$notSuccessResponse = new JsonResponse(
            [
                \x27success\x27 => 0,
            ]
        );
        if (!\$this->security->isAnonymous()) {
            return \$notSuccessResponse;
        }

        try {
            \$model->hitPage(null, \$request);
        } catch (InvalidDecodedStringException) {
            // do not track invalid ct
            return \$notSuccessResponse;
        }

        \$lead          = \$contactTracker->getContact();
        \$trackedDevice = \$deviceTrackingService->getTrackedDevice();
        \$trackingId    = (null === \$trackedDevice ? null : \$trackedDevice->getTrackingId());

        \$sessionValue   = \$trackingHelper->getCacheItem(true);

        \$event = new TrackingEvent(\$lead, \$request, \$sessionValue);
        \$this->dispatcher->dispatch(\$event, PageEvents::ON_CONTACT_TRACKED);

        return new JsonResponse(
            [
                \x27success\x27   => 1,
                \x27id\x27        => (\$lead) ? \$lead->getId() : null,
                \x27sid\x27       => \$trackingId,
                \x27device_id\x27 => \$trackingId,
                \x27events\x27    => \$event->getResponse()->all(),
            ]
        );
    }

    /**
     * @throws \\Exception
     */
    public function redirectAction(
        Request \$request,
        ContactRequestHelper \$contactRequestHelper,
        PrimaryCompanyHelper \$primaryCompanyHelper,
        IpLookupHelper \$ipLookupHelper,
        LoggerInterface \$logger,
        RedirectModel \$redirectModel,
        PageModel \$pageModel,
        \$redirectId,
    ): RedirectResponse {
        \$logger->debug(\x27Attempting to load redirect with tracking_id of: \x27.\$redirectId);

        \$redirect = \$redirectModel->getRedirectById(\$redirectId);

        \$logger->debug(\x27Executing Redirect: \x27.\$redirect);

        if (null === \$redirect || !\$redirect->isPublished(false)) {
            \$logger->debug(\x27Redirect with tracking_id of \x27.\$redirectId.\x27 not found\x27);

            \$url = (\$redirect) ? \$redirect->getUrl() : \x27n/a\x27;

            throw \$this->createNotFoundException(\$this->translator->trans(\x27mautic.core.url.error.404\x27, [\x27%url%\x27 => \$url]));
        }

        // Ensure the URL does not have encoded ampersands
        \$url = UrlHelper::decodeAmpersands(\$redirect->getUrl());

        // Get query string
        \$query = \$request->query->all();

        \$ct = null;
        // Remove click-trough parameter, so it won\x27t be duplicated later.
        if (isset(\$query[\x27ct\x27])) {
            \$ct = \$query[\x27ct\x27];
            unset(\$query[\x27ct\x27]);
        }

        // Tak on anything left to the URL
        if (count(\$query)) {
            \$url = UrlHelper::appendQueryToUrl(\$url, http_build_query(\$query));
        }

        // If the IP address is not trackable, it means it came form a configured \"do not track\" IP or a \"do not track\" user agent
        // This prevents simulated clicks from 3rd party services such as URL shorteners from simulating clicks
        \$ipAddress = \$ipLookupHelper->getIpAddress();

        \$isHitTrackable = false;
        if (null !== \$ct && \x27\x27 !== \$ct) {
            if (\$ipAddress->isTrackable()) {
                // Search replace lead fields in the URL
                try {
                    \$lead           = \$contactRequestHelper->getContactFromQuery([\x27ct\x27 => \$ct]);
                    \$isHitTrackable = \$pageModel->hitPage(\$redirect, \$request, 200, \$lead);
                } catch (InvalidDecodedStringException \$e) {
                    // Invalid ct value so we must unset it
                    // and process the request without it

                    \$logger->error(sprintf(\x27Invalid clickthrough value: %s\x27, \$ct), [\x27exception\x27 => \$e]);

                    \$request->request->remove(\x27ct\x27);
                    \$request->query->remove(\x27ct\x27);
                    \$lead           = \$contactRequestHelper->getContactFromQuery();
                    \$isHitTrackable = \$pageModel->hitPage(\$redirect, \$request, 200, \$lead);
                }

                if (\$lead) {
                    \$leadArray = \$primaryCompanyHelper->getProfileFieldsWithPrimaryCompany(\$lead);
                    \$url       = TokenHelper::findLeadTokens(\$url, \$leadArray, true);

                    // Dispatch URL token replace event to allow modifications
                    \$urlEvent = new UrlTokenReplaceEvent(\$url, \$lead, null);
                    \$this->dispatcher->dispatch(\$urlEvent);
                    \$url = \$urlEvent->getContent();
                }
            }

            if (str_contains(\$url, \$this->generateUrl(\x27mautic_asset_download\x27))) {
                if (str_contains(\$url, \x27?\x27)) {
                    \$url .= \x27&ct=\x27.\$ct;
                } else {
                    \$url .= \x27?ct=\x27.\$ct;
                }
            }
        }

        \$url = UrlHelper::sanitizeAbsoluteUrl(\$url);

        if (!UrlHelper::isValidUrl(\$url)) {
            throw \$this->createNotFoundException(\$this->translator->trans(\x27mautic.core.url.error.404\x27, [\x27%url%\x27 => \$url]));
        }

        \$response =  \$this->redirect(\$url);
        \$response->headers->setCookie(new Cookie(\x27Blocked-Tracking\x27, (string) !\$isHitTrackable, strtotime(\x27now + 15 seconds\x27)));

        return \$response;
    }

    /**
     * Track video views.
     */
    public function hitVideoAction(Request \$request, VideoModel \$model): JsonResponse|Response
    {
        // Only track XMLHttpRequests, because the hit should only come from there
        if (\$request->isXmlHttpRequest()) {
            try {
                \$model->hitVideo(\$request);
            } catch (\\Exception) {
                return new JsonResponse([\x27success\x27 => false]);
            }

            return new JsonResponse([\x27success\x27 => true]);
        }

        return new Response();
    }

    /**
     * Get the ID of the currently tracked Contact.
     */
    public function getContactIdAction(DeviceTrackingServiceInterface \$trackedDeviceService, ContactTracker \$contactTracker): JsonResponse
    {
        \$data = [];
        if (\$this->security->isAnonymous()) {
            \$lead          = \$contactTracker->getContact();
            \$trackedDevice = \$trackedDeviceService->getTrackedDevice();
            \$trackingId    = (null === \$trackedDevice ? null : \$trackedDevice->getTrackingId());
            \$data          = [
                \x27id\x27        => (\$lead) ? \$lead->getId() : null,
                \x27sid\x27       => \$trackingId,
                \x27device_id\x27 => \$trackingId,
            ];
        }

        return new JsonResponse(\$data);
    }

    /**
     * @return array<string,bool>
     */
    private function getPreferenceCenterConfig(): array
    {
        return [
            \x27showContactFrequency\x27         => \$this->coreParametersHelper->get(\x27show_contact_frequency\x27),
            \x27showContactPauseDates\x27        => \$this->coreParametersHelper->get(\x27show_contact_pause_dates\x27),
            \x27showContactPreferredChannels\x27 => \$this->coreParametersHelper->get(\x27show_contact_preferred_channels\x27),
            \x27showContactCategories\x27        => \$this->coreParametersHelper->get(\x27show_contact_categories\x27),
            \x27showContactSegments\x27          => \$this->coreParametersHelper->get(\x27show_contact_segments\x27),
        ];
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
        return "@bundles/PageBundle/Controller/PublicController.php";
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
        return new Source("", "@bundles/PageBundle/Controller/PublicController.php", "/var/www/html/mautic/app/bundles/PageBundle/Controller/PublicController.php");
    }
}
