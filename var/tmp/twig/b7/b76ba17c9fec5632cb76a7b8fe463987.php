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

/* @bundles/LeadBundle/EventListener/WebhookSubscriber.php */
class __TwigTemplate_f8d570172b3547f7478da60cb36e6787 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\LeadBundle\\Event\\ChannelSubscriptionChange;
use Mautic\\LeadBundle\\Event\\CompanyEvent;
use Mautic\\LeadBundle\\Event\\LeadChangeCompanyEvent;
use Mautic\\LeadBundle\\Event\\LeadEvent;
use Mautic\\LeadBundle\\Event\\ListChangeEvent;
use Mautic\\LeadBundle\\Event\\PointsChangeEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\WebhookBundle\\Event\\WebhookBuilderEvent;
use Mautic\\WebhookBundle\\Model\\WebhookModel;
use Mautic\\WebhookBundle\\WebhookEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class WebhookSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private WebhookModel \$webhookModel,
        private LeadModel \$leadModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            WebhookEvents::WEBHOOK_ON_BUILD          => [\x27onWebhookBuild\x27, 0],
            LeadEvents::LEAD_POST_SAVE               => [\x27onLeadNewUpdate\x27, 0],
            LeadEvents::LEAD_POINTS_CHANGE           => [\x27onLeadPointChange\x27, 0],
            LeadEvents::LEAD_POST_DELETE             => [\x27onLeadDelete\x27, 0],
            LeadEvents::CHANNEL_SUBSCRIPTION_CHANGED => [\x27onChannelSubscriptionChange\x27, 0],
            LeadEvents::LEAD_COMPANY_CHANGE          => [\x27onLeadCompanyChange\x27, 0],
            LeadEvents::COMPANY_POST_SAVE            => [\x27onCompanySave\x27, 0],
            LeadEvents::COMPANY_POST_DELETE          => [\x27onCompanyDelete\x27, 0],
            LeadEvents::LEAD_LIST_CHANGE             => [\x27onSegmentChange\x27, 0],
            LeadEvents::LEAD_LIST_BATCH_CHANGE       => [\x27onSegmentBatchChange\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onWebhookBuild(WebhookBuilderEvent \$event): void
    {
        // add checkbox to the webhook form for new leads
        \$event->addEvent(
            LeadEvents::LEAD_POST_SAVE.\x27_new\x27,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.new\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.new_desc\x27,
            ]
        );

        // checkbox for lead updates
        \$event->addEvent(
            LeadEvents::LEAD_POST_SAVE.\x27_update\x27,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.update\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.update_desc\x27,
            ]
        );

        // add a checkbox for points
        \$event->addEvent(
            LeadEvents::LEAD_POINTS_CHANGE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.points\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.points_desc\x27,
            ]
        );

        // lead deleted checkbox label & desc
        \$event->addEvent(
            LeadEvents::LEAD_POST_DELETE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.deleted\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.deleted_desc\x27,
            ]
        );

        // add a checkbox for do not contact changes
        \$event->addEvent(
            LeadEvents::CHANNEL_SUBSCRIPTION_CHANGED,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.dnc\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.dnc_desc\x27,
            ]
        );

        // add checkbox to the webhook form for new/updated companies
        \$event->addEvent(
            LeadEvents::LEAD_COMPANY_CHANGE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.company.change\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.company.change.desc\x27,
            ]
        );

        // add checkbox to the webhook form for new/updated companies
        \$event->addEvent(
            LeadEvents::COMPANY_POST_SAVE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.company.new_or_update\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.company.new_or_update_desc\x27,
            ]
        );

        // add checkbox to the webhook form for deleted companies
        \$event->addEvent(
            LeadEvents::COMPANY_POST_DELETE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.company.deleted\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.company.deleted_desc\x27,
            ]
        );

        // add checkbox to the webhook contact segment membership changed
        \$event->addEvent(
            LeadEvents::LEAD_LIST_CHANGE,
            [
                \x27label\x27       => \x27mautic.lead.webhook.event.lead.segment.change\x27,
                \x27description\x27 => \x27mautic.lead.webhook.event.lead.segment.change.desc\x27,
            ]
        );
    }

    public function onLeadNewUpdate(LeadEvent \$event): void
    {
        \$lead = \$event->getLead();
        if (\$lead->isAnonymous()) {
            // Ignore this contact
            return;
        }

        \$changes = \$lead->getChanges(true);

        if (empty(\$changes)) {
            return;
        }

        \$this->webhookModel->queueWebhooksByType(
            // Consider this a new contact if it was just identified, otherwise consider it updated
            !empty(\$changes[\x27dateIdentified\x27]) ? LeadEvents::LEAD_POST_SAVE.\x27_new\x27 : LeadEvents::LEAD_POST_SAVE.\x27_update\x27,
            [
                \x27contact\x27 => \$event->getLead(),
            ],
            [
                \x27leadDetails\x27,
                \x27userList\x27,
                \x27publishDetails\x27,
                \x27ipAddress\x27,
                \x27doNotContactList\x27,
                \x27tagList\x27,
            ]
        );
    }

    public function onLeadPointChange(PointsChangeEvent \$event): void
    {
        \$this->webhookModel->queueWebhooksByType(
            LeadEvents::LEAD_POINTS_CHANGE,
            [
                \x27contact\x27 => \$event->getLead(),
                \x27points\x27  => [
                    \x27old_points\x27 => \$event->getOldPoints(),
                    \x27new_points\x27 => \$event->getNewPoints(),
                ],
            ],
            [
                \x27leadDetails\x27,
                \x27userList\x27,
                \x27publishDetails\x27,
                \x27ipAddress\x27,
                \x27doNotContactList\x27,
                \x27tagList\x27,
            ]
        );
    }

    public function onLeadDelete(LeadEvent \$event): void
    {
        \$lead = \$event->getLead();
        \$this->webhookModel->queueWebhooksByType(
            LeadEvents::LEAD_POST_DELETE,
            [
                \x27id\x27      => \$lead->deletedId,
                \x27contact\x27 => \$lead,
            ],
            [
                \x27leadDetails\x27,
                \x27userList\x27,
                \x27publishDetails\x27,
                \x27doNotContactList\x27,
                \x27ipAddress\x27,
            ]
        );
    }

    public function onChannelSubscriptionChange(ChannelSubscriptionChange \$event): void
    {
        \$this->webhookModel->queueWebhooksByType(
            LeadEvents::CHANNEL_SUBSCRIPTION_CHANGED,
            [
                \x27contact\x27    => \$event->getLead(),
                \x27channel\x27    => \$event->getChannel(),
                \x27old_status\x27 => \$event->getOldStatusVerb(),
                \x27new_status\x27 => \$event->getNewStatusVerb(),
            ],
            [
                \x27leadDetails\x27,
                \x27userList\x27,
                \x27publishDetails\x27,
                \x27ipAddress\x27,
                \x27doNotContactList\x27,
                \x27tagList\x27,
            ]
        );
    }

    public function onLeadCompanyChange(LeadChangeCompanyEvent \$event): void
    {
        \$leads = \$event->getLeads();
        if (empty(\$leads)) {
            \$leads = [\$event->getLead()];
        }
        foreach (\$leads as \$lead) {
            \$this->webhookModel->queueWebhooksByType(
                LeadEvents::LEAD_COMPANY_CHANGE,
                [
                    \x27added\x27    => \$event->wasAdded(),
                    \x27contact\x27  => \$lead,
                    \x27company\x27  => \$event->getCompany(),
                ],
                [
                ]
            );
        }
    }

    public function onCompanySave(CompanyEvent \$event): void
    {
        \$this->webhookModel->queueWebhooksByType(
            LeadEvents::COMPANY_POST_SAVE,
            [
                \x27company\x27    => \$event->getCompany(),
            ]
        );
    }

    public function onCompanyDelete(CompanyEvent \$event): void
    {
        \$company = \$event->getCompany();
        \$this->webhookModel->queueWebhooksByType(
            LeadEvents::COMPANY_POST_DELETE,
            [
                \x27id\x27      => \$company->deletedId,
                \x27company\x27 => \$event->getCompany(),
            ]
        );
    }

    public function onSegmentChange(ListChangeEvent \$changeEvent): void
    {
        \$this->doSegmentChange(\$changeEvent);
    }

    public function onSegmentBatchChange(ListChangeEvent \$changeEvent): void
    {
        \$this->doSegmentChange(\$changeEvent);
    }

    private function doSegmentChange(ListChangeEvent \$changeEvent): void
    {
        \$contacts               = \$changeEvent->getLeads() ?? [\$changeEvent->getLead()];
        \$detachContactReference = false;
        foreach (\$contacts as \$contact) {
            if (is_array(\$contact)) {
                \$contact                = \$this->leadModel->getEntity(\$contact[\x27id\x27]);
                \$detachContactReference = true;
            }

            \$this->webhookModel->queueWebhooksByType(
                LeadEvents::LEAD_LIST_CHANGE,
                [
                    \x27contact\x27  => \$contact,
                    \x27segment\x27  => \$changeEvent->getList(),
                    \x27action\x27   => \$changeEvent->wasAdded() ? \x27added\x27 : \x27removed\x27,
                ]
            );

            if (\$detachContactReference) {
                \$detachContactReference = false;
                \$this->leadModel->getRepository()->detachEntity(\$contact);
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
        return "@bundles/LeadBundle/EventListener/WebhookSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/WebhookSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/WebhookSubscriber.php");
    }
}
