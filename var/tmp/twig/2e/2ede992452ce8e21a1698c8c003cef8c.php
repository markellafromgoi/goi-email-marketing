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

/* @bundles/PluginBundle/Controller/AjaxController.php */
class __TwigTemplate_d45ac1c396fbaef8e6aa6cc5e78f7f70 extends Template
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

namespace Mautic\\PluginBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\PluginBundle\\Form\\Type\\CompanyFieldsType;
use Mautic\\PluginBundle\\Form\\Type\\FieldsType;
use Mautic\\PluginBundle\\Form\\Type\\IntegrationCampaignsType;
use Mautic\\PluginBundle\\Form\\Type\\IntegrationConfigType;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PluginBundle\\Model\\PluginModel;
use Symfony\\Component\\HttpFoundation\\Request;

class AjaxController extends CommonAjaxController
{
    public function setIntegrationFilterAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$session      = \$request->getSession();
        \$pluginFilter = (int) \$request->get(\x27plugin\x27);
        \$session->set(\x27mautic.integrations.filter\x27, \$pluginFilter);

        return \$this->sendJsonResponse([\x27success\x27 => 1]);
    }

    /**
     * Get the HTML for list of fields.
     */
    public function getIntegrationFieldsAction(Request \$request, IntegrationHelper \$helper): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$integration = \$request->query->get(\x27integration\x27);
        \$settings    = \$request->query->all()[\x27settings\x27] ?? [];
        \$page        = \$request->query->get(\x27page\x27);

        \$dataArray = [\x27success\x27 => 0];

        if (!empty(\$integration) && !empty(\$settings)) {
            /** @var \\Mautic\\PluginBundle\\Integration\\AbstractIntegration \$integrationObject */
            \$integrationObject = \$helper->getIntegrationObject(\$integration);

            if (\$integrationObject) {
                if (!\$object = \$request->attributes->get(\x27object\x27)) {
                    \$object = \$settings[\x27object\x27] ?? \x27lead\x27;
                }

                \$isLead            = (\x27lead\x27 === \$object);
                \$integrationFields = (\$isLead)
                    ? \$integrationObject->getFormLeadFields(\$settings)
                    : \$integrationObject->getFormCompanyFields(
                        \$settings
                    );

                if (!empty(\$integrationFields)) {
                    \$session = \$request->getSession();
                    \$session->set(\x27mautic.plugin.\x27.\$integration.\x27.\x27.\$object.\x27.page\x27, \$page);

                    /** @var PluginModel \$pluginModel */
                    \$pluginModel = \$this->getModel(\x27plugin\x27);

                    // Get a list of custom form fields
                    \$mauticFields       = (\$isLead) ? \$pluginModel->getLeadFields() : \$pluginModel->getCompanyFields();
                    \$featureSettings    = \$integrationObject->getIntegrationSettings()->getFeatureSettings();
                    \$enableDataPriority = \$integrationObject->getDataPriority();
                    \$formType           = \$isLead ? \x27integration_fields\x27 : \x27integration_company_fields\x27;
                    \$form               = \$this->createForm(
                        \$isLead ? FieldsType::class : CompanyFieldsType::class,
                        \$featureSettings[\$object.\x27Fields\x27] ?? [],
                        [
                            \x27mautic_fields\x27        => \$mauticFields,
                            \x27data\x27                 => \$featureSettings,
                            \x27integration_fields\x27   => \$integrationFields,
                            \x27csrf_protection\x27      => false,
                            \x27integration_object\x27   => \$integrationObject,
                            \x27enable_data_priority\x27 => \$enableDataPriority,
                            \x27integration\x27          => \$integration,
                            \x27page\x27                 => \$page,
                            \x27limit\x27                => \$this->coreParametersHelper->get(\x27default_pagelimit\x27),
                        ]
                    );

                    \$html = \$this->render(\x27@MauticCore/Helper/blank_form.html.twig\x27, [
                        \x27form\x27      => \$form->createView(),
                        \x27formTheme\x27 => \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
                        \x27function\x27  => \x27row\x27,
                    ]
                    )->getContent();

                    if (!isset(\$settings[\x27prefix\x27])) {
                        \$prefix = \x27integration_details[featureSettings][\x27.\$object.\x27Fields]\x27;
                    } else {
                        \$prefix = \$settings[\x27prefix\x27];
                    }

                    \$idPrefix = str_replace([\x27][\x27, \x27[\x27, \x27]\x27], \x27_\x27, \$prefix);
                    if (str_ends_with(\$idPrefix, \x27_\x27)) {
                        \$idPrefix = substr(\$idPrefix, 0, -1);
                    }
                    \$html                 = preg_replace(\x27/\x27.\$form->getName().\x27\\[(.*?)\\]/\x27, \$prefix.\x27[\$1]\x27, \$html);
                    \$html                 = str_replace(\$form->getName(), \$idPrefix, \$html);
                    \$dataArray[\x27success\x27] = 1;
                    \$dataArray[\x27html\x27]    = \$html;
                }
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Get the HTML for integration properties.
     */
    public function getIntegrationConfigAction(Request \$request, IntegrationHelper \$integrationHelper): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$integration = \$request->query->get(\x27integration\x27);
        \$settings    = \$request->query->all()[\x27settings\x27] ?? [];
        \$dataArray   = [\x27success\x27 => 0];

        if (!empty(\$integration) && !empty(\$settings)) {
            /** @var \\Mautic\\PluginBundle\\Integration\\AbstractIntegration \$object */
            \$object = \$integrationHelper->getIntegrationObject(\$integration);

            if (\$object) {
                \$data           = \$statusData           = [];
                \$objectSettings = \$object->getIntegrationSettings();
                \$defaults       = \$objectSettings->getFeatureSettings();
                if (method_exists(\$object, \x27getCampaigns\x27)) {
                    \$campaigns = \$object->getCampaigns();
                    if (isset(\$campaigns[\x27records\x27]) && !empty(\$campaigns[\x27records\x27])) {
                        foreach (\$campaigns[\x27records\x27] as \$campaign) {
                            \$data[\$campaign[\x27Id\x27]] = \$campaign[\x27Name\x27];
                        }
                    }
                }
                \$form = \$this->createForm(IntegrationConfigType::class, \$defaults, [
                    \x27integration\x27     => \$object,
                    \x27csrf_protection\x27 => false,
                    \x27campaigns\x27       => \$data,
                ]);

                \$html = \$this->render(\x27@MauticCore/Helper/blank_form.html.twig\x27, [
                    \x27form\x27      => \$form->createView(),
                    \x27function\x27  => \x27widget\x27,
                    \x27formTheme\x27 => \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
                    \x27variables\x27 => [
                        \x27integration\x27 => \$object,
                    ],
                ])->getContent();

                \$prefix   = str_replace(\x27[integration]\x27, \x27[config]\x27, \$settings[\x27name\x27]);
                \$idPrefix = str_replace([\x27][\x27, \x27[\x27, \x27]\x27], \x27_\x27, \$prefix);
                if (str_ends_with(\$idPrefix, \x27_\x27)) {
                    \$idPrefix = substr(\$idPrefix, 0, -1);
                }

                \$html = preg_replace(\x27/integration_config\\[(.*?)\\]/\x27, \$prefix.\x27[\$1]\x27, \$html);
                \$html = str_replace(\x27integration_config\x27, \$idPrefix, \$html);

                \$dataArray[\x27success\x27] = 1;
                \$dataArray[\x27html\x27]    = \$html;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getIntegrationCampaignStatusAction(Request \$request, IntegrationHelper \$integrationHelper): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$integration = \$request->query->get(\x27integration\x27);
        \$campaign    = \$request->query->get(\x27campaign\x27);
        \$settings    = \$request->query->all()[\x27settings\x27] ?? [];
        \$dataArray   = [\x27success\x27 => 0];
        \$statusData  = [];
        if (!empty(\$integration) && !empty(\$campaign)) {
            /** @var \\Mautic\\PluginBundle\\Integration\\AbstractIntegration \$object */
            \$object = \$integrationHelper->getIntegrationObject(\$integration);

            if (\$object) {
                if (method_exists(\$object, \x27getCampaignMemberStatus\x27)) {
                    \$campaignMemberStatus = \$object->getCampaignMemberStatus(\$campaign);
                    if (isset(\$campaignMemberStatus[\x27records\x27]) && !empty(\$campaignMemberStatus[\x27records\x27])) {
                        foreach (\$campaignMemberStatus[\x27records\x27] as \$status) {
                            \$statusData[\$status[\x27Label\x27]] = \$status[\x27Label\x27];
                        }
                    }
                }
                \$form = \$this->createForm(IntegrationCampaignsType::class, \$statusData, [
                    \x27csrf_protection\x27       => false,
                    \x27campaignContactStatus\x27 => \$statusData,
                ]);

                \$html = \$this->render(\x27@MauticCore/Helper/blank_form.html.twig\x27, [
                    \x27form\x27      => \$form->createView(),
                    \x27formTheme\x27 => \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
                    \x27function\x27  => \x27widget\x27,
                    \x27variables\x27 => [
                        \x27integration\x27 => \$object,
                    ],
                ])->getContent();

                \$prefix = str_replace(\x27[integration]\x27, \x27[campaign_member_status][campaign_member_status]\x27, \$settings[\x27name\x27]);

                \$idPrefix = str_replace([\x27][\x27, \x27[\x27, \x27]\x27], \x27_\x27, \$prefix);

                if (str_ends_with(\$idPrefix, \x27_\x27)) {
                    \$idPrefix = substr(\$idPrefix, 0, -1);
                }

                \$html = preg_replace(\x27/integration_campaign_status_campaign_member_status\\[(.*?)\\]/\x27, \$prefix.\x27[\$1]\x27, \$html);
                \$html = str_replace(\x27integration_campaign_status_campaign_member_status\x27, \$idPrefix, \$html);
                \$html = str_replace(\x27integration_campaign_status[campaign_member_status]\x27, \$prefix, \$html);

                \$dataArray[\x27success\x27] = 1;
                \$dataArray[\x27html\x27]    = \$html;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function matchFieldsAction(Request \$request, IntegrationHelper \$integrationHelper): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$integration       = \$request->request->get(\x27integration\x27);
        \$integration_field = \$request->request->get(\x27integrationField\x27);
        \$mautic_field      = \$request->request->get(\x27mauticField\x27);
        \$update_mautic     = \$request->request->get(\x27updateMautic\x27);
        \$object            = \$request->request->get(\x27object\x27);

        \$integration_object = \$integrationHelper->getIntegrationObject(\$integration);
        \$entity             = \$integration_object->getIntegrationSettings();
        \$featureSettings    = \$entity->getFeatureSettings();
        \$doNotMatchField    = (\x27-1\x27 === \$mautic_field || \x27\x27 === \$mautic_field);
        if (\x27lead\x27 == \$object) {
            \$fields       = \x27leadFields\x27;
            \$updateFields = \x27update_mautic\x27;
        } else {
            \$fields       = \x27companyFields\x27;
            \$updateFields = \x27update_mautic_company\x27;
        }
        \$newFeatureSettings = [];
        if (\$doNotMatchField) {
            if (isset(\$featureSettings[\$updateFields]) && array_key_exists(\$integration_field, \$featureSettings[\$updateFields])) {
                unset(\$featureSettings[\$updateFields][\$integration_field]);
            }
            if (isset(\$featureSettings[\$fields]) && array_key_exists(\$integration_field, \$featureSettings[\$fields])) {
                unset(\$featureSettings[\$fields][\$integration_field]);
            }
            \$dataArray = [\x27success\x27 => 0];
        } else {
            \$newFeatureSettings[\$integration_field] = \$update_mautic;
            if (isset(\$featureSettings[\$updateFields])) {
                \$featureSettings[\$updateFields] = array_merge(\$featureSettings[\$updateFields], \$newFeatureSettings);
            } else {
                \$featureSettings[\$updateFields] = \$newFeatureSettings;
            }
            \$newFeatureSettings[\$integration_field] = \$mautic_field;
            if (isset(\$featureSettings[\$fields])) {
                \$featureSettings[\$fields] = array_merge(\$featureSettings[\$fields], \$newFeatureSettings);
            } else {
                \$featureSettings[\$fields] = \$newFeatureSettings;
            }

            \$dataArray = [\x27success\x27 => 1];
        }
        \$entity->setFeatureSettings(\$featureSettings);

        \$pluginModel = \$this->getModel(\x27plugin\x27);
        \\assert(\$pluginModel instanceof PluginModel);
        \$pluginModel->saveFeatureSettings(\$entity);

        return \$this->sendJsonResponse(\$dataArray);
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
        return "@bundles/PluginBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/PluginBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/PluginBundle/Controller/AjaxController.php");
    }
}
