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

/* @bundles/FormBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_68cb61aec76c579387ab3e5ff6c92d0e extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CampaignBundle\\Executioner\\RealTimeExecutioner;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\Form\\Type\\CampaignEventFormFieldValueType;
use Mautic\\FormBundle\\Form\\Type\\CampaignEventFormSubmitType;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FormModel \$formModel,
        private SubmissionModel \$formSubmissionModel,
        private RealTimeExecutioner \$realTimeExecutioner,
        private FormFieldHelper \$formFieldHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD         => [\x27onCampaignBuild\x27, 0],
            FormEvents::FORM_ON_SUBMIT                => [\x27onFormSubmit\x27, 0],
            FormEvents::ON_CAMPAIGN_TRIGGER_DECISION  => [\x27onCampaignTriggerDecision\x27, 0],
            FormEvents::ON_CAMPAIGN_TRIGGER_CONDITION => [\x27onCampaignTriggerCondition\x27, 0],
        ];
    }

    /**
     * Add the option to the list.
     */
    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$trigger = [
            \x27label\x27       => \x27mautic.form.campaign.event.submit\x27,
            \x27description\x27 => \x27mautic.form.campaign.event.submit_descr\x27,
            \x27formType\x27    => CampaignEventFormSubmitType::class,
            \x27eventName\x27   => FormEvents::ON_CAMPAIGN_TRIGGER_DECISION,
        ];
        \$event->addDecision(\x27form.submit\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.form.campaign.event.field_value\x27,
            \x27description\x27 => \x27mautic.form.campaign.event.field_value_descr\x27,
            \x27formType\x27    => CampaignEventFormFieldValueType::class,
            \x27formTheme\x27   => \x27@MauticForm/FormTheme/FieldValueCondition/_campaignevent_form_field_value_widget.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];
        \$event->addCondition(\x27form.field_value\x27, \$trigger);
    }

    /**
     * Trigger campaign event for when a form is submitted.
     */
    public function onFormSubmit(SubmissionEvent \$event): void
    {
        \$form = \$event->getSubmission()->getForm();
        \$this->realTimeExecutioner->execute(\x27form.submit\x27, \$form, \x27form\x27, \$form->getId());
    }

    public function onCampaignTriggerDecision(CampaignExecutionEvent \$event)
    {
        \$eventDetails = \$event->getEventDetails();

        if (null === \$eventDetails) {
            return \$event->setResult(true);
        }

        \$limitToForms = \$event->getConfig()[\x27forms\x27];

        // check against selected forms
        if (!empty(\$limitToForms) && !in_array(\$eventDetails->getId(), \$limitToForms)) {
            return \$event->setResult(false);
        }

        return \$event->setResult(true);
    }

    public function onCampaignTriggerCondition(CampaignExecutionEvent \$event)
    {
        \$lead = \$event->getLead();

        if (!\$lead || !\$lead->getId()) {
            return \$event->setResult(false);
        }

        \$operators = \$this->formModel->getFilterExpressionFunctions();
        \$form      = \$this->formModel->getRepository()->findOneById(\$event->getConfig()[\x27form\x27]);

        if (!\$form || !\$form->getId()) {
            return \$event->setResult(false);
        }

        \$field = \$this->formModel->findFormFieldByAlias(\$form, \$event->getConfig()[\x27field\x27]);

        \$filter = \$this->formFieldHelper->getFieldFilter(\$field->getType());
        \$value  = InputHelper::_(\$event->getConfig()[\x27value\x27], \$filter);

        \$result = \$this->formSubmissionModel->getRepository()->compareValue(
            \$lead->getId(),
            \$form->getId(),
            \$form->getAlias(),
            \$event->getConfig()[\x27field\x27],
            \$value,
            \$operators[\$event->getConfig()[\x27operator\x27]][\x27expr\x27],
            \$field ? \$field->getType() : null
        );

        \$event->setChannel(\x27form\x27, \$form->getId());

        return \$event->setResult(\$result);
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
        return "@bundles/FormBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/CampaignSubscriber.php");
    }
}
