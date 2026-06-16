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

/* @bundles/LeadBundle/Controller/FrequencyRuleTrait.php */
class __TwigTemplate_ec40c8b81a7668efe4d0eb8b0e63c7f5 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Form\\Type\\ContactFrequencyType;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;

trait FrequencyRuleTrait
{
    protected \$leadLists;

    protected \$dncChannels;

    /**
     * @var bool
     */
    protected \$isPublicView = false;

    private \\Mautic\\LeadBundle\\Model\\DoNotContact \$doNotContactModel;

    private ?RequestStack \$requestStack = null;

    /**
     * @param array \$viewParameters
     * @param bool  \$isPublic
     * @param bool  \$isPreferenceCenter
     *
     * @return true|FormInterface
     */
    protected function getFrequencyRuleForm(\$lead, &\$viewParameters = [], &\$data = null, \$isPublic = false, \$action = null, \$isPreferenceCenter = false)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);

        \$leadChannels = \$model->getContactChannels(\$lead);
        \$allChannels  = \$model->getPreferenceChannels();
        \$leadLists    = \$model->getLists(\$lead, true, true, \$isPublic, \$isPreferenceCenter);

        \$viewParameters = array_merge(
            \$viewParameters,
            [
                \x27leadsLists\x27   => \$leadLists,
                \x27channels\x27     => \$allChannels,
                \x27leadChannels\x27 => \$leadChannels,
            ]
        );

        // find the email
        \$currentChannelId = null;
        if (!empty(\$viewParameters[\x27idHash\x27])) {
            \$emailModel = \$this->getModel(\x27email\x27);
            \\assert(\$emailModel instanceof EmailModel);
            if (\$stat = \$emailModel->getEmailStatus(\$viewParameters[\x27idHash\x27])) {
                if (\$email = \$stat->getEmail()) {
                    \$currentChannelId = \$email->getId();
                }
            }
        }

        if (null == \$data) {
            \$data = \$this->getFrequencyRuleFormData(\$lead, \$allChannels, \$leadChannels, \$isPublic, null, \$isPreferenceCenter);
        }
        /** @var FormInterface \$form */
        \$form = \$this->formFactory->create(
            ContactFrequencyType::class,
            \$data,
            [
                \x27action\x27                   => \$action,
                \x27channels\x27                 => \$allChannels,
                \x27public_view\x27              => \$isPublic,
                \x27preference_center_only\x27   => \$isPreferenceCenter,
                \x27allow_extra_fields\x27       => true,
            ]
        );

        \$request = \$this->requestStack->getCurrentRequest();
        \\assert(null !== \$request);
        \$method = \$request->getMethod();
        if (\x27GET\x27 !== \$method) {
            if (!\$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    \$this->persistFrequencyRuleFormData(\$lead, \$form->getData(), \$allChannels, \$leadChannels, \$currentChannelId);

                    return true;
                }
            }
        }

        return \$form;
    }

    /**
     * @param bool \$isPublic
     */
    protected function getFrequencyRuleFormData(Lead \$lead, ?array \$allChannels = null, \$leadChannels = null, \$isPublic = false, \$frequencyRules = null, \$isPreferenceCenter = false): array
    {
        \$data = [];

        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);
        if (null === \$allChannels) {
            \$allChannels = \$model->getPreferenceChannels();
        }

        if (null === \$leadChannels) {
            \$leadChannels = \$model->getContactChannels(\$lead);
        }

        if (null === \$frequencyRules) {
            \$frequencyRules = \$model->getFrequencyRules(\$lead);
        }

        foreach (\$allChannels as \$channel) {
            if (isset(\$frequencyRules[\$channel])) {
                \$frequencyRule                                       = \$frequencyRules[\$channel];
                \$data[\x27lead_channels\x27][\x27frequency_number_\x27.\$channel] = \$frequencyRule[\x27frequency_number\x27];
                \$data[\x27lead_channels\x27][\x27frequency_time_\x27.\$channel]   = \$frequencyRule[\x27frequency_time\x27];
                if (\$frequencyRule[\x27pause_from_date\x27]) {
                    \$data[\x27lead_channels\x27][\x27contact_pause_start_date_\x27.\$channel] = new \\DateTime(\$frequencyRule[\x27pause_from_date\x27]);
                }

                if (\$frequencyRule[\x27pause_to_date\x27]) {
                    \$data[\x27lead_channels\x27][\x27contact_pause_end_date_\x27.\$channel] = new \\DateTime(\$frequencyRule[\x27pause_to_date\x27]);
                }

                if (!empty(\$frequencyRule[\x27preferred_channel\x27])) {
                    \$data[\x27lead_channels\x27][\x27preferred_channel\x27] = \$channel;
                }
            }
        }

        \$data[\x27global_categories\x27] = \$frequencyRules[\x27global_categories\x27] ?? \$model->getSubscribedAndNewCategoryIds(
            \$lead, [\x27global\x27, \x27email\x27]);

        \$this->leadLists    = \$model->getLists(\$lead, false, false, \$isPublic, \$isPreferenceCenter);
        \$data[\x27lead_lists\x27] = [];
        foreach (\$this->leadLists as \$leadList) {
            \$data[\x27lead_lists\x27][] = \$leadList->getId();
        }

        \$data[\x27lead_channels\x27][\x27subscribed_channels\x27] = \$leadChannels;
        \$this->isPublicView                           = \$isPublic;

        return \$data;
    }

    /**
     * @param int \$currentChannelId
     */
    protected function persistFrequencyRuleFormData(Lead \$lead, array \$formData, array \$allChannels, \$leadChannels, \$currentChannelId = null)
    {
        /** @var LeadModel \$leadModel */
        \$leadModel = \$this->getModel(\x27lead.lead\x27);

        \$dncModel = \$this->doNotContactModel;
        \\assert(\$dncModel instanceof \\Mautic\\LeadBundle\\Model\\DoNotContact);

        \$request = \$this->requestStack->getCurrentRequest();
        \\assert(null !== \$request);
        // iF subscribed_channels are enabled in form, then touch DNC
        if (isset(\$request->request->all()[\x27lead_contact_frequency_rules\x27][\x27lead_channels\x27])) {
            foreach (\$formData[\x27lead_channels\x27][\x27subscribed_channels\x27] as \$contactChannel) {
                if (!isset(\$leadChannels[\$contactChannel])) {
                    \$contactable = \$dncModel->isContactable(\$lead, \$contactChannel);
                    if (DoNotContact::UNSUBSCRIBED == \$contactable || DoNotContact::MANUAL == \$contactable) {
                        \$dncModel->removeDncForContact(\$lead->getId(), \$contactChannel);
                    }
                }
            }
            \$dncChannels = array_diff(\$allChannels, \$formData[\x27lead_channels\x27][\x27subscribed_channels\x27]);
            foreach (\$dncChannels as \$channel) {
                if (\$currentChannelId) {
                    \$channel = [\$channel => \$currentChannelId];
                }
                \$dncModel->addDncForContact(\$lead->getId(), \$channel, (\$this->isPublicView) ? DoNotContact::UNSUBSCRIBED : DoNotContact::MANUAL, \x27user\x27);
            }
        }
        \$leadModel->setFrequencyRules(\$lead, \$formData, \$this->leadLists);
    }

    #[\\Symfony\\Contracts\\Service\\Attribute\\Required]
    public function setDoNotContactModel(\\Mautic\\LeadBundle\\Model\\DoNotContact \$doNotContactModel): void
    {
        \$this->doNotContactModel = \$doNotContactModel;
    }

    /**
     * The name is different, so it won\x27t collide with other setters.
     */
    #[\\Symfony\\Contracts\\Service\\Attribute\\Required]
    public function setRequestStackObject(RequestStack \$requestStack): void
    {
        \$this->requestStack = \$requestStack;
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
        return "@bundles/LeadBundle/Controller/FrequencyRuleTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/FrequencyRuleTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/FrequencyRuleTrait.php");
    }
}
