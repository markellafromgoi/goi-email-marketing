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

/* @bundles/LeadBundle/Field/Notification/CustomFieldNotification.php */
class __TwigTemplate_e212bfd32a45a01b78d8507ef05fffc3 extends Template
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

namespace Mautic\\LeadBundle\\Field\\Notification;

use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Field\\Exception\\NoUserException;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CustomFieldNotification
{
    public function __construct(
        private NotificationModel \$notificationModel,
        private UserModel \$userModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public function customFieldWasCreated(LeadField \$leadField, ?int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.created_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.created_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    public function customFieldWasUpdated(LeadField \$leadField, ?int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.updated_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.updated_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    public function customFieldWasDeleted(LeadField \$leadField, int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.deleted_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.deleted_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    public function customFieldLimitWasHit(LeadField \$leadField, ?int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.custom_field_limit_hit_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.custom_field_limit_hit_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    public function customFieldCannotBeCreated(LeadField \$leadField, ?int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.cannot_be_created_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.cannot_be_created_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    public function customFieldCannotBeUpdated(LeadField \$leadField, ?int \$userId): void
    {
        try {
            \$user = \$this->getUser(\$userId);
        } catch (NoUserException) {
            return;
        }

        \$message = \$this->translator->trans(
            \x27mautic.lead.field.notification.cannot_be_updated_message\x27,
            [\x27%label%\x27 => \$leadField->getLabel()]
        );
        \$header  = \$this->translator->trans(\x27mautic.lead.field.notification.cannot_be_updated_header\x27);

        \$this->addToNotificationCenter(\$user, \$message, \$header);
    }

    private function addToNotificationCenter(User \$user, string \$message, string \$header): void
    {
        \$this->notificationModel->addNotification(
            \$message,
            \x27info\x27,
            false,
            \$header,
            \x27ri-layout-column-line\x27,
            null,
            \$user
        );
    }

    /**
     * @throws NoUserException
     */
    private function getUser(?int \$userId): User
    {
        if (!\$userId || !\$user = \$this->userModel->getEntity(\$userId)) {
            throw new NoUserException();
        }

        return \$user;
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
        return "@bundles/LeadBundle/Field/Notification/CustomFieldNotification.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Notification/CustomFieldNotification.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Notification/CustomFieldNotification.php");
    }
}
