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

/* @bundles/MessengerBundle/MessageHandler/PageHitNotificationHandler.php */
class __TwigTemplate_faf6e176d2864c83ebbef9a253711fc2 extends Template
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

declare(strict_types=1);

namespace Mautic\\MessengerBundle\\MessageHandler;

use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\MessengerBundle\\Exceptions\\InvalidPayloadException;
use Mautic\\MessengerBundle\\Message\\PageHitNotification;
use Mautic\\PageBundle\\Entity\\Hit;
use Mautic\\PageBundle\\Entity\\HitRepository;
use Mautic\\PageBundle\\Entity\\PageRepository;
use Mautic\\PageBundle\\Entity\\RedirectRepository;
use Mautic\\PageBundle\\Model\\PageModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Messenger\\Attribute\\AsMessageHandler;
use Symfony\\Component\\Messenger\\Handler\\Acknowledger;

#[AsMessageHandler]
class PageHitNotificationHandler
{
    public function __construct(
        private PageRepository \$pageRepository,
        private HitRepository \$hitRepository,
        private LeadRepository \$leadRepository,
        private LoggerInterface \$logger,
        private RedirectRepository \$redirectRepository,
        private PageModel \$pageModel,
    ) {
    }

    /**
     * @throws InvalidPayloadException
     */
    public function __invoke(PageHitNotification \$message, ?Acknowledger \$ack = null): void
    {
        \$parsed = \$this->parseMessage(\$message);
        \$this->pageModel->processPageHit(...\$parsed);
        \$this->logger->info(\x27processed page hit #\x27.\$message->getHitId());
    }

    /**
     * @return array<string, mixed>
     *
     * @throws InvalidPayloadException
     */
    private function parseMessage(PageHitNotification \$message): array
    {
        \$hit = \$message->getHitId() > 0 ? \$this->hitRepository->find(\$message->getHitId()) : null;

        \$pageObject = null;
        if (null !== \$message->getPageId()) {
            try {
                \$pageObject = \$message->isRedirect()
                    ? \$this->redirectRepository->find(\$message->getPageId())
                    : \$this->pageRepository->find(\$message->getPageId());
            } catch (\\Exception \$exception) {
                \$this->logger->error(
                    sprintf(\x27Invalid page/redirect, exception. #%s\x27, \$message->getPageId()),
                    [\x27message\x27 => \$message]
                );
                throw \$exception;
            }

            if (null === \$pageObject) {
                \$this->logger->error(
                    sprintf(\x27Invalid page/redirect, id not found. #%s\x27, \$message->getPageId())
                );
                throw new InvalidPayloadException(\x27Missing required information\x27, [\x27message\x27 => \$message]);
            }
        }

        if (!\$hit instanceof Hit && \$message->getHitId() > 0) {
            \$this->logger->warning(\x27Invalid hit id #\x27.\$message->getHitId(), [\x27message\x27 => \$message]);

            throw new InvalidPayloadException(\x27Invalid hit id #\x27.\$message->getHitId(), (array) \$message);
        }

        //  Lead IS mandatory field
        if (null === \$lead = \$this->leadRepository->find(\$message->getLeadId())) {
            \$this->logger->error(\x27Invalid lead id #\x27.\$message->getLeadId(), [\x27message\x27 => \$message]);

            throw new InvalidPayloadException(\x27Invalid lead id\x27, (array) \$message);
        }

        return [
            \x27hit\x27                    => \$hit,
            \x27page\x27                   => \$pageObject,
            \x27request\x27                => \$message->getRequest(),
            \x27lead\x27                   => \$lead,
            \x27trackingNewlyGenerated\x27 => \$message->isNew(),
            \x27activeRequest\x27          => false,
            \x27hitDate\x27                => \$message->getEventTime(),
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
        return "@bundles/MessengerBundle/MessageHandler/PageHitNotificationHandler.php";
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
        return new Source("", "@bundles/MessengerBundle/MessageHandler/PageHitNotificationHandler.php", "/var/www/html/mautic/app/bundles/MessengerBundle/MessageHandler/PageHitNotificationHandler.php");
    }
}
