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

/* @bundles/EmailBundle/EventListener/PointSubscriber.php */
class __TwigTemplate_625d4cb1770632fb6d34121eca406b98 extends Template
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

use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\EntityNotFoundException;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\EmailOpenEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\EmailBundle\\Form\\Type\\EmailOpenType;
use Mautic\\EmailBundle\\Form\\Type\\EmailSendType;
use Mautic\\EmailBundle\\Form\\Type\\EmailToUserType;
use Mautic\\EmailBundle\\Helper\\PointEventHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\PointBundle\\Event\\PointBuilderEvent;
use Mautic\\PointBundle\\Event\\TriggerBuilderEvent;
use Mautic\\PointBundle\\Model\\PointModel;
use Mautic\\PointBundle\\PointEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PointSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private PointModel \$pointModel,
        private EntityManager \$entityManager,
        private PointEventHelper \$pointEventHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PointEvents::POINT_ON_BUILD   => [\x27onPointBuild\x27, 0],
            PointEvents::TRIGGER_ON_BUILD => [\x27onTriggerBuild\x27, 0],
            EmailEvents::EMAIL_ON_OPEN    => [\x27onEmailOpen\x27, 0],
            EmailEvents::EMAIL_ON_SEND    => [\x27onEmailSend\x27, 0],
        ];
    }

    public function onPointBuild(PointBuilderEvent \$event): void
    {
        \$action = [
            \x27group\x27    => \x27mautic.email.actions\x27,
            \x27label\x27    => \x27mautic.email.point.action.open\x27,
            \x27callback\x27 => [PointEventHelper::class, \x27validateEmail\x27],
            \x27formType\x27 => EmailOpenType::class,
        ];

        \$event->addAction(\x27email.open\x27, \$action);

        \$action = [
            \x27group\x27    => \x27mautic.email.actions\x27,
            \x27label\x27    => \x27mautic.email.point.action.send\x27,
            \x27callback\x27 => [PointEventHelper::class, \x27validateEmail\x27],
            \x27formType\x27 => EmailOpenType::class,
        ];

        \$event->addAction(\x27email.send\x27, \$action);
    }

    public function onTriggerBuild(TriggerBuilderEvent \$event): void
    {
        \$sendEvent = [
            \x27group\x27           => \x27mautic.email.point.trigger\x27,
            \x27label\x27           => \x27mautic.email.point.trigger.sendemail\x27,
            \x27callback\x27        => [\$this->pointEventHelper, \x27sendEmail\x27],
            \x27formType\x27        => EmailSendType::class,
            \x27formTypeOptions\x27 => [\x27update_select\x27 => \x27pointtriggerevent_properties_email\x27],
            \x27formTheme\x27       => \x27@MauticEmail/FormTheme/EmailSendList/emailsend_list_row.html.twig\x27,
        ];

        \$event->addEvent(\x27email.send\x27, \$sendEvent);

        \$sendToOwnerEvent = [
            \x27group\x27           => \x27mautic.email.point.trigger\x27,
            \x27label\x27           => \x27mautic.email.point.trigger.send_email_to_user\x27,
            \x27formType\x27        => EmailToUserType::class,
            \x27formTypeOptions\x27 => [\x27update_select\x27 => \x27pointtriggerevent_properties_useremail_email\x27],
            \x27formTheme\x27       => \x27@MauticEmail/FormTheme/EmailSendList/email_to_user_row.html.twig\x27,
            \x27eventName\x27       => EmailEvents::ON_SENT_EMAIL_TO_USER,
        ];

        \$event->addEvent(\x27email.send_to_user\x27, \$sendToOwnerEvent);
    }

    /**
     * Trigger point actions for email open.
     */
    public function onEmailOpen(EmailOpenEvent \$event): void
    {
        \$this->pointModel->triggerAction(\x27email.open\x27, \$event->getEmail());
    }

    /**
     * Trigger point actions for email send.
     */
    public function onEmailSend(EmailSendEvent \$event): void
    {
        \$leadArray = \$event->getLead();
        if (\$leadArray && is_array(\$leadArray) && !empty(\$leadArray[\x27id\x27])) {
            \$lead = \$this->entityManager->getReference(Lead::class, \$leadArray[\x27id\x27]);
        } else {
            return;
        }

        try {
            \$this->pointModel->triggerAction(\x27email.send\x27, \$event->getEmail(), null, \$lead, true);
        } catch (EntityNotFoundException) {
            // Contact was deleted in the mean time, skip point triggering
            return;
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
        return "@bundles/EmailBundle/EventListener/PointSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/PointSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/PointSubscriber.php");
    }
}
