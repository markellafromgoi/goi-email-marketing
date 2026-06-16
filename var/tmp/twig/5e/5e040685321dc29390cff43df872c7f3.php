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

/* @bundles/CampaignBundle/EventListener/GeneratedColumnSubscriber.php */
class __TwigTemplate_1ca529b402cdf64e6d3c50fa0f017797 extends Template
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

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Doctrine\\GeneratedColumn\\GeneratedColumn;
use Mautic\\CoreBundle\\Doctrine\\Provider\\VersionProviderInterface;
use Mautic\\CoreBundle\\Event\\GeneratedColumnsEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class GeneratedColumnSubscriber implements EventSubscriberInterface
{
    public function __construct(private VersionProviderInterface \$versionProvider)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::ON_GENERATED_COLUMNS_BUILD => [\x27onGeneratedColumnsBuild\x27, 0],
        ];
    }

    public function onGeneratedColumnsBuild(GeneratedColumnsEvent \$event): void
    {
        if (!\$this->versionProvider->isMySql()) {
            return;
        }

        \$event->addGeneratedColumn(\$this->buildGeneratedColumn(\x27hour\x27, \x27DATETIME\x27, \x27%Y-%m-%d %H:00\x27, \x27H\x27));
        \$event->addGeneratedColumn(\$this->buildGeneratedColumn(\x27day\x27, \x27DATE\x27, \x27%Y-%m-%d\x27, \x27d\x27, true));
        \$event->addGeneratedColumn(\$this->buildGeneratedColumn(\x27week\x27, \x27CHAR(7)\x27, \x27%Y %U\x27, \x27W\x27));
        \$event->addGeneratedColumn(\$this->buildGeneratedColumn(\x27month\x27, \x27CHAR(7)\x27, \x27%Y-%m\x27, \x27m\x27));
        \$event->addGeneratedColumn(\$this->buildGeneratedColumn(\x27year\x27, \x27YEAR\x27, \x27%Y\x27, \x27Y\x27));
    }

    private function buildGeneratedColumn(string \$name, string \$type, string \$format, string \$unit, bool \$filterDateColumn = false): GeneratedColumn
    {
        \$columnName      = \x27generated_date_added_\x27.\$name;
        \$generatedColumn = new GeneratedColumn(\x27campaign_leads\x27, \$columnName, \$type, \x27DATE_FORMAT(date_added, \"\x27.\$format.\x27\")\x27);
        \$generatedColumn->prependIndexColumn(\x27campaign_id\x27);
        \$generatedColumn->setOriginalDateColumn(\x27date_added\x27, \$unit);
        \$generatedColumn->setStored(true);

        if (\$filterDateColumn) {
            \$generatedColumn->setFilterDateColumn(\$columnName);
        } else {
            \$generatedColumn->addIndexColumn(\x27date_added\x27);
        }

        return \$generatedColumn;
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
        return "@bundles/CampaignBundle/EventListener/GeneratedColumnSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/GeneratedColumnSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/GeneratedColumnSubscriber.php");
    }
}
