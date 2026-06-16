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

/* @bundles/WebhookBundle/Notificator/WebhookNotificationSender.php */
class __TwigTemplate_2ee31b6068c05534702dd33701d91305 extends Template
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

namespace Mautic\\WebhookBundle\\Notificator;

use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\Exception\\MissingIdentifierField;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Entity\\UserRepository;
use Mautic\\WebhookBundle\\Entity\\Webhook;
use Mautic\\WebhookBundle\\Event\\WebhookNotificationEvent;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Twig\\Environment;

class WebhookNotificationSender
{
    public function __construct(
        private Environment \$twig,
        private NotificationModel \$notificationModel,
        private EntityManager \$entityManager,
        private MailHelper \$mailer,
        private CoreParametersHelper \$coreParametersHelper,
        private UserRepository \$userRepository,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * @param array<mixed> \$templateParameters
     */
    public function send(Webhook \$webhook, string \$subject, string \$templateName, array \$templateParameters): void
    {
        \$notificationEvent = \$this->dispatcher->dispatch(new WebhookNotificationEvent(\$webhook));
        if (!\$notificationEvent->canSend()) {
            return;
        }
        \$users     = \$this->getToAndCCUsers(\$webhook);
        \$toUsers   = \$users[\x27toUsers\x27];
        \$ccToUser  = \$users[\x27ccUser\x27];

        \$details   =  \$this->twig->render(\$templateName, \$templateParameters);

        foreach (\$toUsers as \$user) {
            // Send notification
            \$this->notificationModel->addNotification(
                \$details,
                \x27error\x27,
                false,
                \$subject,
                null,
                null,
                \$user
            );
        }

        \$this->sendEmail(\$toUsers, \$ccToUser, \$subject, \$details);
    }

    /**
     * @return array<string,mixed>
     *
     * @throws \\Doctrine\\ORM\\Exception\\ORMException
     */
    private function getToAndCCUsers(Webhook \$webhook): array
    {
        try {
            \$owner = \$toUser = \$this->entityManager->getReference(User::class, \$webhook->getCreatedBy());
        } catch (MissingIdentifierField) {
            \$owner = \$toUser = null;
        }

        \$ccToUser = null;

        if (null !== \$webhook->getModifiedBy() && \$webhook->getCreatedBy() !== \$webhook->getModifiedBy()) {
            \$modifiedBy = \$this->entityManager->getReference(User::class, \$webhook->getModifiedBy());

            \$toUser   = \$modifiedBy; // Send notification to modifier
            \$ccToUser = \$owner; // And cc e-mail to owner
        }

        \$toUsers = [\$toUser];
        if (!\$toUser) {
            \$toUsers = \$this->userRepository->getAllAdminUsers();
        }

        return [
            \x27toUsers\x27 => \$toUsers,
            \x27ccUser\x27  => \$ccToUser,
        ];
    }

    /**
     * @param array<User|null> \$toUsers
     */
    private function sendEmail(array \$toUsers, ?User \$ccToUser, string \$subject, string \$details): void
    {
        \$emailsArr = [];
        foreach (\$toUsers as \$user) {
            \$emailsArr[] = \$user->getEmail();
        }

        \$sendToAuthor = \$this->coreParametersHelper->get(\x27webhook_send_notification_to_author\x27, 1);
        if (\$sendToAuthor) {
            \$this->mailer->setTo(\$emailsArr);
            if (\$ccToUser) {
                \$this->mailer->setCc([\$ccToUser->getEmail()]);
            }
        } else {
            \$emailAddresses = array_map(\x27trim\x27, explode(\x27,\x27, \$this->coreParametersHelper->get(\x27webhook_notification_email_addresses\x27)));
            \$this->mailer->setTo(\$emailAddresses);
        }

        \$this->mailer->setSubject(\$subject);
        \$this->mailer->setBody(\$details);
        \$this->mailer->send(true);
    }

    public function getFromNameForSignature(): string
    {
        return \$this->coreParametersHelper->get(\x27mailer_from_name\x27);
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
        return "@bundles/WebhookBundle/Notificator/WebhookNotificationSender.php";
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
        return new Source("", "@bundles/WebhookBundle/Notificator/WebhookNotificationSender.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Notificator/WebhookNotificationSender.php");
    }
}
