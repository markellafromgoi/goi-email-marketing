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

/* @bundles/CampaignBundle/EventListener/CampaignInjectCustomContentSubscriber.php */
class __TwigTemplate_cfa613775611bd550b3208f9be7bfd7b extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomContentEvent;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Twig\\Environment;

final class CampaignInjectCustomContentSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AuditLogModel \$auditLogModel,
        private Environment \$twig,
    ) {
    }

    /**
     * @return array<string, string|array{0: string, 1: int}|list<array{0: string, 1?: int}>>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_CONTENT => [\x27injectViewCustomContent\x27, 0],
        ];
    }

    public function injectViewCustomContent(CustomContentEvent \$customContentEvent): void
    {
        \$parameters = \$customContentEvent->getVars();
        \$campaign   = \$parameters[\x27campaign\x27] ?? null;

        if (!\$campaign instanceof Campaign) {
            return;
        }

        \$viewName = \x27@MauticCampaign/Campaign/details.html.twig\x27;
        if (\$customContentEvent->checkContext(\$viewName, \x27tabs\x27)) {
            \$content                   = \$this->twig->render(
                \x27@MauticCampaign/Campaign/Tab/recent-activity-tab.html.twig\x27,
            );
            \$customContentEvent->addContent(\$content);
        } elseif (\$customContentEvent->checkContext(\$viewName, \x27tabs.content\x27)) {
            \$logs    = \$this->auditLogModel->getLogForObject(\x27campaign\x27, \$campaign->getId(), null, 100);
            \$content = \$this->twig->render(
                \x27@MauticCampaign/Campaign/Tab/recent-activity-tabcontent.html.twig\x27,
                [
                    \x27campaign\x27 => \$campaign,
                    \x27logs\x27     => \$logs,
                ]
            );
            \$customContentEvent->addContent(\$content);
        }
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
        return "@bundles/CampaignBundle/EventListener/CampaignInjectCustomContentSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/CampaignInjectCustomContentSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/CampaignInjectCustomContentSubscriber.php");
    }
}
