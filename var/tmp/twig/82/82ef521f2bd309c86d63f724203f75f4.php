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

/* @bundles/IntegrationsBundle/EventListener/ContactObjectSubscriber.php */
class __TwigTemplate_758710941e26796130c5d7a4dfedf3f7 extends Template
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

namespace Mautic\\IntegrationsBundle\\EventListener;

use Mautic\\IntegrationsBundle\\Event\\InternalObjectCreateEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectFindByIdEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectFindEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectOwnerEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectRouteEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectUpdateEvent;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Object\\Contact;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectHelper\\ContactObjectHelper;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class ContactObjectSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private ContactObjectHelper \$contactObjectHelper,
        private RouterInterface \$router,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            IntegrationEvents::INTEGRATION_COLLECT_INTERNAL_OBJECTS    => [\x27collectInternalObjects\x27, 0],
            IntegrationEvents::INTEGRATION_UPDATE_INTERNAL_OBJECTS     => [\x27updateContacts\x27, 0],
            IntegrationEvents::INTEGRATION_CREATE_INTERNAL_OBJECTS     => [\x27createContacts\x27, 0],
            IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORDS       => [
                [\x27findContactsByIds\x27, 0],
                [\x27findContactsByDateRange\x27, 0],
                [\x27findContactsByFieldValues\x27, 0],
            ],
            IntegrationEvents::INTEGRATION_FIND_OWNER_IDS              => [\x27findOwnerIdsForContacts\x27, 0],
            IntegrationEvents::INTEGRATION_BUILD_INTERNAL_OBJECT_ROUTE => [\x27buildContactRoute\x27, 0],
            IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORD        => [\x27findContactById\x27, 0],
        ];
    }

    public function collectInternalObjects(InternalObjectEvent \$event): void
    {
        \$event->addObject(new Contact());
    }

    public function updateContacts(InternalObjectUpdateEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName()) {
            return;
        }

        \$event->setUpdatedObjectMappings(
            \$this->contactObjectHelper->update(
                \$event->getIdentifiedObjectIds(),
                \$event->getUpdateObjects()
            )
        );
        \$event->stopPropagation();
    }

    public function createContacts(InternalObjectCreateEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName()) {
            return;
        }

        \$event->setObjectMappings(\$this->contactObjectHelper->create(\$event->getCreateObjects()));
        \$event->stopPropagation();
    }

    public function findContactsByIds(InternalObjectFindEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName() || empty(\$event->getIds())) {
            return;
        }

        \$event->setFoundObjects(\$this->contactObjectHelper->findObjectsByIds(\$event->getIds()));
        \$event->stopPropagation();
    }

    public function findContactsByDateRange(InternalObjectFindEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName() || empty(\$event->getDateRange())) {
            return;
        }

        \$event->setFoundObjects(
            \$this->contactObjectHelper->findObjectsBetweenDates(
                \$event->getDateRange()->getFromDate(),
                \$event->getDateRange()->getToDate(),
                \$event->getStart(),
                \$event->getLimit()
            )
        );
        \$event->stopPropagation();
    }

    public function findContactsByFieldValues(InternalObjectFindEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName() || empty(\$event->getFieldValues())) {
            return;
        }

        \$event->setFoundObjects(
            \$this->contactObjectHelper->findObjectsByFieldValues(
                \$event->getFieldValues()
            )
        );
        \$event->stopPropagation();
    }

    public function findOwnerIdsForContacts(InternalObjectOwnerEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName()) {
            return;
        }

        \$event->setOwners(
            \$this->contactObjectHelper->findOwnerIds(
                \$event->getObjectIds()
            )
        );
        \$event->stopPropagation();
    }

    public function buildContactRoute(InternalObjectRouteEvent \$event): void
    {
        if (Contact::NAME !== \$event->getObject()->getName()) {
            return;
        }

        \$event->setRoute(
            \$this->router->generate(
                \x27mautic_contact_action\x27,
                [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$event->getId(),
                ]
            )
        );
        \$event->stopPropagation();
    }

    /**
     * @throws ImportFailedException
     */
    public function findContactById(InternalObjectFindByIdEvent \$event): void
    {
        if (null === \$event->getId() || Contact::NAME !== \$event->getObject()->getName()) {
            return;
        }

        \$contact = \$this->contactObjectHelper->findObjectById(\$event->getId());

        if (null === \$contact) {
            return;
        }

        \$this->contactObjectHelper->setFieldValues(\$contact);
        \$event->setEntity(\$contact);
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
        return "@bundles/IntegrationsBundle/EventListener/ContactObjectSubscriber.php";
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
        return new Source("", "@bundles/IntegrationsBundle/EventListener/ContactObjectSubscriber.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/EventListener/ContactObjectSubscriber.php");
    }
}
