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

/* @bundles/EmailBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_38e3c1bf71b7e077ff838a3e217c0d93 extends Template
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

use Doctrine\\ORM\\ORMException;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CampaignBundle\\Event\\EventPreview;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogNotProcessedException;
use Mautic\\CampaignBundle\\Executioner\\Dispatcher\\Exception\\LogPassedAndFailedException;
use Mautic\\CampaignBundle\\Executioner\\Exception\\CannotProcessEventException;
use Mautic\\CampaignBundle\\Executioner\\Exception\\NoContactsFoundException;
use Mautic\\CampaignBundle\\Executioner\\RealTimeExecutioner;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Exception\\NotSchedulableException;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\EmailBundle\\Event\\EmailOpenEvent;
use Mautic\\EmailBundle\\Event\\EmailReplyEvent;
use Mautic\\EmailBundle\\Exception\\EmailCouldNotBeSentException;
use Mautic\\EmailBundle\\Form\\Type\\EmailClickDecisionType;
use Mautic\\EmailBundle\\Form\\Type\\EmailSendType;
use Mautic\\EmailBundle\\Form\\Type\\EmailToUserType;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Helper\\UrlMatcher;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\EmailBundle\\Model\\SendEmailToUser;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\PageBundle\\Entity\\Hit;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EmailModel \$emailModel,
        private RealTimeExecutioner \$realTimeExecutioner,
        private SendEmailToUser \$sendEmailToUser,
        private TranslatorInterface \$translator,
        private LeadModel \$leadModel,
        private StatRepository \$statRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD        => [\x27onCampaignBuild\x27, 0],
            EventPreview::class                      => [\x27onEventPreviewRequest\x27, 0],
            EmailEvents::EMAIL_ON_OPEN               => [\x27onEmailOpen\x27, 0],
            EmailEvents::ON_CAMPAIGN_BATCH_ACTION    => [
                [\x27onCampaignTriggerActionSendEmailToContact\x27, 0],
                [\x27onCampaignTriggerActionSendEmailToUser\x27, 1],
            ],
            EmailEvents::ON_CAMPAIGN_TRIGGER_DECISION => [\x27onCampaignTriggerDecision\x27, 0],
            EmailEvents::EMAIL_ON_REPLY               => [\x27onEmailReply\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$event->addDecision(
            \x27email.open\x27,
            [
                \x27label\x27                  => \x27mautic.email.campaign.event.open\x27,
                \x27description\x27            => \x27mautic.email.campaign.event.open_descr\x27,
                \x27eventName\x27              => EmailEvents::ON_CAMPAIGN_TRIGGER_DECISION,
                \x27connectionRestrictions\x27 => [
                    \x27source\x27 => [
                        \x27action\x27 => [
                            \x27email.send\x27,
                        ],
                    ],
                ],
            ]
        );

        \$event->addDecision(
            \x27email.click\x27,
            [
                \x27label\x27                  => \x27mautic.email.campaign.event.click\x27,
                \x27description\x27            => \x27mautic.email.campaign.event.click_descr\x27,
                \x27eventName\x27              => EmailEvents::ON_CAMPAIGN_TRIGGER_DECISION,
                \x27formType\x27               => EmailClickDecisionType::class,
                \x27connectionRestrictions\x27 => [
                    \x27source\x27 => [
                        \x27action\x27 => [
                            \x27email.send\x27,
                        ],
                    ],
                ],
            ]
        );

        \$event->addAction(
            \x27email.send\x27,
            [
                \x27label\x27                => \x27mautic.email.campaign.event.send\x27,
                \x27description\x27          => \x27mautic.email.campaign.event.send_descr\x27,
                \x27batchEventName\x27       => EmailEvents::ON_CAMPAIGN_BATCH_ACTION,
                \x27formType\x27             => EmailSendType::class,
                \x27formTypeOptions\x27      => [\x27update_select\x27 => \x27campaignevent_properties_email\x27, \x27with_email_types\x27 => true],
                \x27formTheme\x27            => \x27@MauticEmail/FormTheme/EmailSendList/emailsend_list_row.html.twig\x27,
                \x27channel\x27              => \x27email\x27,
                \x27channelIdField\x27       => \x27email\x27,
            ]
        );

        \$event->addDecision(
            \x27email.reply\x27,
            [
                \x27label\x27                  => \x27mautic.email.campaign.event.reply\x27,
                \x27description\x27            => \x27mautic.email.campaign.event.reply_descr\x27,
                \x27eventName\x27              => EmailEvents::ON_CAMPAIGN_TRIGGER_DECISION,
                \x27connectionRestrictions\x27 => [
                    \x27source\x27 => [
                        \x27action\x27 => [
                            \x27email.send\x27,
                        ],
                    ],
                ],
            ]
        );

        \$event->addAction(
            \x27email.send.to.user\x27,
            [
                \x27label\x27                => \x27mautic.email.campaign.event.send.to.user\x27,
                \x27description\x27          => \x27mautic.email.campaign.event.send.to.user_descr\x27,
                \x27batchEventName\x27       => EmailEvents::ON_CAMPAIGN_BATCH_ACTION,
                \x27formType\x27             => EmailToUserType::class,
                \x27formTypeOptions\x27      => [\x27update_select\x27 => \x27campaignevent_properties_useremail_email\x27],
                \x27formTheme\x27            => \x27@MauticEmail/FormTheme/EmailSendList/email_to_user_row.html.twig\x27,
                \x27channel\x27              => \x27email\x27,
                \x27channelIdField\x27       => \x27email\x27,
            ]
        );
    }

    public function onEventPreviewRequest(EventPreview \$eventPreview): void
    {
        if (\$eventPreview->isType(\x27email.send\x27)) {
            \$eventId           = \$eventPreview->event->getId();
            \$statsSummaryArray = \$this->statRepository->getStatsSummaryForCampaignEvents([\$eventId]);
            \$emailStats        = \$statsSummaryArray[\$eventId];
            \$eventPreview->addEventStat(\x27sent_count\x27, \$emailStats[\x27sent_count\x27]);
            \$eventPreview->addEventStat(\x27read_count\x27, \$emailStats[\x27read_count\x27]);
            \$eventPreview->addEventStat(\x27clicked_count\x27, \$emailStats[\x27clicked_count\x27]);
            \$eventPreview->addEventStat(\x27open_rate\x27, round(\$emailStats[\x27open_rate\x27] * 100, 2).\x27%\x27);
            \$eventPreview->addEventStat(\x27click_through_rate\x27, round(\$emailStats[\x27click_through_rate\x27] * 100, 2).\x27%\x27);
            \$eventPreview->addEventStat(\x27click_through_open_rate\x27, round(\$emailStats[\x27click_through_open_rate\x27] * 100, 2).\x27%\x27);
        }
    }

    /**
     * Trigger campaign event for opening of an email.
     *
     * @throws LogNotProcessedException
     * @throws LogPassedAndFailedException
     * @throws CannotProcessEventException
     * @throws NotSchedulableException
     */
    public function onEmailOpen(EmailOpenEvent \$event): void
    {
        \$email = \$event->getEmail();

        if (null !== \$email) {
            \$this->realTimeExecutioner->execute(\x27email.open\x27, \$email, \x27email\x27, \$email->getId());
        }
    }

    /**
     * Trigger campaign event for reply to an email.
     *
     * @throws CannotProcessEventException
     * @throws LogNotProcessedException
     * @throws LogPassedAndFailedException
     * @throws NotSchedulableException
     */
    public function onEmailReply(EmailReplyEvent \$event): void
    {
        \$email = \$event->getEmail();
        if (null !== \$email) {
            \$this->realTimeExecutioner->execute(\x27email.reply\x27, \$email, \x27email\x27, \$email->getId());
        }
    }

    public function onCampaignTriggerDecision(CampaignExecutionEvent \$event): CampaignExecutionEvent
    {
        /** @var Email \$eventDetails */
        \$eventDetails = \$event->getEventDetails();
        \$eventParent  = \$event->getEvent()[\x27parent\x27];
        \$eventConfig  = \$event->getConfig();

        if (null == \$eventDetails) {
            return \$event->setResult(false);
        }

        // check to see if the parent event is a \"send email\" event and that it matches the current email opened or clicked
        if (!empty(\$eventParent) && \x27email.send\x27 === \$eventParent[\x27type\x27]) {
            // click decision
            if (\$event->checkContext(\x27email.click\x27)) {
                /** @var Hit \$hit */
                \$hit = \$eventDetails;
                if (in_array((int) \$eventParent[\x27properties\x27][\x27email\x27], \$eventDetails->getEmail()->getRelatedEntityIds())) {
                    if (!empty(\$eventConfig[\x27urls\x27][\x27list\x27])) {
                        \$limitToUrls = (array) \$eventConfig[\x27urls\x27][\x27list\x27];
                        if (UrlMatcher::hasMatch(\$limitToUrls, \$hit->getUrl())) {
                            return \$event->setResult(true);
                        }
                    } else {
                        return \$event->setResult(true);
                    }
                }

                return \$event->setResult(false);
            } elseif (\$event->checkContext(\x27email.open\x27)) {
                // open decision
                return \$event->setResult(in_array((int) \$eventParent[\x27properties\x27][\x27email\x27], \$eventDetails->getRelatedEntityIds()));
            } elseif (\$event->checkContext(\x27email.reply\x27)) {
                // reply decision
                return \$event->setResult(in_array((int) \$eventParent[\x27properties\x27][\x27email\x27], \$eventDetails->getRelatedEntityIds()));
            }
        }

        return \$event->setResult(false);
    }

    /**
     * Triggers the action which sends email to contacts.
     *
     * @throws ORMException
     * @throws NoContactsFoundException
     */
    public function onCampaignTriggerActionSendEmailToContact(PendingEvent \$event): void
    {
        if (!\$event->checkContext(\x27email.send\x27)) {
            return;
        }

        \$config  = \$event->getEvent()->getProperties();

        if (!isset(\$config[\x27email\x27])) {
            \$event->passAllWithError(\$this->translator->trans(\x27mautic.email.campaign.event.failure_missing_email\x27));

            return;
        }

        \$emailId = (int) \$config[\x27email\x27];
        \$email   = \$this->emailModel->getEntity(\$emailId);

        if (!\$email || !\$email->isPublished()) {
            \$event->passAllWithError(\$this->translator->trans(\x27mautic.email.campaign.event.failure_missing_email\x27));

            return;
        }
        \$event->setChannel(\x27email\x27, \$emailId);

        \$type    = \$config[\x27email_type\x27] ?? MailHelper::EMAIL_TYPE_TRANSACTIONAL;
        \$options = [
            \x27source\x27         => [\x27campaign.event\x27, \$event->getEvent()->getId()],
            \x27email_attempts\x27 => \$config[\x27attempts\x27] ?? 3,
            \x27email_priority\x27 => \$config[\x27priority\x27] ?? 2,
            \x27email_type\x27     => \$type,
            \x27return_errors\x27  => true,
            \x27dnc_as_error\x27   => true,
            \x27customHeaders\x27  => [
                \x27X-EMAIL-ID\x27 => \$emailId,
            ],
            \x27ignoreDNC\x27      => MailHelper::EMAIL_TYPE_TRANSACTIONAL === \$type,
        ];

        // Determine if this email is transactional/marketing
        \$pending         = \$event->getPending();
        \$contacts        = \$event->getContacts();
        \$contactIds      = \$event->getContactIds();
        \$credentialArray = [];
        \$emailCategory   = \$email->getCategory() ? \$email->getCategory()->getId() : null;

        foreach (\$contacts as \$logId => \$contact) {
            \$leadCredentials                      = \$contact->getProfileFields();
            \$leadCredentials[\x27primaryIdentifier\x27] = \$contact->getPrimaryIdentifier();
            // Set owner_id to support the \"Owner is mailer\" feature
            if (\$contact->getOwner()) {
                \$leadCredentials[\x27owner_id\x27] = \$contact->getOwner()->getId();
            }

            if (empty(\$leadCredentials[\x27email\x27])) {
                // Pass with a note to the UI because no use retrying
                \$event->passWithError(
                    \$pending->get(\$logId),
                    \$this->translator->trans(
                        \x27mautic.email.contact_has_no_email\x27,
                        [\x27%contact%\x27 => \$contact->getPrimaryIdentifier()]
                    )
                );
                unset(\$contactIds[\$contact->getId()]);
                continue;
            }

            \$categories = \$this->leadModel->getUnsubscribedLeadCategoriesIds(\$contact);
            if (\$emailCategory && !empty(\$categories) && in_array(\$emailCategory, \$categories)) {
                // Pass with a note to the UI because no use retrying
                \$event->passWithError(
                    \$pending->get(\$logId),
                    \$this->translator->trans(
                        \x27mautic.email.contact_has_unsubscribed_from_category\x27,
                        [\x27%contact%\x27 => \$contact->getPrimaryIdentifier(), \x27%category%\x27 => \$emailCategory]
                    )
                );
                unset(\$contactIds[\$contact->getId()]);
                continue;
            }

            \$credentialArray[\$logId] = \$leadCredentials;
        }

        if (MailHelper::EMAIL_TYPE_MARKETING == \$type) {
            \$statRepository = \$this->emailModel->getStatRepository();
            // Determine if this lead has received the email before and if so, don\x27t send it again
            \$stats = \$statRepository->getSentCountForContacts(\$contactIds, \$emailId);

            // Merge stats from variant children
            foreach (\$email->getVariantChildren() as \$child) {
                \$stats = array_merge(
                    \$stats,
                    \$statRepository->getSentCountForContacts(\$contactIds, \$child->getId())
                );
            }

            foreach (\$stats as \$contactId => \$sentCount) {
                /** @var LeadEventLog \$log */
                \$log = \$event->findLogByContactId(\$contactId);
                // Pass with a note to the UI because no use retrying
                \$event->passWithError(
                    \$log,
                    \$this->translator->trans(\x27mautic.email.contact_already_received_marketing_email\x27, [\x27%contact%\x27 => \$credentialArray[\$log->getId()][\x27primaryIdentifier\x27]])
                );
                unset(\$credentialArray[\$log->getId()]);
            }
        }

        if (count(\$credentialArray)) {
            \$errors = \$this->emailModel->sendEmail(\$email, \$credentialArray, \$options);

            // Fail those that failed to send
            foreach (\$errors as \$failedContactId => \$reason) {
                \$log = \$event->findLogByContactId(\$failedContactId);
                unset(\$credentialArray[\$log->getId()]);

                if (\$this->translator->trans(\x27mautic.email.dnc\x27) === \$reason) {
                    // Do not log DNC as errors because they\x27ll be retried rather just let the UI know
                    \$event->passWithError(\$log, \$reason);
                    continue;
                }

                \$event->fail(\$log, \$reason);
            }

            // Pass everyone else
            foreach (array_keys(\$credentialArray) as \$logId) {
                \$event->pass(\$pending->get(\$logId));
            }
        }
    }

    /**
     * @throws ORMException
     */
    public function onCampaignTriggerActionSendEmailToUser(PendingEvent \$event): void
    {
        if (!\$event->checkContext(\x27email.send.to.user\x27)) {
            return;
        }

        \$config   = \$event->getEvent()->getProperties();
        \$contacts = \$event->getContacts();
        \$pending  = \$event->getPending();

        /**
         * @var int  \$logId
         * @var Lead \$contact
         */
        foreach (\$contacts as \$logId => \$contact) {
            try {
                \$this->sendEmailToUser->sendEmailToUsers(\$config, \$contact);
                \$event->pass(\$pending->get(\$logId));
            } catch (EmailCouldNotBeSentException \$e) {
                \$event->fail(\$pending->get(\$logId), \$e->getMessage());
            }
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
        return "@bundles/EmailBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/CampaignSubscriber.php");
    }
}
