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

/* @bundles/EmailBundle/EventListener/TokenSubscriber.php */
class __TwigTemplate_593d7e519f086214c6befd2c0e32f3a2 extends Template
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

use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Helper\\PrimaryCompanyHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class TokenSubscriber implements EventSubscriberInterface
{
    use MatchFilterForLeadTrait;

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private PrimaryCompanyHelper \$primaryCompanyHelper,
        private LeadListRepository \$segmentRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_SEND     => [\x27decodeTokens\x27, 254],
            EmailEvents::EMAIL_ON_DISPLAY  => [\x27decodeTokens\x27, 254],
            EmailEvents::TOKEN_REPLACEMENT => [\x27onTokenReplacement\x27, -254],
        ];
    }

    public function decodeTokens(EmailSendEvent \$event): void
    {
        if (\$event->isDynamicContentParsing()) {
            // prevent a loop
            return;
        }

        // Find and replace encoded tokens for trackable URL conversion
        \$content = \$event->getContent();
        \$content = \$this->urlDecodeTokens(\$content);
        \$event->setContent(\$content);

        if (\$plainText = \$event->getPlainText()) {
            \$plainText = \$this->urlDecodeTokens(\$plainText);
            \$event->setPlainText(\$plainText);
        }

        \$email = \$event->getEmail();
        if (\$dynamicContentAsArray = \$email instanceof Email ? \$email->getDynamicContent() : null) {
            \$lead       = \$event->getLead();
            \$tokens     = \$event->getTokens();
            \$tokenEvent = new TokenReplacementEvent(
                null,
                \$lead,
                [
                    \x27tokens\x27         => \$tokens,
                    \x27lead\x27           => null,
                    \x27dynamicContent\x27 => \$dynamicContentAsArray,
                    \x27idHash\x27         => \$event->getIdHash(),
                ],
                \$email,
                \$event->isInternalSend()
            );
            \$this->dispatcher->dispatch(\$tokenEvent, EmailEvents::TOKEN_REPLACEMENT);
            \$event->addTokens(\$tokenEvent->getTokens());
        }
    }

    public function onTokenReplacement(TokenReplacementEvent \$event): void
    {
        \$clickthrough = \$event->getClickthrough();

        if (!array_key_exists(\x27dynamicContent\x27, \$clickthrough)) {
            return;
        }

        \$lead      = \$event->getLead();
        \$tokens    = \$clickthrough[\x27tokens\x27];
        \$tokenData = \$clickthrough[\x27dynamicContent\x27];

        if (\$lead instanceof Lead) {
            \$lead = \$this->primaryCompanyHelper->getProfileFieldsWithPrimaryCompany(\$lead);
        } else {
            \$lead = \$this->primaryCompanyHelper->mergePrimaryCompanyWithProfileFields(\$lead[\x27id\x27], \$lead);
        }

        foreach (\$tokenData as \$data) {
            // Default content
            \$filterContent = \$data[\x27content\x27];

            foreach (\$data[\x27filters\x27] as \$filter) {
                if (\$this->matchFilterForLead(\$filter[\x27filters\x27], \$lead)) {
                    \$filterContent = \$filter[\x27content\x27];
                    break;
                }
            }

            // Replace lead tokens in dynamic content (but no recurrence on dynamic content to avoid infinite loop)
            \$emailSendEvent = new EmailSendEvent(
                null,
                [
                    \x27content\x27 => \$filterContent,
                    \x27email\x27   => \$event->getPassthrough(),
                    \x27idHash\x27  => !empty(\$clickthrough[\x27idHash\x27]) ? \$clickthrough[\x27idHash\x27] : null,
                    \x27tokens\x27  => \$tokens,
                    \x27lead\x27    => \$lead,
                ],
                true
            );

            \$this->dispatcher->dispatch(\$emailSendEvent, EmailEvents::EMAIL_ON_DISPLAY);

            \$untokenizedContent = \$emailSendEvent->getContent(!\$event->isInternalSend());

            \$event->addToken(\x27{dynamiccontent=\"\x27.\$data[\x27tokenName\x27].\x27\"}\x27, \$untokenizedContent);
        }
    }

    private function urlDecodeTokens(string \$content): string
    {
        return preg_replace(\x27/(%7B)(.*?)(%3D|=)(.*?)(%7D)/i\x27, \x27{\$2=\$4}\x27, \$content);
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
        return "@bundles/EmailBundle/EventListener/TokenSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/TokenSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/TokenSubscriber.php");
    }
}
