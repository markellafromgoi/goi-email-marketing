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

/* @bundles/PointBundle/EventListener/PointSubscriber.php */
class __TwigTemplate_df775a7515704f9414e9af400b349dfa extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\PointBundle\\Event as Events;
use Mautic\\PointBundle\\PointEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PointSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PointEvents::POINT_POST_SAVE     => [\x27onPointPostSave\x27, 0],
            PointEvents::POINT_POST_DELETE   => [\x27onPointDelete\x27, 0],
            PointEvents::TRIGGER_POST_SAVE   => [\x27onTriggerPostSave\x27, 0],
            PointEvents::TRIGGER_POST_DELETE => [\x27onTriggerDelete\x27, 0],
        ];
    }

    /**
     * Add an entry to the audit log.
     */
    public function onPointPostSave(Events\\PointEvent \$event): void
    {
        \$point = \$event->getPoint();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27point\x27,
                \x27object\x27    => \x27point\x27,
                \x27objectId\x27  => \$point->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onPointDelete(Events\\PointEvent \$event): void
    {
        \$point = \$event->getPoint();
        \$log   = [
            \x27bundle\x27    => \x27point\x27,
            \x27object\x27    => \x27point\x27,
            \x27objectId\x27  => \$point->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$point->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Add an entry to the audit log.
     */
    public function onTriggerPostSave(Events\\TriggerEvent \$event): void
    {
        \$trigger = \$event->getTrigger();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27point\x27,
                \x27object\x27    => \x27trigger\x27,
                \x27objectId\x27  => \$trigger->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onTriggerDelete(Events\\TriggerEvent \$event): void
    {
        \$trigger = \$event->getTrigger();
        \$log     = [
            \x27bundle\x27    => \x27point\x27,
            \x27object\x27    => \x27trigger\x27,
            \x27objectId\x27  => \$trigger->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$trigger->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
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
        return "@bundles/PointBundle/EventListener/PointSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/PointSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/PointSubscriber.php");
    }
}
