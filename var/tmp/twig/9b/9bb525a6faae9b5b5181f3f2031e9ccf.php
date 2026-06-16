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

/* @bundles/ConfigBundle/Controller/ConfigController.php */
class __TwigTemplate_66fb04b2ee6dbc8d59c8c0fe3c4c2f71 extends Template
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

namespace Mautic\\ConfigBundle\\Controller;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Mautic\\ConfigBundle\\Form\\Type\\ConfigType;
use Mautic\\ConfigBundle\\Mapper\\ConfigMapper;
use Mautic\\CoreBundle\\Configurator\\Configurator;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Helper\\BundleHelper;
use Mautic\\CoreBundle\\Helper\\CacheHelper;
use Mautic\\CoreBundle\\Helper\\EncryptionHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;

class ConfigController extends FormController
{
    /**
     * Controller action for editing the application configuration.
     *
     * @return JsonResponse|Response
     */
    public function editAction(Request \$request, BundleHelper \$bundleHelper, Configurator \$configurator, CacheHelper \$cacheHelper, PathsHelper \$pathsHelper, ConfigMapper \$configMapper, TokenStorageInterface \$tokenStorage)
    {
        // admin only allowed
        if (!\$this->user->isAdmin()) {
            return \$this->accessDenied();
        }

        \$event      = new ConfigBuilderEvent(\$bundleHelper);
        \$dispatcher = \$this->dispatcher;
        \$dispatcher->dispatch(\$event, ConfigEvents::CONFIG_ON_GENERATE);
        \$fileFields = \$event->getFileFields();
        \$formThemes = \$event->getFormThemes();

        \$formConfigs = \$configMapper->bindFormConfigsWithRealValues(\$event->getForms());

        \$this->mergeParamsWithLocal(\$formConfigs, \$pathsHelper);

        // Create the form
        \$action = \$this->generateUrl(\x27mautic_config_action\x27, [\x27objectAction\x27 => \x27edit\x27]);
        \$form   = \$this->formFactory->create(
            ConfigType::class,
            \$formConfigs,
            [
                \x27action\x27     => \$action,
                \x27fileFields\x27 => \$fileFields,
            ]
        );

        \$originalNormData = \$form->getNormData();

        \$isWritable = \$configurator->isFileWritable();
        \$openTab    = null;

        // Check for a submitted form and process it
        if (\x27POST\x27 == \$request->getMethod()) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                \$isValid = false;
                if (\$isWritable && \$isValid = \$this->isFormValid(\$form)) {
                    // Bind request to the form
                    \$post     = \$request->request;

                    /** @var mixed[] \$formData */
                    \$formData = \$form->getData();

                    // Dispatch pre-save event. Bundles may need to modify some field values like passwords before save
                    \$configEvent = new ConfigEvent(\$formData, \$post);
                    \$configEvent
                        ->setOriginalNormData(\$originalNormData)
                        ->setNormData(\$form->getNormData());
                    \$dispatcher->dispatch(\$configEvent, ConfigEvents::CONFIG_PRE_SAVE);
                    \$formValues = \$configEvent->getConfig();

                    \$errors      = \$configEvent->getErrors();
                    \$fieldErrors = \$configEvent->getFieldErrors();

                    if (\$errors || \$fieldErrors) {
                        foreach (\$errors as \$message => \$messageVars) {
                            \$form->addError(
                                new FormError(\$this->translator->trans(\$message, \$messageVars, \x27validators\x27))
                            );
                        }

                        foreach (\$fieldErrors as \$key => \$fields) {
                            foreach (\$fields as \$field => \$fieldError) {
                                \$form[\$key][\$field]->addError(
                                    new FormError(\$this->translator->trans(\$fieldError[0], \$fieldError[1], \x27validators\x27))
                                );
                            }
                        }
                        \$isValid = false;
                    } else {
                        // Prevent these from getting overwritten with empty values
                        \$unsetIfEmpty = \$configEvent->getPreservedFields();
                        \$unsetIfEmpty = array_merge(\$unsetIfEmpty, \$fileFields);

                        // Merge each bundle\x27s updated configuration into the local configuration
                        foreach (\$formValues as \$object) {
                            \$checkThese = array_intersect(array_keys(\$object), \$unsetIfEmpty);
                            foreach (\$checkThese as \$checkMe) {
                                if (empty(\$object[\$checkMe])) {
                                    unset(\$object[\$checkMe]);
                                }
                            }

                            \$configurator->mergeParameters(\$object);
                        }

                        try {
                            // Ensure the config has a secret key
                            \$params = \$configurator->getParameters();
                            if (empty(\$params[\x27secret_key\x27])) {
                                \$configurator->mergeParameters([\x27secret_key\x27 => EncryptionHelper::generateKey()]);
                            }

                            \$configurator->write();
                            \$dispatcher->dispatch(\$configEvent, ConfigEvents::CONFIG_POST_SAVE);

                            \$this->addFlashMessage(\x27mautic.config.config.notice.updated\x27);

                            \$cacheHelper->refreshConfig();

                            if (!empty(\$formData[\x27coreconfig\x27][\x27last_shown_tab\x27])) {
                                \$openTab = \$formData[\x27coreconfig\x27][\x27last_shown_tab\x27];
                            }
                        } catch (\\RuntimeException \$exception) {
                            \$this->addFlashMessage(\x27mautic.config.config.error.not.updated\x27, [\x27%exception%\x27 => \$exception->getMessage()], \x27error\x27);
                        }

                        \$this->setLocale(\$request, \$tokenStorage, \$params);
                    }
                } elseif (!\$isWritable) {
                    \$form->addError(
                        new FormError(
                            \$this->translator->trans(\x27mautic.config.notwritable\x27)
                        )
                    );
                }
            }

            // If the form is saved or cancelled, redirect back to the dashboard
            if (\$cancelled || \$isValid) {
                if (!\$cancelled && \$this->isFormApplied(\$form)) {
                    \$redirectParameters = [\x27objectAction\x27 => \x27edit\x27];
                    if (\$openTab) {
                        \$redirectParameters[\x27tab\x27] = \$openTab;
                    }

                    return \$this->delegateRedirect(\$this->generateUrl(\x27mautic_config_action\x27, \$redirectParameters));
                }

                return \$this->delegateRedirect(\$this->generateUrl(\x27mautic_dashboard_index\x27));
            }
        }

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27tmpl\x27        => \$tmpl,
                    \x27security\x27    => \$this->security,
                    \x27form\x27        => \$form->createView(),
                    \x27formThemes\x27  => \$formThemes,
                    \x27formConfigs\x27 => \$formConfigs,
                    \x27isWritable\x27  => \$isWritable,
                ],
                \x27contentTemplate\x27 => \x27@MauticConfig/Config/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_config_index\x27,
                    \x27mauticContent\x27 => \x27config\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_config_action\x27, [\x27objectAction\x27 => \x27edit\x27]),
                ],
            ]
        );
    }

    /**
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function downloadAction(Request \$request, BundleHelper \$bundleHelper, \$objectId)
    {
        // admin only allowed
        if (!\$this->user->isAdmin()) {
            return \$this->accessDenied();
        }

        \$event      = new ConfigBuilderEvent(\$bundleHelper);
        \$dispatcher = \$this->dispatcher;
        \$dispatcher->dispatch(\$event, ConfigEvents::CONFIG_ON_GENERATE);

        // Extract and base64 encode file contents
        \$fileFields = \$event->getFileFields();

        if (!in_array(\$objectId, \$fileFields)) {
            return \$this->accessDenied();
        }

        \$content  = \$this->coreParametersHelper->get(\$objectId);
        \$filename = \$request->get(\x27filename\x27, \$objectId);

        if (\$decoded = base64_decode(\$content)) {
            \$response = new Response(\$decoded);
            \$response->headers->set(\x27Content-Type\x27, \x27application/force-download\x27);
            \$response->headers->set(\x27Content-Type\x27, \x27application/octet-stream\x27);
            \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$filename);
            \$response->headers->set(\x27Expires\x27, \x270\x27);
            \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
            \$response->headers->set(\x27Pragma\x27, \x27public\x27);

            return \$response;
        }

        return \$this->notFound();
    }

    /**
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function removeAction(BundleHelper \$bundleHelper, Configurator \$configurator, CacheHelper \$cacheHelper, \$objectId)
    {
        // admin only allowed
        if (!\$this->user->isAdmin()) {
            return \$this->accessDenied();
        }

        \$success    = 0;
        \$event      = new ConfigBuilderEvent(\$bundleHelper);
        \$dispatcher = \$this->dispatcher;
        \$dispatcher->dispatch(\$event, ConfigEvents::CONFIG_ON_GENERATE);

        // Extract and base64 encode file contents
        \$fileFields = \$event->getFileFields();

        if (in_array(\$objectId, \$fileFields)) {
            \$configurator->mergeParameters([\$objectId => null]);
            try {
                \$configurator->write();

                \$cacheHelper->refreshConfig();
                \$success = 1;
            } catch (\\Exception) {
            }
        }

        return new JsonResponse([\x27success\x27 => \$success]);
    }

    /**
     * Merges default parameters from each subscribed bundle with the local (real) params.
     */
    private function mergeParamsWithLocal(array &\$forms, PathsHelper \$pathsHelper): void
    {
        \$doNotChange     = \$this->coreParametersHelper->get(\x27mautic.security.restrictedConfigFields\x27);
        \$localConfigFile = \$pathsHelper->getLocalConfigurationFile();

        // Import the current local configuration, \$parameters is defined in this file

        \$parameters = [];
        include \$localConfigFile;

        /** @var mixed[] \$parameters */
        \$localParams = \$parameters;

        foreach (\$forms as &\$form) {
            // Merge the bundle params with the local params
            foreach (\$form[\x27parameters\x27] as \$key => \$value) {
                if (in_array(\$key, \$doNotChange)) {
                    unset(\$form[\x27parameters\x27][\$key]);
                } elseif (array_key_exists(\$key, \$localParams)) {// @phpstan-ignore function.impossibleType (Not sure what this is about)
                    \$paramValue               = \$localParams[\$key];
                    \$form[\x27parameters\x27][\$key] = \$paramValue;
                }
            }
        }
    }

    /**
     * @param array<string, string> \$params
     */
    private function setLocale(Request \$request, TokenStorageInterface \$tokenStorage, array \$params): void
    {
        \$me = \$tokenStorage->getToken()->getUser();
        assert(\$me instanceof User);
        \$locale = \$me->getLocale();

        if (empty(\$locale)) {
            \$locale = \$params[\x27locale\x27] ?? \$this->coreParametersHelper->get(\x27locale\x27);
        }

        \$request->getSession()->set(\x27_locale\x27, \$locale);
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
        return "@bundles/ConfigBundle/Controller/ConfigController.php";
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
        return new Source("", "@bundles/ConfigBundle/Controller/ConfigController.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Controller/ConfigController.php");
    }
}
