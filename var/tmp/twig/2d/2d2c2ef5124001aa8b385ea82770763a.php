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

/* @bundles/UserBundle/EventListener/UserSubscriber.php */
class __TwigTemplate_0567f9fbffea1eca5e21857d1b9120d6 extends Template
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

namespace Mautic\\UserBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\UserBundle\\Event as Events;
use Mautic\\UserBundle\\UserEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class UserSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            UserEvents::USER_POST_SAVE   => [\x27onUserPostSave\x27, 0],
            UserEvents::USER_POST_DELETE => [\x27onUserDelete\x27, 0],
            UserEvents::ROLE_POST_SAVE   => [\x27onRolePostSave\x27, 0],
            UserEvents::ROLE_POST_DELETE => [\x27onRoleDelete\x27, 0],
        ];
    }

    /**
     * Add a user entry to the audit log.
     */
    public function onUserPostSave(Events\\UserEvent \$event): void
    {
        \$user = \$event->getUser();

        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27user\x27,
                \x27object\x27    => \x27user\x27,
                \x27objectId\x27  => \$user->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a user delete entry to the audit log.
     */
    public function onUserDelete(Events\\UserEvent \$event): void
    {
        \$user = \$event->getUser();
        \$log  = [
            \x27bundle\x27    => \x27user\x27,
            \x27object\x27    => \x27user\x27,
            \x27objectId\x27  => \$user->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$user->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Add a role entry to the audit log.
     */
    public function onRolePostSave(Events\\RoleEvent \$event): void
    {
        \$role = \$event->getRole();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27user\x27,
                \x27object\x27    => \x27role\x27,
                \x27objectId\x27  => \$role->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a role delete entry to the audit log.
     */
    public function onRoleDelete(Events\\RoleEvent \$event): void
    {
        \$role = \$event->getRole();
        \$log  = [
            \x27bundle\x27    => \x27user\x27,
            \x27object\x27    => \x27role\x27,
            \x27objectId\x27  => \$role->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$role->getName()],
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
        return "@bundles/UserBundle/EventListener/UserSubscriber.php";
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
        return new Source("", "@bundles/UserBundle/EventListener/UserSubscriber.php", "/var/www/html/mautic/app/bundles/UserBundle/EventListener/UserSubscriber.php");
    }
}
