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

/* @bundles/IntegrationsBundle/Controller/ConfigController.php */
class __TwigTemplate_21627d291520be84d3b80e0a35ee795b extends Template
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

namespace Mautic\\IntegrationsBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Twig\\Extension\\FormExtension;
use Mautic\\IntegrationsBundle\\Event\\ConfigAuthUrlEvent;
use Mautic\\IntegrationsBundle\\Event\\ConfigSaveEvent;
use Mautic\\IntegrationsBundle\\Event\\FormLoadEvent;
use Mautic\\IntegrationsBundle\\Event\\KeysSaveEvent;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Form\\Type\\IntegrationConfigType;
use Mautic\\IntegrationsBundle\\Helper\\ConfigIntegrationsHelper;
use Mautic\\IntegrationsBundle\\Helper\\FieldMergerHelper;
use Mautic\\IntegrationsBundle\\Helper\\FieldValidationHelper;
use Mautic\\IntegrationsBundle\\Integration\\BasicIntegration;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormAuthInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormAuthorizeButtonInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormCallbackInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormFeatureSettingsInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormFeaturesInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormNotesInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormSyncInterface;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\PluginBundle\\Entity\\Integration;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\Session\\Session;

class ConfigController extends AbstractFormController
{
    /**
     * @var BasicIntegration|ConfigFormInterface
     */
    private \$integrationObject;

    /**
     * @var Integration
     */
    private \$integrationConfiguration;

    /**
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function editAction(
        Request \$request,
        ConfigIntegrationsHelper \$integrationsHelper,
        EventDispatcherInterface \$dispatcher,
        FieldValidationHelper \$fieldValidator,
        FormFactoryInterface \$formFactory,
        FormExtension \$formExtension,
        string \$integration,
    ) {
        // Check ACL
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }

        try {
            \$this->integrationObject        = \$integrationsHelper->getIntegration(\$integration);
            \$this->integrationConfiguration = \$this->integrationObject->getIntegrationConfiguration();
        } catch (IntegrationNotFoundException) {
            return \$this->notFound();
        }

        \$event = new FormLoadEvent(\$this->integrationConfiguration);
        \$dispatcher->dispatch(\$event, IntegrationEvents::INTEGRATION_CONFIG_FORM_LOAD);

        // Create the form
        \$form = \$this->getForm(\$formFactory);

        if (Request::METHOD_POST === \$request->getMethod()) {
            return \$this->submitForm(\$request, \$integrationsHelper, \$fieldValidator, \$dispatcher, \$formFactory, \$formExtension, \$form);
        }

        // Clear the session of previously stored fields in case it got stuck
        /** @var Session \$session */
        \$session = \$request->getSession();
        \$session->remove(\"\$integration-fields\");

        return \$this->showForm(\$request, \$form, \$formExtension);
    }

    /**
     * @param FormInterface<mixed> \$form
     */
    private function submitForm(
        Request \$request,
        ConfigIntegrationsHelper \$integrationsHelper,
        FieldValidationHelper \$fieldValidator,
        EventDispatcherInterface \$eventDispatcher,
        FormFactoryInterface \$formFactory,
        FormExtension \$formExtension,
        FormInterface \$form,
    ): JsonResponse|Response {
        if (\$this->isFormCancelled(\$form)) {
            return \$this->closeForm(\$request);
        }

        // Get the fields before the form binds partial data due to pagination
        \$settings          = \$this->integrationConfiguration->getFeatureSettings();
        \$fieldMappings     = \$settings[\x27sync\x27][\x27fieldMappings\x27] ?? [];
        \$oldApiKeys        = \$this->integrationConfiguration->getApiKeys();

        // Submit the form
        \$form->handleRequest(\$request);

        \$configEvent = new KeysSaveEvent(\$this->integrationConfiguration, \$oldApiKeys);
        \$this->dispatcher->dispatch(\$configEvent, IntegrationEvents::INTEGRATION_API_KEYS_BEFORE_SAVE);

        if (\$this->integrationObject instanceof ConfigFormSyncInterface) {
            \$integration   = \$this->integrationObject->getName();
            \$settings      = \$this->integrationConfiguration->getFeatureSettings();
            \$session       = \$request->getSession();
            \$updatedFields = \$session->get(\"\$integration-fields\", []);

            \$fieldMerger = new FieldMergerHelper(\$this->integrationObject, \$fieldMappings);

            foreach (\$updatedFields as \$object => \$fields) {
                \$fieldMerger->mergeSyncFieldMapping(\$object, \$fields);
            }

            \$settings[\x27sync\x27][\x27fieldMappings\x27] = \$fieldMerger->getFieldMappings();

            \$fieldValidator->validateRequiredFields(\$form, \$this->integrationObject, \$settings[\x27sync\x27][\x27fieldMappings\x27]);

            \$this->integrationConfiguration->setFeatureSettings(\$settings);
        }

        // Dispatch event prior to saving the Integration. Bundles/plugins may need to modify some field values before save
        \$configEvent = new ConfigSaveEvent(\$this->integrationConfiguration);
        \$eventDispatcher->dispatch(\$configEvent, IntegrationEvents::INTEGRATION_CONFIG_BEFORE_SAVE);

        // Show the form if there are errors and the plugin is published or the authorized button was clicked
        \$integrationDetailsPost = \$request->request->all()[\x27integration_details\x27] ?? [];
        \$authorize              = !empty(\$integrationDetailsPost[\x27in_auth\x27]);
        if (\$form->isSubmitted() && !\$form->isValid() && (\$this->integrationConfiguration->getIsPublished() || \$authorize)) {
            return \$this->showForm(\$request, \$form, \$formExtension);
        }

        // Save the integration configuration
        \$integrationsHelper->saveIntegrationConfiguration(\$this->integrationConfiguration);

        // Dispatch after save event
        \$eventDispatcher->dispatch(\$configEvent, IntegrationEvents::INTEGRATION_CONFIG_AFTER_SAVE);

        // Show the form if the apply button was clicked
        if (\$this->isFormApplied(\$form)) {
            // Regenerate the form
            \$this->resetFieldsInSession(\$request);
            \$form = \$this->getForm(\$formFactory);

            return \$this->showForm(\$request, \$form, \$formExtension);
        }

        // Otherwise close the modal
        return \$this->closeForm(\$request);
    }

    /**
     * @return FormInterface<mixed>
     */
    private function getForm(FormFactoryInterface \$formFactory): FormInterface
    {
        return \$formFactory->create(
            \$this->integrationObject->getConfigFormName() ?: IntegrationConfigType::class,
            \$this->integrationConfiguration,
            [
                \x27action\x27      => \$this->generateUrl(\x27mautic_integration_config\x27, [\x27integration\x27 => \$this->integrationObject->getName()]),
                \x27integration\x27 => \$this->integrationObject->getName(),
            ]
        );
    }

    /**
     * @param FormInterface<mixed> \$form
     */
    private function showForm(Request \$request, FormInterface \$form, FormExtension \$formExtension): Response
    {
        \$integrationObject = \$this->integrationObject;
        \$formView          = \$form->createView();

        \$showFeaturesTab = \$integrationObject instanceof ConfigFormFeaturesInterface
            || \$integrationObject instanceof ConfigFormSyncInterface
            || \$integrationObject instanceof ConfigFormFeatureSettingsInterface;

        \$hasFeatureErrors = (
            \$integrationObject instanceof ConfigFormFeatureSettingsInterface
            && \$formExtension->containsErrors(\$formView[\x27featureSettings\x27][\x27integration\x27])
        ) || (
            isset(\$formView[\x27featureSettings\x27][\x27sync\x27][\x27integration\x27])
            && \$formExtension->containsErrors(\$formView[\x27featureSettings\x27][\x27sync\x27][\x27integration\x27])
        );

        \$hasAuthErrors = \$integrationObject instanceof ConfigFormAuthInterface && \$formExtension->containsErrors(\$formView[\x27apiKeys\x27]);

        \$useSyncFeatures = \$integrationObject instanceof ConfigFormSyncInterface;

        \$useFeatureSettings = \$integrationObject instanceof ConfigFormFeatureSettingsInterface;

        \$useAuthorizationUrl = \$integrationObject instanceof ConfigFormAuthorizeButtonInterface;

        \$callbackUrl = \$integrationObject instanceof ConfigFormCallbackInterface ?
            \$integrationObject->getRedirectUri()
            : false;

        \$useConfigFormNotes = \$integrationObject instanceof ConfigFormNotesInterface;

        \$plugin  = \$integrationObject->getIntegrationSettings()->getPlugin();
        \$version = \$plugin?->getVersion();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27integrationObject\x27   => \$integrationObject,
                    \x27form\x27                => \$formView,
                    \x27activeTab\x27           => \$request->get(\x27activeTab\x27),
                    \x27showFeaturesTab\x27     => \$showFeaturesTab,
                    \x27hasFeatureErrors\x27    => \$hasFeatureErrors,
                    \x27hasAuthErrors\x27       => \$hasAuthErrors,
                    \x27useSyncFeatures\x27     => \$useSyncFeatures,
                    \x27useFeatureSettings\x27  => \$useFeatureSettings,
                    \x27useAuthorizationUrl\x27 => \$useAuthorizationUrl,
                    \x27callbackUrl\x27         => \$callbackUrl,
                    \x27useConfigFormNotes\x27  => \$useConfigFormNotes,
                ],
                \x27contentTemplate\x27 => \$integrationObject->getConfigFormContentTemplate()
                    ?: \x27@Integrations/Config/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_plugin_index\x27,
                    \x27mauticContent\x27 => \x27integrationsConfig\x27,
                    \x27route\x27         => false,
                    \x27pluginVersion\x27 => \$version,
                ],
            ]
        );
    }

    private function closeForm(Request \$request): JsonResponse
    {
        \$this->resetFieldsInSession(\$request);

        \$response = [
            \x27closeModal\x27    => 1,
            \x27enabled\x27       => \$this->integrationConfiguration->getIsPublished(),
            \x27name\x27          => \$this->integrationConfiguration->getName(),
            \x27mauticContent\x27 => \x27integrationsConfig\x27,
            \x27flashes\x27       => \$this->getFlashContent(),
        ];

        if (\$this->integrationObject instanceof ConfigFormAuthorizeButtonInterface) {
            // Dispatch event to allow listeners to extract information and/or manipulate the URL
            \$authUrl      = \$this->integrationObject->getAuthorizationUrl();
            \$authUrlEvent = new ConfigAuthUrlEvent(\$this->integrationConfiguration, \$authUrl);
            \$this->dispatcher->dispatch(\$authUrlEvent, IntegrationEvents::INTEGRATION_CONFIG_ON_GENERATE_AUTH_URL);

            \$response[\x27authUrl\x27] = \$authUrlEvent->getAuthUrl();
        }

        return new JsonResponse(\$response);
    }

    private function resetFieldsInSession(Request \$request): void
    {
        \$session = \$request->getSession();
        \$session->remove(\"{\$this->integrationObject->getName()}-fields\");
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
        return "@bundles/IntegrationsBundle/Controller/ConfigController.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Controller/ConfigController.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Controller/ConfigController.php");
    }
}
