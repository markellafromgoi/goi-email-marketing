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

/* @bundles/CampaignBundle/Event/EventPreview.php */
class __TwigTemplate_3de4e4f0ba1e2780794c1a5dee1966ba extends Template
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

namespace Mautic\\CampaignBundle\\Event;

use Mautic\\CampaignBundle\\DTO\\EventPreviewStatDto;
use Mautic\\CampaignBundle\\Entity\\Event;

final class EventPreview
{
    /** @var array<string, EventPreviewStatDto> */
    public array \$eventStats = [];

    public function __construct(public Event \$event)
    {
    }

    public function isType(string \$type): bool
    {
        return \$this->event->getType() === \$type;
    }

    public function isCampaignRestartAllowed(): bool
    {
        return \$this->event->getCampaign()->getAllowRestart();
    }

    public function addEventStat(string \$key, mixed \$value, ?string \$tooltip = null): void
    {
        \$this->eventStats[\$key] = new EventPreviewStatDto(\$value, \$tooltip);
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
        return "@bundles/CampaignBundle/Event/EventPreview.php";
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
        return new Source("", "@bundles/CampaignBundle/Event/EventPreview.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Event/EventPreview.php");
    }
}
