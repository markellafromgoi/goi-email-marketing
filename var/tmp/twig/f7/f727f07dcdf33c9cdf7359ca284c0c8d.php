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

/* @bundles/EmailBundle/EventListener/FormSubscriber.php */
class __TwigTemplate_6c6379204cc08e367a0beecd9ddb4d03 extends Template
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
use Mautic\\EmailBundle\\Form\\Type\\EmailSendType;
use Mautic\\EmailBundle\\Form\\Type\\FormSubmitActionUserEmailType;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class FormSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EmailModel \$emailModel,
        private ContactTracker \$contactTracker,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_ON_BUILD            => [\x27onFormBuilder\x27, 0],
            FormEvents::ON_EXECUTE_SUBMIT_ACTION => [
                [\x27onFormSubmitActionSendEmail\x27, 0],
            ],
        ];
    }

    /**
     * Add a send email actions to available form submit actions.
     */
    public function onFormBuilder(FormBuilderEvent \$event): void
    {
        \$event->addSubmitAction(\x27email.send.user\x27, [
            \x27group\x27       => \x27mautic.email.actions\x27,
            \x27label\x27       => \x27mautic.email.form.action.sendemail.admin\x27,
            \x27description\x27 => \x27mautic.email.form.action.sendemail.admin.descr\x27,
            \x27formType\x27    => FormSubmitActionUserEmailType::class,
            \x27formTheme\x27   => \x27@MauticEmail/FormTheme/FormAction/_formaction_properties_useremail_row.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticEmail/Action/email.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27email.send.lead\x27, [
            \x27group\x27           => \x27mautic.email.actions\x27,
            \x27label\x27           => \x27mautic.email.form.action.sendemail.lead\x27,
            \x27description\x27     => \x27mautic.email.form.action.sendemail.lead.descr\x27,
            \x27formType\x27        => EmailSendType::class,
            \x27formTypeOptions\x27 => [\x27update_select\x27 => \x27formaction_properties_email\x27],
            \x27formTheme\x27       => \x27@MauticEmail/FormTheme/EmailSendList/emailsend_list_row.html.twig\x27,
            \x27eventName\x27       => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27        => \x27@MauticEmail/Action/email.html.twig\x27,
        ]);
    }

    /**
     * @throws ORMException
     */
    public function onFormSubmitActionSendEmail(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27email.send.user\x27) && false === \$event->checkContext(\x27email.send.lead\x27)) {
            return;
        }

        \$properties = \$event->getAction()->getProperties();
        \$emailId    = isset(\$properties[\x27useremail\x27]) ? (int) \$properties[\x27useremail\x27][\x27email\x27] : (int) \$properties[\x27email\x27];
        \$email      = \$this->emailModel->getEntity(\$emailId);

        if (null === \$email || false === \$email->isPublished()) {
            return;
        }

        \$currentLead = \$this->getCurrentLead(\$event->getActionFeedback());

        if (isset(\$properties[\x27user_id\x27]) && \$properties[\x27user_id\x27]) {
            \$this->emailModel->sendEmailToUser(\$email, \$properties[\x27user_id\x27], \$currentLead, \$event->getTokens());
        } elseif (isset(\$currentLead[\x27email\x27])) {
            \$this->emailModel->sendEmail(\$email, \$currentLead, [
                \x27source\x27    => [\x27form\x27, \$event->getAction()->getForm()->getId()],
                \x27tokens\x27    => \$event->getTokens(),
                \x27ignoreDNC\x27 => true,
            ]);
        }
    }

    private function getCurrentLead(array \$feedback): ?array
    {
        // Deal with Lead email
        if (!empty(\$feedback[\x27lead.create\x27][\x27lead\x27])) {
            // the lead was just created via the lead.create action
            \$currentLead = \$feedback[\x27lead.create\x27][\x27lead\x27];
        } else {
            \$currentLead = \$this->contactTracker->getContact();
        }

        if (\$currentLead instanceof Lead) {
            \$currentLead = \$currentLead->getProfileFields();
        }

        return \$currentLead;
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
        return "@bundles/EmailBundle/EventListener/FormSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/FormSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/FormSubscriber.php");
    }
}
