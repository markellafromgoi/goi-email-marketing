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

/* @bundles/EmailBundle/EventListener/BuilderSubscriber.php */
class __TwigTemplate_4e62c1b9ad3a9f286fefc322c29ea482 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Doctrine\\Persistence\\Mapping\\MappingException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\EmojiHelper;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Event\\EmailBuilderEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\EmailBundle\\Helper\\MailHashHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\PageBundle\\Entity\\Redirect;
use Mautic\\PageBundle\\Entity\\Trackable;
use Mautic\\PageBundle\\Model\\RedirectModel;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class BuilderSubscriber implements EventSubscriberInterface
{
    /**
     * @var array<string, array{array{string, string}, Trackable[]|Redirect[]}>
     */
    private array \$convertedContent = [];

    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private EmailModel \$emailModel,
        private TrackableModel \$pageTrackableModel,
        private RedirectModel \$pageRedirectModel,
        private TranslatorInterface \$translator,
        private MailHashHelper \$mailHash,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_BUILD => [\x27onEmailBuild\x27, 0],
            EmailEvents::EMAIL_ON_SEND  => [
                [\x27fixEmailAccessibility\x27, 10000],
                [\x27onEmailGenerate\x27, 0],
                // Ensure this is done last in order to catch all tokenized URLs
                [\x27convertUrlsToTokens\x27, -9999],
            ],
            EmailEvents::EMAIL_ON_DISPLAY => [
                [\x27fixEmailAccessibility\x27, 10000],
                [\x27onEmailGenerate\x27, 0],
                // Ensure this is done last in order to catch all tokenized URLs
                [\x27convertUrlsToTokens\x27, -9999],
            ],
        ];
    }

    public function onEmailBuild(EmailBuilderEvent \$event): void
    {
        if (\$event->abTestWinnerCriteriaRequested()) {
            // add AB Test Winner Criteria
            \$openRate = [
                \x27group\x27    => \x27mautic.email.stats\x27,
                \x27label\x27    => \x27mautic.email.abtest.criteria.open\x27,
                \x27event\x27    => EmailEvents::ON_DETERMINE_OPEN_RATE_WINNER,
            ];
            \$event->addAbTestWinnerCriteria(\x27email.openrate\x27, \$openRate);

            \$clickThrough = [
                \x27group\x27    => \x27mautic.email.stats\x27,
                \x27label\x27    => \x27mautic.email.abtest.criteria.clickthrough\x27,
                \x27event\x27    => EmailEvents::ON_DETERMINE_CLICKTHROUGH_RATE_WINNER,
            ];
            \$event->addAbTestWinnerCriteria(\x27email.clickthrough\x27, \$clickThrough);
        }

        \$tokens = [
            \x27{unsubscribe_text}\x27 => \$this->translator->trans(\x27mautic.email.token.unsubscribe_text\x27),
            \x27{webview_text}\x27     => \$this->translator->trans(\x27mautic.email.token.webview_text\x27),
            \x27{signature}\x27        => \$this->translator->trans(\x27mautic.email.token.signature\x27),
            \x27{brand=name}\x27       => \$this->translator->trans(\x27mautic.core.token.brand_name\x27),
            \x27{subject}\x27          => \$this->translator->trans(\x27mautic.email.subject\x27),
        ];

        if (\$event->tokensRequested(array_keys(\$tokens))) {
            \$event->addTokens(
                \$event->filterTokens(\$tokens)
            );
        }

        // these should not allow visual tokens
        \$tokens = [
            \x27{unsubscribe_url}\x27 => \$this->translator->trans(\x27mautic.email.token.unsubscribe_url\x27),
            \x27{dnc_url}\x27         => \$this->translator->trans(\x27mautic.email.token.unsubscribe_all_url\x27),
            \x27{resubscribe_url}\x27 => \$this->translator->trans(\x27mautic.email.token.resubscribe_url\x27),
            \x27{webview_url}\x27     => \$this->translator->trans(\x27mautic.email.token.webview_url\x27),
        ];
        if (\$event->tokensRequested(array_keys(\$tokens))) {
            \$event->addTokens(
                \$event->filterTokens(\$tokens)
            );
        }
    }

    public function fixEmailAccessibility(EmailSendEvent \$event): void
    {
        if (\$event->isDynamicContentParsing() || !\$event->getEmail() instanceof Email) {
            // prevent a loop
            return;
        }

        \$content = \$event->getContent();
        \$subject = \$event->getEmail()->getSubject();

        // Add the empty <head/> tag if it\x27s missing.
        if (empty(preg_match(\x27#<\\s*?head\\b[^>]*>(.*?)</head\\b[^>]*>#s\x27, \$content, \$matches))) {
            \$content = str_replace(\x27<body\x27, \x27<head></head><body\x27, \$content);
        }

        // Add the <title/> tag with email subject value into the <head/> tag if it\x27s missing.
        \$content = preg_replace_callback(
            \"/<title>(.*?)<\\/title>/is\",
            fn (\$matches) => empty(trim(\$matches[1])) ? \"<title>{\$subject}</title>\" : \$matches[0],
            \$content,
            -1,
            \$fixed
        );

        if (!\$fixed) {
            \$content = str_replace(\x27</head>\x27, \"<title>{\$subject}</title></head>\", \$content);
        }

        // Add the lang attribute to the <html/> tag if it\x27s missing.
        \$locale = empty(\$event->getEmail()->getLanguage()) ? \$this->coreParametersHelper->get(\x27locale\x27) : \$event->getEmail()->getLanguage();
        preg_match_all(\"~<html.*lang\\s*=\\s*[\\\"\x27]([^\\\"\x27]+)[\\\"\x27][^>]*>~i\", \$content, \$matches);
        if (empty(\$matches[1])) {
            \$content = str_replace(\x27<html\x27, \x27<html lang=\"\x27.\$locale.\x27\"\x27, \$content);
        }

        \$event->setContent(\$content);
    }

    public function onEmailGenerate(EmailSendEvent \$event): void
    {
        \$idHash = \$event->getIdHash();
        \$lead   = \$event->getLead();
        \$email  = \$event->getEmail();

        // Get email
        \$toEmail = null;
        if (is_array(\$lead) && array_key_exists(\x27email\x27, \$lead) && is_string(\$lead[\x27email\x27])) {
            \$toEmail = \$lead[\x27email\x27];
        } elseif (\$lead instanceof Lead && is_string(\$lead->getEmail())) {
            \$toEmail = \$lead->getEmail();
        }

        // Get email hash
        \$unsubscribeHash = null;
        if (\$toEmail) {
            \$unsubscribeHash = \$this->mailHash->getEmailHash(\$toEmail);
        }

        if (null == \$idHash) {
            // Generate a bogus idHash to prevent errors for routes that may include it
            \$idHash = uniqid();
        }

        \$unsubscribeText = \$this->coreParametersHelper->get(\x27unsubscribe_text\x27);
        if (!\$unsubscribeText) {
            \$unsubscribeText = \$this->translator->trans(\x27mautic.email.unsubscribe.text\x27, [\x27%link%\x27 => \x27|URL|\x27]);
        }

        // We will replace tokens in unsubscribe text too
        \$unsubscribeText = \\Mautic\\LeadBundle\\Helper\\TokenHelper::findLeadTokens(\$unsubscribeText, \$lead, true);
        \$unsubscribeText = str_replace(\x27|URL|\x27, \$this->emailModel->buildUrl(\x27mautic_email_unsubscribe\x27, [\x27idHash\x27 => \$idHash, \x27urlEmail\x27 => \$toEmail, \x27secretHash\x27 => \$unsubscribeHash]), \$unsubscribeText);
        \$event->addToken(\x27{unsubscribe_text}\x27, EmojiHelper::toHtml(\$unsubscribeText));
        \$event->addToken(\x27{unsubscribe_url}\x27, \$this->emailModel->buildUrl(\x27mautic_email_unsubscribe\x27, [\x27idHash\x27 => \$idHash, \x27urlEmail\x27 => \$toEmail, \x27secretHash\x27 => \$unsubscribeHash]));
        \$event->addToken(\x27{dnc_url}\x27, \$this->emailModel->buildUrl(\x27mautic_email_unsubscribe_all\x27, [\x27idHash\x27 => \$idHash, \x27urlEmail\x27 => \$toEmail, \x27secretHash\x27 => \$unsubscribeHash]));
        \$event->addToken(\x27{resubscribe_url}\x27, \$this->emailModel->buildUrl(\x27mautic_email_resubscribe\x27, [\x27idHash\x27 => \$idHash]));

        \$webviewText = \$this->coreParametersHelper->get(\x27webview_text\x27);
        if (!\$webviewText) {
            \$webviewText = \$this->translator->trans(\x27mautic.email.webview.text\x27, [\x27%link%\x27 => \x27|URL|\x27]);
        }
        \$webviewText = str_replace(\x27|URL|\x27, \$this->emailModel->buildUrl(\x27mautic_email_webview\x27, [\x27idHash\x27 => \$idHash]), \$webviewText);
        \$event->addToken(\x27{webview_text}\x27, EmojiHelper::toHtml(\$webviewText));

        // Show public email preview if the lead is not known to prevent 404
        if (empty(\$lead[\x27id\x27]) && \$email) {
            \$event->addToken(\x27{webview_url}\x27, \$this->emailModel->buildUrl(\x27mautic_email_preview\x27, [\x27objectId\x27 => \$email->getId()]));
        } else {
            \$event->addToken(\x27{webview_url}\x27, \$this->emailModel->buildUrl(\x27mautic_email_webview\x27, [\x27idHash\x27 => \$idHash]));
        }

        \$signatureText = (string) \$this->coreParametersHelper->get(\x27default_signature_text\x27);
        \$fromName      = \$this->coreParametersHelper->get(\x27mailer_from_name\x27);
        \$signatureText = str_replace(\x27|FROM_NAME|\x27, \$fromName, nl2br(\$signatureText));
        \$event->addToken(\x27{signature}\x27, EmojiHelper::toHtml(\$signatureText));

        \$event->addToken(\x27{subject}\x27, EmojiHelper::toHtml(\$event->getSubject()));
        \$event->addToken(\x27{brand=name}\x27, (string) \$this->coreParametersHelper->get(\x27brand_name\x27));
    }

    public function convertUrlsToTokens(EmailSendEvent \$event): void
    {
        if (\$event->isInternalSend()) {
            return;
        }

        \$disableTrackableUrls = \$this->coreParametersHelper->get(\x27disable_trackable_urls\x27);
        \$shortenEnabled       = \$this->coreParametersHelper->get(\x27shortener_email_enable\x27, false);

        \$email          = \$event->getEmail();
        \$emailId        = \$email instanceof Email ? \$email->getId() : null;
        \$utmTags        = \$email instanceof Email ? \$email->getUtmTags() : [];

        \$clickthrough = \$event->generateClickthrough();
        \$trackables   = \$this->parseContentForUrls(\$event, \$emailId);

        foreach (\$trackables as \$token => \$trackable) {
            if (\$disableTrackableUrls) {
                \$url = (\$trackable instanceof Trackable)
                    ?
                    \$trackable->getRedirect()->getUrl()
                    :
                    \$trackable->getUrl();
            } else {
                \$url = (\$trackable instanceof Trackable)
                    ?
                    \$this->pageTrackableModel->generateTrackableUrl(\$trackable, \$clickthrough)
                    :
                    \$this->pageRedirectModel->generateRedirectUrl(\$trackable, \$clickthrough);
            }

            if (\$utmTags) {
                \$url = \$this->pageRedirectModel->applyUtmTags(\$url, \$utmTags);
            }

            if (\$shortenEnabled) {
                \$url = \$this->pageRedirectModel->shortenUrl(\$url);
            }

            \$event->addToken(\$token, \$url);
        }
    }

    /**
     * Parses the content for URLs and replaces them for trackables.
     *
     * @param ?int \$emailId
     *
     * @return Trackable[]|Redirect[]
     *
     * @throws MappingException
     */
    private function parseContentForUrls(EmailSendEvent \$event, \$emailId): array
    {
        \$cacheKey = \$event->getContentHash().\x27-\x27.\$emailId;

        // Prevent parsing the exact same content over and over
        if (!isset(\$this->convertedContent[\$cacheKey])) {
            [\$content, \$trackables] = \$this->pageTrackableModel->parseContentForTrackables(
                [\$event->getContent(), \$event->getPlainText()],
                \$event->getTokens(),
                (\$emailId) ? \x27email\x27 : null,
                \$emailId
            );
            \$this->convertedContent[\$cacheKey] = [\$content, \$trackables];

            foreach (\$trackables as \$trackable) {
                \$trackableRepository = \$this->pageTrackableModel->getRepository();
                \$redirectRepository  = \$this->pageRedirectModel->getRepository();

                if (\$trackable instanceof Trackable) {
                    \$trackableRepository->detachEntity(\$trackable);
                    \$redirectRepository->detachEntity(\$trackable->getRedirect());
                    \$trackableRepository->detachEntities(\$trackable->getRedirect()->getTrackableList()->toArray());
                } else {
                    \$redirectRepository->detachEntity(\$trackable);
                    \$trackableRepository->detachEntities(\$trackable->getTrackableList()->toArray());
                }
            }
        }

        [\$content, \$trackables] = \$this->convertedContent[\$cacheKey];
        [\$html, \$text]          = \$content;

        if (\$html) {
            \$event->setContent(\$html);
        }
        if (\$text) {
            \$event->setPlainText(\$text);
        }

        return \$trackables;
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
        return "@bundles/EmailBundle/EventListener/BuilderSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/BuilderSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/BuilderSubscriber.php");
    }
}
