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

/* @bundles/CampaignBundle/Executioner/Helper/NotificationHelper.php */
class __TwigTemplate_c00fa3a4fd92c4d0823d44715c4abc19 extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Helper;

use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\Router;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class NotificationHelper
{
    public function __construct(
        private UserModel \$userModel,
        private NotificationModel \$notificationModel,
        private TranslatorInterface \$translator,
        private Router \$router,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function notifyOfFailure(Lead \$contact, Event \$event): void
    {
        \$user = \$this->getUser(\$contact, \$event);
        if (!\$user || !\$user->getId()) {
            return;
        }

        \$this->notificationModel->addNotification(
            \$event->getCampaign()->getName().\x27 / \x27.\$event->getName(),
            \x27error\x27,
            false,
            \$this->translator->trans(
                \x27mautic.campaign.event.failed\x27,
                [
                    \x27%contact%\x27 => \x27<a href=\"\x27.\$this->router->generate(
                        \x27mautic_contact_action\x27,
                        [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$contact->getId()]
                    ).\x27\" data-toggle=\"ajax\">\x27.\$contact->getPrimaryIdentifier().\x27</a>\x27,
                ]
            ),
            null,
            null,
            \$user
        );
    }

    public function notifyOfUnpublish(Event \$event): void
    {
        /**
         * Pass a fake lead so we can just get the campaign creator.
         */
        \$user = \$this->getUser(new Lead(), \$event);

        if (!\$user || !\$user->getId()) {
            return;
        }

        \$campaign = \$event->getCampaign();

        \$this->notificationModel->addNotification(
            \$campaign->getName().\x27 / \x27.\$event->getName(),
            \x27error\x27,
            false,
            \$this->translator->trans(
                \x27mautic.campaign.event.failed.campaign.unpublished\x27,
                [
                    \x27%campaign%\x27 => \x27<a href=\"\x27.\$this->router->generate(
                        \x27mautic_campaign_action\x27,
                        [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$campaign->getId(),
                        ],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    ).\x27\" data-toggle=\"ajax\">\x27.\$campaign->getName().\x27</a>\x27,
                    \x27%event%\x27 => \$event->getName(),
                ]
            ),
            null,
            null,
            \$user
        );

        \$subject = \$this->translator->trans(
            \x27mautic.campaign.event.campaign_unpublished\x27,
            [
                \x27%title%\x27 => \$campaign->getName(),
            ]
        );

        \$content = \$this->translator->trans(
            \x27mautic.campaign.event.failed.campaign.unpublished\x27,
            [
                \x27%campaign%\x27 => \x27<a href=\"\x27.\$this->router->generate(
                    \x27mautic_campaign_action\x27,
                    [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$campaign->getId(),
                    ],
                    UrlGeneratorInterface::ABSOLUTE_URL
                ).\x27\" data-toggle=\"ajax\">\x27.\$campaign->getName().\x27</a>\x27,
                \x27%event%\x27 => \$event->getName(),
            ]
        );

        \$sendToAuthor = \$this->coreParametersHelper->get(\x27campaign_send_notification_to_author\x27, 1);
        if (\$sendToAuthor) {
            \$this->userModel->emailUser(\$user, \$subject, \$content);
        } else {
            \$emailAddresses =  array_map(\x27trim\x27, explode(\x27,\x27, \$this->coreParametersHelper->get(\x27campaign_notification_email_addresses\x27)));
            \$this->userModel->sendMailToEmailAddresses(\$emailAddresses, \$subject, \$content);
        }
    }

    /**
     * @return User|null
     */
    private function getUser(Lead \$contact, Event \$event)
    {
        // Default is to notify the contact owner
        if (\$owner = \$contact->getOwner()) {
            return \$owner;
        }

        // If the contact doesn\x27t have an owner, notify the one that created the campaign
        if (\$campaignCreator = \$event->getCampaign()->getCreatedBy()) {
            if (\$owner = \$this->userModel->getEntity(\$campaignCreator)) {
                return \$owner;
            }
        }

        // If all else fails, notifiy a system admins
        return \$this->userModel->getSystemAdministrator();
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
        return "@bundles/CampaignBundle/Executioner/Helper/NotificationHelper.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Helper/NotificationHelper.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Helper/NotificationHelper.php");
    }
}
