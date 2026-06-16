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

/* @bundles/ProjectBundle/EventListener/ApiSubscriber.php */
class __TwigTemplate_8d922f0f4fa2ed99419db28c8834c705 extends Template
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

namespace Mautic\\ProjectBundle\\EventListener;

use Mautic\\ApiBundle\\Event\\ApiInitializeEvent;
use Mautic\\ApiBundle\\Serializer\\Exclusion\\FieldInclusionStrategy;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\ChannelBundle\\Entity\\Message;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PointBundle\\Entity\\Point;
use Mautic\\PointBundle\\Entity\\Trigger;
use Mautic\\SmsBundle\\Entity\\Sms;
use Mautic\\StageBundle\\Entity\\Stage;
use MauticPlugin\\MauticFocusBundle\\Entity\\Focus;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class ApiSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ApiInitializeEvent::class=> [\x27onApiInitializeEvent\x27, 0],
        ];
    }

    public function onApiInitializeEvent(ApiInitializeEvent \$event): void
    {
        if (!in_array(\$event->getEntityClass(), [
            Asset::class,
            Campaign::class,
            Message::class,
            DynamicContent::class,
            Email::class,
            Form::class,
            Company::class,
            LeadList::class,
            Page::class,
            Point::class,
            Trigger::class,
            Sms::class,
            Stage::class,
            Focus::class,
        ])) {
            return;
        }

        \$event->addSerializerGroup(\x27projectList\x27);
        \$event->addExclusionStrategy(new FieldInclusionStrategy([\x27id\x27, \x27name\x27], 1, \x27projects\x27));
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
        return "@bundles/ProjectBundle/EventListener/ApiSubscriber.php";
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
        return new Source("", "@bundles/ProjectBundle/EventListener/ApiSubscriber.php", "/var/www/html/mautic/app/bundles/ProjectBundle/EventListener/ApiSubscriber.php");
    }
}
