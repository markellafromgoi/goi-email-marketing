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

/* @bundles/EmailBundle/Controller/PublicController.php */
class __TwigTemplate_466447676db2692a454e0f3b520fb01b extends Template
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

namespace Mautic\\EmailBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Helper\\TrackingPixelHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\EmailBundle\\Event\\TransportWebhookEvent;
use Mautic\\EmailBundle\\Helper\\EmailConfig;
use Mautic\\EmailBundle\\Helper\\MailHashHelper;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\LeadBundle\\Controller\\FrequencyRuleTrait;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Helper\\FakeContactHelper;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\MessengerBundle\\Message\\EmailHitNotification;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event\\PageDisplayEvent;
use Mautic\\PageBundle\\EventListener\\BuilderSubscriber;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\PageEvents;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Messenger\\MessageBusInterface;
use Symfony\\Contracts\\Translation\\LocaleAwareInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class PublicController extends CommonFormController
{
    use FrequencyRuleTrait;

    /**
     * @return Response
     */
    public function indexAction(Request \$request, AnalyticsHelper \$analyticsHelper, \$idHash)
    {
        /** @var EmailModel \$model */
        \$model = \$this->getModel(\x27email\x27);
        \$stat  = \$model->getEmailStatus(\$idHash);

        if (!empty(\$stat)) {
            if (\$this->security->isAnonymous()) {
                \$model->hitEmail(\$stat, \$request, true);
            }

            \$tokens = \$stat->getTokens();
            if (is_array(\$tokens)) {
                // Override tracking_pixel so as to not cause a double hit
                \$tokens[\x27{tracking_pixel}\x27] = MailHelper::getBlankPixel();
            }

            if (\$copy = \$stat->getStoredCopy()) {
                \$subject = \$copy->getSubject();
                \$content = \$copy->getBody();

                // Replace tokens
                if (is_array(\$tokens)) {
                    \$content = str_ireplace(array_keys(\$tokens), \$tokens, \$content);
                    \$subject = str_ireplace(array_keys(\$tokens), \$tokens, \$subject);
                }
            } else {
                \$subject = \x27\x27;
                \$content = \x27\x27;
            }

            \$content = \$analyticsHelper->addCode(\$content);

            // Add subject as title
            if (!empty(\$subject)) {
                if (str_contains(\$content, \x27<title></title>\x27)) {
                    \$content = str_replace(\x27<title></title>\x27, \"<title>\$subject</title>\", \$content);
                } elseif (!str_contains(\$content, \x27<title>\x27)) {
                    \$content = str_replace(\x27<head>\x27, \"<head>\\n<title>\$subject</title>\", \$content);
                }
            }

            return new Response(\$content);
        }

        return \$this->notFound();
    }

    public function trackingImageAction(
        Request \$request,
        MessageBusInterface \$messageBus,
        LoggerInterface \$logger,
        string \$idHash,
    ): Response {
        try {
            \$messageBus->dispatch(new EmailHitNotification(\$idHash, \$request));
        } catch (\\Exception \$exception) {
            \$logger->error(\$exception->getMessage(), [\x27idHash\x27 => \$idHash]);
            \$emailModel = \$this->getModel(\x27email\x27);
            assert(\$emailModel instanceof EmailModel);

            \$emailModel->hitEmail(\$idHash, \$request);
        }

        return TrackingPixelHelper::getResponse(\$request);
    }

    /**
     * @return Response
     *
     * @throws \\Exception
     * @throws \\Mautic\\CoreBundle\\Exception\\FileNotFoundException
     */
    public function unsubscribeAction(Request \$request, ContactTracker \$contactTracker, EmailModel \$model, LeadModel \$leadModel, FormModel \$formModel, PageModel \$pageModel, MailHashHelper \$mailHash, ThemeHelper \$themeHelper, \$idHash, ?string \$urlEmail = null, ?string \$secretHash = null)
    {
        \$stat                   = \$model->getEmailStatus(\$idHash);
        \$message                = \x27\x27;
        \$email                  = null;
        \$lead                   = null;
        \$template               = null;
        \$session                = \$request->getSession();
        \$isOneClickUnsubscribe  = \$request->isMethod(Request::METHOD_POST) && \x27One-Click\x27 === \$request->get(\x27List-Unsubscribe\x27);
        \$isUnsubscribeAll       = \$request->get(\x27unsubscribe_all\x27);
        \$showContactPreferences = \$this->coreParametersHelper->get(\x27show_contact_preferences\x27);

        if (!empty(\$stat)) {
            if (\$isOneClickUnsubscribe) {
                // RFC 8058 One-Click unsubscribe
                \$unsubscribeComment = \$this->translator->trans(\x27mautic.email.dnc.unsubscribed\x27);
                \$model->setDoNotContact(\$stat, \$unsubscribeComment, DoNotContact::UNSUBSCRIBED);

                return new Response(\$this->translator->trans(\x27mautic.lead.do.not.contact_unsubscribed\x27));
            }

            \$email = \$stat->getEmail();
        }

        \$isCorrectHash = \$secretHash && \$urlEmail && \$mailHash->getEmailHash(\$urlEmail) === \$secretHash;

        if (\$email) {
            \$template = \$email->getTemplate();
            if (\x27mautic_code_mode\x27 === \$template) {
                // Use system default
                \$template = null;
            }

            /** @var \\Mautic\\FormBundle\\Entity\\Form \$unsubscribeForm */
            \$unsubscribeForm = \$email->getUnsubscribeForm();
            if (null != \$unsubscribeForm && \$unsubscribeForm->isPublished()) {
                \$formTemplate = \$unsubscribeForm->getTemplate();
                \$formContent  = \x27<div class=\"mautic-unsubscribeform\">\x27.\$formModel->getContent(\$unsubscribeForm).\x27</div>\x27;
            }
        } else {
            if (\$isOneClickUnsubscribe) {
                return new Response(\$this->translator->trans(\x27mautic.email.stat_record.not_found\x27), Response::HTTP_NOT_FOUND);
            }
        }

        if (empty(\$template) && empty(\$formTemplate)) {
            \$template = \$this->coreParametersHelper->get(\x27theme\x27);
        } elseif (!empty(\$formTemplate)) {
            \$template = \$formTemplate;
        }

        \$theme = \$themeHelper->getTheme(\$template);
        if (\$theme->getTheme() != \$template) {
            \$template = \$theme->getTheme();
        }
        \$contentTemplate = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/message.html.twig\x27);
        if (!empty(\$stat) || \$isCorrectHash) {
            \$successSessionName = \x27mautic.email.prefscenter.success\x27;

            if (!empty(\$stat) && \$lead = \$stat->getLead()) {
                // Set the lead as current lead
                \$contactTracker->setTrackedContact(\$lead);

                // Set lead lang
                if (\$language = \$lead->getPreferredLocale()) {
                    \$this->translator->setLocale(\$language);
                }

                // Add contact ID to the session name in case more contacts
                // share the same session/device and the contact is known.
                \$successSessionName .= \".{\$lead->getId()}\";
            } elseif (empty(\$stat)) {
                \$leadRepo = \$leadModel->getRepository();
                \$contacts = \$leadRepo->getContactsByEmail(\$urlEmail);
                \$lead     = null;
                if (is_array(\$contacts) && count(\$contacts) > 0) {
                    \$lead  = array_pop(\$contacts);
                } else {
                    \$message = \$this->translator->trans(\x27mautic.email.stat_record.not_found\x27);
                }
            }

            if (!\$showContactPreferences || \$isUnsubscribeAll) {
                if (!empty(\$stat)) {
                    \$message = \$this->getUnsubscribeMessage(\$idHash, \$model, \$stat, \$this->translator);
                } elseif (\$lead && \$lead instanceof Lead) {
                    \$message = \$this->getUnsubscribeMessageLead(\$idHash, \$model, \$lead, \$this->translator, \$urlEmail);
                }
            } elseif (\$lead) {
                \$params = [\x27idHash\x27 => \$idHash, \x27urlEmail\x27 => \$urlEmail];

                if (\$urlEmail) {
                    \$params[\x27secretHash\x27] = \$mailHash->getEmailHash(\$urlEmail);
                }

                \$action         = \$this->generateUrl(\x27mautic_email_unsubscribe\x27, \$params);
                \$viewParameters = [
                    \x27lead\x27                         => \$lead,
                    \x27idHash\x27                       => \$idHash,
                    \x27showContactFrequency\x27         => \$this->coreParametersHelper->get(\x27show_contact_frequency\x27),
                    \x27showContactPauseDates\x27        => \$this->coreParametersHelper->get(\x27show_contact_pause_dates\x27),
                    \x27showContactPreferredChannels\x27 => \$this->coreParametersHelper->get(\x27show_contact_preferred_channels\x27),
                    \x27showContactCategories\x27        => \$this->coreParametersHelper->get(\x27show_contact_categories\x27),
                    \x27showContactSegments\x27          => \$this->coreParametersHelper->get(\x27show_contact_segments\x27),
                    \x27dncUrl\x27                       => \$this->generateUrl(\x27mautic_email_unsubscribe_all\x27, \$params),
                ];

                if (\$session->get(\$successSessionName)) {
                    \$viewParameters[\x27successMessage\x27] = \$this->translator->trans(\x27mautic.email.preferences_center_success_message.text\x27);
                }

                \$form = \$this->getFrequencyRuleForm(\$lead, \$viewParameters, \$data, true, \$action, true);
                if (true === \$form) {
                    \$session->set(\$successSessionName, 1);

                    return \$this->postActionRedirect(
                        [
                            \x27returnUrl\x27       => \$action,
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$contentTemplate,
                        ]
                    );
                }
                // success message should not persist on page refresh
                \$session->set(\$successSessionName, 0);

                \$formView = \$form->createView();
                /** @var Page \$prefCenter */
                if (\$email && (\$prefCenter = \$email->getPreferenceCenter()) && \$prefCenter->getIsPreferenceCenter()) {
                    // Set the page language if there is no lead preferred locale
                    if (empty(\$language) && \$language = \$prefCenter->getLanguage()) {
                        \$this->translator->setLocale(\$language);
                    }

                    \$html = \$prefCenter->getCustomHtml();
                    // check if tokens are present
                    if (str_contains(\$html, BuilderSubscriber::saveprefsRegex)) {
                        // set custom tag to inject end form
                        // update show pref center tokens by looking for their presence in the html
                        \$showParameters  = \$this->buildShowParametersBasedOnContent(\$html, \$viewParameters);
                        \$eventParameters = array_merge(
                            \$viewParameters,
                            \$showParameters,
                            [
                                \x27form\x27       => \$formView,
                                \x27startform\x27  => \$this->renderView(\x27@MauticCore/Default/form.html.twig\x27, [\x27form\x27 => \$formView]),
                                \x27custom_tag\x27 => \x27<a name=\"end-\x27.\$formView->vars[\x27id\x27].\x27\"></a>\x27,
                            ]
                        );

                        \$event = new PageDisplayEvent(\$html, \$prefCenter, \$eventParameters);
                        \$this->dispatcher->dispatch(\$event, PageEvents::PAGE_ON_DISPLAY);

                        \$html = \$event->getContent();
                        \$session->remove(\$successSessionName);

                        \$html = preg_replace(
                            \x27/\x27.BuilderSubscriber::identifierToken.\x27/\x27,
                            \$lead->getPrimaryIdentifier(),
                            \$html
                        );
                        \$pageModel->hitPage(\$prefCenter, \$request, 200, \$lead);
                    } else {
                        unset(\$html);
                    }
                }

                if (empty(\$html)) {
                    \$html = \$this->render(
                        \x27@MauticEmail/Lead/preference_options.html.twig\x27,
                        array_merge(
                            \$viewParameters,
                            [
                                \x27form\x27         => \$formView,
                                \x27currentRoute\x27 => \$this->generateUrl(
                                    \x27mautic_contact_action\x27,
                                    [
                                        \x27objectAction\x27 => \x27contactFrequency\x27,
                                        \x27objectId\x27     => \$lead->getId(),
                                    ]
                                ),
                            ]
                        )
                    )->getContent();
                }
                \$message = \$html;
            }
        } else {
            \$message = \$this->translator->trans(\x27mautic.email.stat_record.not_found\x27);
        }

        \$config = \$theme->getConfig();

        \$viewParams = [
            \x27email\x27    => \$email,
            \x27lead\x27     => \$lead,
            \x27template\x27 => \$template,
            \x27message\x27  => \$message,
        ];

        if (!empty(\$formContent)) {
            \$viewParams[\x27content\x27] = \$formContent;
            if (in_array(\x27form\x27, \$config[\x27features\x27])) {
                \$contentTemplate = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/form.html.twig\x27);
            } else {
                \$viewParams[\x27content\x27] = \x27\x27;
                \$viewParams[\x27message\x27] = \$message.\$formContent;
            }
        }

        return new Response(\$themeHelper->renderThemeTemplate(\$contentTemplate, \$viewParams));
    }

    public function unsubscribeAllAction(Request \$request, string \$idHash, ?string \$urlEmail = null, ?string \$secretHash = null): Response
    {
        \$request->attributes->set(\x27unsubscribe_all\x27, 1);

        return \$this->forward(static::class.\x27::unsubscribeAction\x27, [
            \x27request\x27    => \$request,
            \x27idHash\x27     => \$idHash,
            \x27urlEmail\x27   => \$urlEmail,
            \x27secretHash\x27 => \$secretHash,
        ]);
    }

    /**
     * @throws \\Exception
     * @throws \\Mautic\\CoreBundle\\Exception\\FileNotFoundException
     */
    public function resubscribeAction(ContactTracker \$contactTracker, EmailModel \$model, MailHashHelper \$mailHash, ThemeHelper \$themeHelper, AssetsHelper \$assetsHelper, AnalyticsHelper \$analyticsHelper, \$idHash): Response
    {
        \$stat = \$model->getEmailStatus(\$idHash);

        if (!empty(\$stat)) {
            \$email = \$stat->getEmail();
            \$lead  = \$stat->getLead();

            if (\$lead) {
                // Set the lead as current lead
                \$contactTracker->setTrackedContact(\$lead);

                if (!\$this->translator instanceof LocaleAwareInterface) {
                    throw new \\LogicException(sprintf(\x27\$this->translator must be an instance of \"%s\"\x27, LocaleAwareInterface::class));
                }

                // Set lead lang
                if (\$lead->getPreferredLocale()) {
                    \$this->translator->setLocale(\$lead->getPreferredLocale());
                }
            }

            \$model->removeDoNotContact(\$stat->getEmailAddress());

            \$message         = \$this->coreParametersHelper->get(\x27resubscribe_message\x27);
            \$toEmail         = \$stat->getEmailAddress();
            \$unsubscribeHash = \$mailHash->getEmailHash(\$toEmail);

            if (!\$message) {
                \$message = \$this->translator->trans(
                    \x27mautic.email.resubscribed.success\x27,
                    [
                        \x27%unsubscribeUrl%\x27 => \x27|URL|\x27,
                        \x27%email%\x27          => \x27|EMAIL|\x27,
                    ]
                );
            }
            \$message = str_replace(
                [
                    \x27|URL|\x27,
                    \x27|EMAIL|\x27,
                ],
                [
                    \$this->generateUrl(\x27mautic_email_unsubscribe\x27, [\x27idHash\x27 => \$idHash, \x27urlEmail\x27 => \$toEmail, \x27secretHash\x27 => \$unsubscribeHash]),
                    \$stat->getEmailAddress(),
                ],
                \$message
            );
        } else {
            \$email   = \$lead   = false;
            \$message = \$this->translator->trans(\x27mautic.email.stat_record.not_found\x27);
        }

        \$template = (!empty(\$email) && \x27mautic_code_mode\x27 !== \$email->getTemplate()) ? \$email->getTemplate() : \$this->coreParametersHelper->get(\x27theme\x27);

        \$theme = \$themeHelper->getTheme(\$template);

        if (\$theme->getTheme() != \$template) {
            \$template = \$theme->getTheme();
        }

        // Ensure template still exists
        \$theme = \$themeHelper->getTheme(\$template);
        if (empty(\$theme) || \$theme->getTheme() !== \$template) {
            \$template = \$this->coreParametersHelper->get(\x27theme\x27);
        }

        \$analytics = \$analyticsHelper->getCode();

        if (!empty(\$analytics)) {
            \$assetsHelper->addCustomDeclaration(\$analytics);
        }

        \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/message.html.twig\x27);

        return new Response(\$themeHelper->renderThemeTemplate(
            \$logicalName,
            [
                \x27message\x27  => \$message,
                \x27type\x27     => \x27notice\x27,
                \x27email\x27    => \$email,
                \x27lead\x27     => \$lead,
                \x27template\x27 => \$template,
            ]
        ));
    }

    /**
     * Handles mailer transport webhook post.
     */
    public function mailerCallbackAction(Request \$request): Response
    {
        \$event = new TransportWebhookEvent(\$request);
        \$this->dispatcher->dispatch(\$event, EmailEvents::ON_TRANSPORT_WEBHOOK);

        return \$event->getResponse() ?? new Response(\x27No email transport that could process this callback was found\x27, Response::HTTP_NOT_FOUND);
    }

    /**
     * Preview email.
     *
     * @return Response
     */
    public function previewAction(
        AnalyticsHelper \$analyticsHelper,
        ThemeHelper \$themeHelper,
        AssetsHelper \$assetsHelper,
        EmailConfig \$emailConfig,
        EmailModel \$model,
        Request \$request,
        LeadModel \$leadModel,
        FakeContactHelper \$fakeLeadHelper,
        string \$objectId,
        ?string \$objectType = null,
    ) {
        \$contactId   = (int) \$request->query->get(\x27contactId\x27);
        \$emailEntity = \$model->getEntity(\$objectId);

        if (null === \$emailEntity) {
            return \$this->notFound();
        }

        \$publicPreview = \$emailEntity->isPublicPreview();
        \$draftEnabled  = \$emailConfig->isDraftEnabled();
        if (\x27draft\x27 === \$objectType && \$draftEnabled && \$emailEntity->hasDraft()) {
            \$publicPreview = \$emailEntity->getDraft()->isPublicPreview();
        }

        if (
            (\$this->security->isAnonymous() && !\$publicPreview)
            || (!\$this->security->isAnonymous()
                && !\$this->security->hasEntityAccess(
                    \x27email:emails:viewown\x27,
                    \x27email:emails:viewother\x27,
                    \$emailEntity->getCreatedBy()
                ))
        ) {
            return \$this->accessDenied();
        }

        // bogus ID
        if (\$contactId && (
            !\$this->security->isAdmin()
            && !\$this->security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27)
        )
        ) {
            // disallow displaying contact information
            \$contactId = null;
        }

        // bogus ID
        \$idHash = \x27xxxxxxxxxxxxxx\x27;

        \$BCcontent = \$emailEntity->getContent();
        \$content   = \$emailEntity->getCustomHtml();

        if (\x27draft\x27 === \$objectType && \$draftEnabled && \$emailEntity->hasDraft()) {
            \$content = \$emailEntity->getDraftContent();
        }

        if (empty(\$content) && !empty(\$BCcontent)) {
            \$template = \$emailEntity->getTemplate();

            \$assetsHelper->addCustomDeclaration(\x27<meta name=\"robots\" content=\"noindex\">\x27);

            \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/email.html.twig\x27);

            \$content = \$themeHelper->renderThemeTemplate(
                \$logicalName,
                [
                    \x27inBrowser\x27 => true,
                    \x27content\x27   => \$emailEntity->getContent(),
                    \x27email\x27     => \$emailEntity,
                    \x27lead\x27      => null,
                    \x27template\x27  => \$template,
                ]
            );
        }

        // Override tracking_pixel
        \$tokens = [\x27{tracking_pixel}\x27 => \x27\x27];

        // Prepare contact
        if (\$contactId) {
            // We have one from request parameter
            /** @var LeadModel \$leadModel */
            \$contact = \$leadModel->getRepository()->getLead(\$contactId);
            \$contact = \$model->enrichedContactWithCompanies(\$contact);
        } else {
            // Make fake contact.
            /** @var FakeContactHelper \$fakeLeadHelper */
            \$contact = \$fakeLeadHelper->prepareFakeContactWithPrimaryCompany();
        }
        // Generate and replace tokens
        \$event = new EmailSendEvent(
            null,
            [
                \x27content\x27      => \$content,
                \x27email\x27        => \$emailEntity,
                \x27idHash\x27       => \$idHash,
                \x27tokens\x27       => \$tokens,
                \x27internalSend\x27 => true,
                \x27lead\x27         => \$contact,
            ]
        );
        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_DISPLAY);

        \$content = \$event->getContent(true);

        if (\$this->security->isAnonymous()) {
            \$content = \$analyticsHelper->addCode(\$content);
        }

        return new Response(\$content);
    }

    /**
     * @throws \\Exception
     */
    private function doTracking(Request \$request, IntegrationHelper \$integrationHelper, MailHelper \$mailer, LoggerInterface \$mauticLogger, \$integration): void
    {
        \$logger = \$mauticLogger;

        // if additional data were sent with the tracking pixel
        \$query_string = \$request->server->get(\x27QUERY_STRING\x27);
        if (!\$query_string) {
            \$logger->log(\x27error\x27, \$integration.\x27: query string is not available\x27);

            return;
        }

        if (str_starts_with(\$query_string, \x27r=\x27)) {
            \$query_string = substr(\$query_string, strpos(\$query_string, \x27?\x27) + 1);
        } // remove route variable

        parse_str(\$query_string, \$query);

        // URL attr \x27d\x27 is encoded so let\x27s decode it first.
        if (!isset(\$query[\x27d\x27], \$query[\x27sig\x27])) {
            \$logger->log(\x27error\x27, \$integration.\x27: query variables are not found\x27);

            return;
        }

        // get secret from plugin settings
        \$myIntegration = \$integrationHelper->getIntegrationObject(\$integration);

        if (!\$myIntegration) {
            \$logger->log(\x27error\x27, \$integration.\x27: integration not found\x27);

            return;
        }
        \$keys = \$myIntegration->getDecryptedApiKeys();

        // generate signature
        \$salt = \$keys[\x27secret\x27];
        if (!str_contains(\$salt, \x27\$1\$\x27)) {
            \$salt = \x27\$1\$\x27.\$salt;
        } // add MD5 prefix
        \$cr    = crypt(urlencode(\$query[\x27d\x27]), \$salt);
        \$mySig = hash(\x27crc32b\x27, \$cr); // this hash type is used in c#

        // compare signatures
        if (hash_equals(\$mySig, \$query[\x27sig\x27])) {
            // decode and parse query variables
            \$b64 = base64_decode(\$query[\x27d\x27]);
            \$gz  = gzdecode(\$b64);
            parse_str(\$gz, \$query);
        } else {
            // signatures don\x27t match: stop
            \$logger->log(\x27error\x27, \$integration.\x27: signatures don\\\x27t match\x27);

            unset(\$query);
        }

        if (empty(\$query) || !isset(\$query[\x27email\x27], \$query[\x27subject\x27], \$query[\x27body\x27])) {
            \$logger->log(\x27error\x27, \$integration.\x27: query variables are empty\x27);

            return;
        }

        if (MAUTIC_ENV === \x27dev\x27) {
            \$logger->log(\x27error\x27, \$integration.\x27: \x27.json_encode(\$query, JSON_PRETTY_PRINT));
        }

        /** @var EmailModel \$model */
        \$model = \$this->getModel(\x27email\x27);

        // email is a semicolon delimited list of emails
        \$emails    = explode(\x27;\x27, \$query[\x27email\x27]);
        \$leadModel = \$this->getModel(\x27lead\x27);
        \\assert(\$leadModel instanceof LeadModel);
        \$repo = \$leadModel->getRepository();

        foreach (\$emails as \$email) {
            \$lead = \$repo->getLeadByEmail(\$email);
            if (null === \$lead) {
                \$lead = \$this->createLead(\$email, \$repo);
                if (null === \$lead) {
                    continue;
                }
            }

            \$idHash = hash(\x27crc32\x27, \$email.\$query[\x27body\x27]);
            \$idHash = substr(\$idHash.\$idHash, 0, 13); // 13 bytes length

            \$stat = \$model->getEmailStatus(\$idHash);

            // stat doesn\x27t exist, create one
            if (null === \$stat) {
                \$lead[\x27email\x27] = \$email; // needed for stat
                \$stat          = \$this->addStat(\$mailer, \$lead, \$email, \$query, \$idHash);
            }

            \$stat->setSource(\x27email.client\x27);

            if (\$stat || \x27Outlook\x27 !== \$integration) { // Outlook requests the tracking gif on send
                \$model->hitEmail(\$idHash, \$request); // add email event
            }
        }
    }

    public function pluginTrackingGifAction(Request \$request, IntegrationHelper \$integrationHelper, MailHelper \$mailer, LoggerInterface \$mauticLogger, \$integration): Response
    {
        \$this->doTracking(\$request, \$integrationHelper, \$mailer, \$mauticLogger, \$integration);

        return TrackingPixelHelper::getResponse(\$request); // send gif
    }

    private function addStat(MailHelper \$mailer, \$lead, \$email, \$query, \$idHash): ?Stat
    {
        if (null !== \$lead) {
            // To lead
            \$mailer->addTo(\$email);

            // sanitize variables to prevent malicious content
            \$from = filter_var(\$query[\x27from\x27], FILTER_SANITIZE_EMAIL);
            \$mailer->setFrom(\$from, \x27\x27);

            // Set Content
            \$body = htmlspecialchars(filter_var(\$query[\x27body\x27], FILTER_FLAG_STRIP_HIGH));
            \$mailer->setBody(\$body);
            \$mailer->parsePlainText(\$body);

            // Set lead
            \$mailer->setLead(\$lead);
            \$mailer->setIdHash(\$idHash);

            \$subject = htmlspecialchars(filter_var(\$query[\x27subject\x27], FILTER_FLAG_STRIP_HIGH));
            \$mailer->setSubject(\$subject);

            return \$mailer->createEmailStat();
        }

        return null;
    }

    private function createLead(\$email, \$repo): ?Lead
    {
        \$model = \$this->getModel(\x27lead.lead\x27);
        \\assert(\$model instanceof LeadModel);
        \$lead  = \$model->getEntity();
        // set custom field values
        \$data = [\x27email\x27 => \$email];
        \$model->setFieldValues(\$lead, \$data, true);
        // create lead
        \$model->saveEntity(\$lead);

        // return entity
        return \$repo->getLeadByEmail(\$email);
    }

    public function getUnsubscribeMessage(\$idHash, \$model, \$stat, \$translator): string
    {
        \$model->setDoNotContact(\$stat, \$translator->trans(\x27mautic.email.dnc.unsubscribed\x27), DoNotContact::UNSUBSCRIBED);

        return \$this->getUnsubscribeText(\$translator, \$stat->getEmailAddress(), \$idHash);
    }

    public function getUnsubscribeMessageLead(string \$idHash, EmailModel \$model, Lead \$lead, TranslatorInterface \$translator, string \$urlEmail): string
    {
        \$model->setDoNotContactLead(\$lead, \$translator->trans(\x27mautic.email.dnc.unsubscribed\x27), DoNotContact::UNSUBSCRIBED);

        return \$this->getUnsubscribeText(\$translator, \$urlEmail, \$idHash);
    }

    private function getUnsubscribeText(TranslatorInterface \$translator, string \$email, string \$idHash): string
    {
        \$message = \$this->coreParametersHelper->get(\x27unsubscribe_message\x27);
        if (!\$message) {
            \$message = \$translator->trans(
                \x27mautic.email.unsubscribed.success\x27,
                [
                    \x27%resubscribeUrl%\x27 => \x27|URL|\x27,
                    \x27%email%\x27          => \x27|EMAIL|\x27,
                ]
            );
        }

        return str_replace(
            [
                \x27|URL|\x27,
                \x27|EMAIL|\x27,
            ],
            [
                \$this->generateUrl(\x27mautic_email_resubscribe\x27, [\x27idHash\x27 => \$idHash]),
                \$email,
            ],
            \$message
        );
    }

    /**
     * The \$viewParameters here have already been used to build the \$form.
     * Fields that are set to show based on the app configuration are part
     * of the form. If the field is not configured to show, but a token exists
     * for that field in the content, then we need to keep the configuration
     * value instead of letting the content determine if it should show. This
     * is because of what was stated above - fields that are not configured to
     * to show are not part of the form. Attempting to render them will result
     * in an error.
     *
     * @param mixed[] \$viewParameters
     *
     * @return mixed[]
     */
    private function buildShowParametersBasedOnContent(string \$content, array \$viewParameters): array
    {
        /*
         * Since we\x27re going to be merging this with the \$viewParameters, filter out `true` values. We do not
         * want to change a configured value from `false` to `true` because a value of `false` in the \$viewParameters
         * means that the field is not configured to show and therefore is not part of the form. Attempting to
         * render that field just because a token for it exists will result in an error.
         */
        \$showParamsBasedOnContent = array_filter([
            \x27showContactFrequency\x27         => str_contains(\$content, BuilderSubscriber::channelfrequency),
            \x27showContactSegments\x27          => str_contains(\$content, BuilderSubscriber::segmentListRegex),
            \x27showContactCategories\x27        => str_contains(\$content, BuilderSubscriber::categoryListRegex),
            \x27showContactPreferredChannels\x27 => str_contains(\$content, BuilderSubscriber::preferredchannel),
        ], fn (bool \$value) =>!\$value);

        \$showParamsBasedOnConfiguration = array_filter(\$viewParameters, fn (\$key) => str_starts_with(\$key, \x27show\x27), ARRAY_FILTER_USE_KEY);

        return array_merge(\$showParamsBasedOnConfiguration, \$showParamsBasedOnContent);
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
        return "@bundles/EmailBundle/Controller/PublicController.php";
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
        return new Source("", "@bundles/EmailBundle/Controller/PublicController.php", "/var/www/html/mautic/app/bundles/EmailBundle/Controller/PublicController.php");
    }
}
