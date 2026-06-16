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

/* @bundles/AssetBundle/EventListener/BuilderSubscriber.php */
class __TwigTemplate_8ded41708466e339b3ad62a10c702c9d extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Helper\\TokenHelper;
use Mautic\\CoreBundle\\Event\\BuilderEvent;
use Mautic\\CoreBundle\\Helper\\BuilderTokenHelperFactory;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PageBundle\\Event\\PageDisplayEvent;
use Mautic\\PageBundle\\PageEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class BuilderSubscriber implements EventSubscriberInterface
{
    private string \$assetToken = \x27{assetlink=(.*?)}\x27;

    public function __construct(
        private CorePermissions \$security,
        private TokenHelper \$tokenHelper,
        private ContactTracker \$contactTracker,
        private BuilderTokenHelperFactory \$builderTokenHelperFactory,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_BUILD   => [\x27onBuilderBuild\x27, 0],
            EmailEvents::EMAIL_ON_SEND    => [\x27onEmailGenerate\x27, 0],
            EmailEvents::EMAIL_ON_DISPLAY => [\x27onEmailGenerate\x27, 0],
            PageEvents::PAGE_ON_BUILD     => [\x27onBuilderBuild\x27, 0],
            PageEvents::PAGE_ON_DISPLAY   => [\x27onPageDisplay\x27, 0],
        ];
    }

    public function onBuilderBuild(BuilderEvent \$event): void
    {
        if (\$event->tokensRequested(\$this->assetToken)) {
            \$tokenHelper = \$this->builderTokenHelperFactory->getBuilderTokenHelper(\x27asset\x27);
            \$event->addTokensFromHelper(\$tokenHelper, \$this->assetToken, \x27title\x27, \x27id\x27, true);
        }
    }

    public function onEmailGenerate(EmailSendEvent \$event): void
    {
        \$lead   = \$event->getLead();
        \$leadId = (int) (null !== \$lead ? \$lead[\x27id\x27] : null);
        \$email  = \$event->getEmail();
        \$tokens = \$this->generateTokensFromContent(\$event, \$leadId, \$event->getSource(), null === \$email ? null : \$email->getId());
        \$event->addTokens(\$tokens);
    }

    public function onPageDisplay(PageDisplayEvent \$event): void
    {
        if (!\$lead = \$event->getLead()) {
            \$lead = \$this->security->isAnonymous() ? \$this->contactTracker->getContact() : null;
        }

        \$leadId  = \$lead ? \$lead->getId() : null;
        \$page    = \$event->getPage();
        \$tokens  = \$this->generateTokensFromContent(\$event, \$leadId, [\x27page\x27, \$page->getId()]);
        \$content = \$event->getContent();

        if ([] !== \$tokens) {
            \$content = str_ireplace(array_keys(\$tokens), \$tokens, \$content);
        }
        \$event->setContent(\$content);
    }

    /**
     * @param PageDisplayEvent|EmailSendEvent \$event
     * @param array                           \$source
     * @param int|null                        \$emailId
     *
     * @return mixed[]
     */
    private function generateTokensFromContent(\$event, ?int \$leadId, \$source = [], \$emailId = null): array
    {
        if (\$event instanceof PageDisplayEvent || (\$event instanceof EmailSendEvent && \$event->shouldAppendClickthrough())) {
            \$clickthrough = [
                \x27source\x27 => \$source,
                \x27lead\x27   => \$leadId ?? false,
                \x27email\x27  => \$emailId ?? false,
            ];
        }

        return \$this->tokenHelper->findAssetTokens(\$event->getContent(), array_filter(\$clickthrough ?? []));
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
        return "@bundles/AssetBundle/EventListener/BuilderSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/BuilderSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/BuilderSubscriber.php");
    }
}
