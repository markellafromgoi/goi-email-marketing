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

/* @bundles/PluginBundle/Controller/PluginController.php */
class __TwigTemplate_6e5fae2af8afc9461212684dc75b9ff7 extends Template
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

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\PluginBundle\\Event\\PluginIntegrationAuthRedirectEvent;
use Mautic\\PluginBundle\\Event\\PluginIntegrationEvent;
use Mautic\\PluginBundle\\Facade\\ReloadFacade;
use Mautic\\PluginBundle\\Form\\Type\\DetailsType;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PluginBundle\\Integration\\AbstractIntegration;
use Mautic\\PluginBundle\\Model\\PluginModel;
use Mautic\\PluginBundle\\PluginEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class PluginController extends FormController
{
    /**
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, IntegrationHelper \$integrationHelper)
    {
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }

        /** @var PluginModel \$pluginModel */
        \$pluginModel = \$this->getModel(\x27plugin\x27);

        // List of plugins for filter and to show as a single integration
        \$plugins = \$pluginModel->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27p.isMissing\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => 0,
                        ],
                    ],
                ],
                \x27hydration_mode\x27 => \x27hydrate_array\x27,
            ]
        );

        \$session      = \$request->getSession();
        \$pluginFilter = \$request->get(\x27plugin\x27, \$session->get(\x27mautic.integrations.filter\x27, \x27\x27));

        \$session->set(\x27mautic.integrations.filter\x27, \$pluginFilter);

        \$integrationObjects = \$integrationHelper->getIntegrationObjects(null, null, true);
        \$integrations       = \$foundPlugins       = [];

        foreach (\$integrationObjects as \$name => \$object) {
            \$settings = \$object->getIntegrationSettings();
            \$plugin   = \$settings->getPlugin();
            \$pluginId = \$plugin ? \$plugin->getId() : \$name;
            if (isset(\$plugins[\$pluginId]) || \$pluginId === \$name) {
                \$integrations[\$name] = [
                    \x27name\x27     => \$object->getName(),
                    \x27display\x27  => \$object->getDisplayName(),
                    \x27icon\x27     => \$integrationHelper->getIconPath(\$object),
                    \x27enabled\x27  => \$settings->isPublished(),
                    \x27plugin\x27   => \$pluginId,
                    \x27isBundle\x27 => false,
                ];
            }

            \$foundPlugins[\$pluginId] = true;
        }

        \$nonIntegrationPlugins = array_diff_key(\$plugins, \$foundPlugins);
        foreach (\$nonIntegrationPlugins as \$plugin) {
            \$integrations[\$plugin[\x27name\x27]] = [
                \x27name\x27        => \$plugin[\x27bundle\x27],
                \x27display\x27     => \$plugin[\x27name\x27],
                \x27icon\x27        => \$integrationHelper->getIconPath(\$plugin),
                \x27enabled\x27     => true,
                \x27plugin\x27      => \$plugin[\x27id\x27],
                \x27description\x27 => \$plugin[\x27description\x27],
                \x27isBundle\x27    => true,
            ];
        }

        // sort by name
        uksort(
            \$integrations,
            fn (\$a, \$b): int => strnatcasecmp(\$a, \$b)
        );

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        if (!empty(\$pluginFilter)) {
            foreach (\$plugins as \$plugin) {
                if (\$plugin[\x27id\x27] == \$pluginFilter) {
                    \$pluginName = \$plugin[\x27name\x27];
                    \$pluginId   = \$plugin[\x27id\x27];
                    break;
                }
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27items\x27        => \$integrations,
                    \x27tmpl\x27         => \$tmpl,
                    \x27pluginFilter\x27 => (\$pluginFilter) ? [\x27id\x27 => \$pluginId, \x27name\x27 => \$pluginName] : false,
                    \x27plugins\x27      => \$plugins,
                ],
                \x27contentTemplate\x27 => \x27@MauticPlugin/Integration/grid.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_plugin_index\x27,
                    \x27mauticContent\x27 => \x27integration\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_plugin_index\x27),
                ],
            ]
        );
    }

    /**
     * @param string \$name
     *
     * @return JsonResponse|Response
     */
    public function configAction(Request \$request, EntityManagerInterface \$em, IntegrationHelper \$integrationHelper, LoggerInterface \$mauticLogger, \$name, \$activeTab = \x27details-container\x27, \$page = 1)
    {
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }
        if (!empty(\$request->get(\x27activeTab\x27))) {
            \$activeTab = \$request->get(\x27activeTab\x27);
        }

        \$session   = \$request->getSession();

        \$integrationDetailsPost = \$request->request->all()[\x27integration_details\x27] ?? [];
        \$authorize              = empty(\$integrationDetailsPost[\x27in_auth\x27]) ? false : true;

        /** @var AbstractIntegration \$integrationObject */
        \$integrationObject = \$integrationHelper->getIntegrationObject(\$name);

        // Verify that the requested integration exists
        if (empty(\$integrationObject)) {
            throw \$this->createNotFoundException(\$this->translator->trans(\x27mautic.core.url.error.404\x27));
        }

        \$object = (\x27leadFieldsContainer\x27 === \$activeTab) ? \x27lead\x27 : \x27company\x27;
        \$limit  = \$this->coreParametersHelper->get(\x27default_pagelimit\x27);
        \$start  = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }
        \$session->set(\x27mautic.plugin.\x27.\$name.\x27.\x27.\$object.\x27.start\x27, \$start);
        \$session->set(\x27mautic.plugin.\x27.\$name.\x27.\x27.\$object.\x27.page\x27, \$page);

        /** @var PluginModel \$pluginModel */
        \$pluginModel   = \$this->getModel(\x27plugin\x27);
        \$leadFields    = \$pluginModel->getLeadFields();
        \$companyFields = \$pluginModel->getCompanyFields();
        /** @var AbstractIntegration \$integrationObject */
        \$entity                 = \$integrationObject->getIntegrationSettings();
        \$existingPublishedState = \$entity->getIsPublished();
        \$form                   = \$this->createForm(
            DetailsType::class,
            \$entity,
            [
                \x27integration\x27        => \$entity->getName(),
                \x27lead_fields\x27        => \$leadFields,
                \x27company_fields\x27     => \$companyFields,
                \x27integration_object\x27 => \$integrationObject,
                \x27action\x27             => \$this->generateUrl(\x27mautic_plugin_config\x27, [\x27name\x27 => \$name]),
            ]
        );

        if (\x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                \$currentKeys            = \$integrationObject->getDecryptedApiKeys(\$entity);
                \$currentFeatureSettings = \$entity->getFeatureSettings();
                \$valid                  = \$this->isFormValid(\$form);

                if (\$authorize || \$valid) {
                    \$integration = \$entity->getName();

                    if (isset(\$form[\x27apiKeys\x27])) {
                        \$keys = \$form[\x27apiKeys\x27]->getData();

                        // Prevent merged keys
                        \$secretKeys = \$integrationObject->getSecretKeys();
                        foreach (\$secretKeys as \$secretKey) {
                            if (empty(\$keys[\$secretKey]) && !empty(\$currentKeys[\$secretKey])) {
                                \$keys[\$secretKey] = \$currentKeys[\$secretKey];
                            }
                        }
                        \$keys = \$this->removeAuthData(\$keys, \$currentKeys, \$integrationObject);
                        \$integrationObject->encryptAndSetApiKeys(\$keys, \$entity);

                        \$integrationObject->encryptAndSetApiKeys(\$keys, \$entity);
                    }

                    if (!\$authorize) {
                        \$features = \$entity->getSupportedFeatures();
                        if (in_array(\x27public_profile\x27, \$features) || in_array(\x27push_lead\x27, \$features)) {
                            // Ungroup the fields
                            \$mauticLeadFields = [];
                            foreach (\$leadFields as \$groupFields) {
                                \$mauticLeadFields = array_merge(\$mauticLeadFields, \$groupFields);
                            }
                            \$mauticCompanyFields = [];
                            foreach (\$companyFields as \$groupFields) {
                                \$mauticCompanyFields = array_merge(\$mauticCompanyFields, \$groupFields);
                            }

                            if (\$missing = \$integrationObject->cleanUpFields(\$entity, \$mauticLeadFields, \$mauticCompanyFields)) {
                                if (\$entity->getIsPublished()) {
                                    // Only fail validation if the integration is enabled
                                    if (!empty(\$missing[\x27leadFields\x27])) {
                                        \$valid = false;

                                        \$form->get(\x27featureSettings\x27)->get(\x27leadFields\x27)->addError(
                                            new FormError(
                                                \$this->translator->trans(\x27mautic.plugin.field.required_mapping_missing\x27, [], \x27validators\x27)
                                            )
                                        );
                                    }

                                    if (!empty(\$missing[\x27companyFields\x27])) {
                                        \$valid = false;

                                        \$form->get(\x27featureSettings\x27)->get(\x27companyFields\x27)->addError(
                                            new FormError(
                                                \$this->translator->trans(\x27mautic.plugin.field.required_mapping_missing\x27, [], \x27validators\x27)
                                            )
                                        );
                                    }
                                }
                            }
                        }
                    } else {
                        // make sure they aren\x27t overwritten because of API connection issues
                        \$entity->setFeatureSettings(\$currentFeatureSettings);
                    }

                    if (\$valid || \$authorize) {
                        \$dispatcher = \$this->dispatcher;
                        \$mauticLogger->info(\x27Dispatching integration config save event.\x27);
                        if (\$dispatcher->hasListeners(PluginEvents::PLUGIN_ON_INTEGRATION_CONFIG_SAVE)) {
                            \$mauticLogger->info(\x27Event dispatcher has integration config save listeners.\x27);
                            if (!\$valid && !\$existingPublishedState) {
                                \$integrationObject->getIntegrationSettings()->setIsPublished(false);
                            }
                            \$event = new PluginIntegrationEvent(\$integrationObject);

                            \$dispatcher->dispatch(\$event, PluginEvents::PLUGIN_ON_INTEGRATION_CONFIG_SAVE);

                            \$entity = \$event->getEntity();
                        }

                        \$em->persist(\$entity);
                        \$em->flush();
                    }

                    if (\$authorize) {
                        // redirect to the oauth URL
                        /** @var AbstractIntegration \$integrationObject */
                        \$event = \$this->dispatcher->dispatch(
                            new PluginIntegrationAuthRedirectEvent(
                                \$integrationObject,
                                \$integrationObject->getAuthLoginUrl()
                            ),
                            PluginEvents::PLUGIN_ON_INTEGRATION_AUTH_REDIRECT
                        );
                        \$oauthUrl = \$event->getAuthUrl();

                        return new JsonResponse(
                            [
                                \x27integration\x27         => \$integration,
                                \x27authUrl\x27             => \$oauthUrl,
                                \x27authorize\x27           => 1,
                                \x27popupBlockerMessage\x27 => \$this->translator->trans(\x27mautic.core.popupblocked\x27),
                            ]
                        );
                    }
                }
            }

            if ((\$cancelled || (\$valid && !\$this->isFormApplied(\$form))) && !\$authorize) {
                // Close the modal and return back to the list view
                return new JsonResponse(
                    [
                        \x27closeModal\x27    => 1,
                        \x27enabled\x27       => \$entity->getIsPublished(),
                        \x27name\x27          => \$integrationObject->getName(),
                        \x27mauticContent\x27 => \x27integrationConfig\x27,
                        \x27sidebar\x27       => \$this->renderView(\x27@MauticCore/LeftPanel/index.html.twig\x27),
                    ]
                );
            }
        }

        \$template    = \$integrationObject->getFormTemplate();
        \$objectTheme = \$integrationObject->getFormTheme();
        \$themes      = [
            \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
        ];
        if (is_array(\$objectTheme)) {
            \$themes = array_merge(\$themes, \$objectTheme);
        } elseif (is_string(\$objectTheme)) {
            \$themes[] = \$objectTheme;
        }
        \$themes = array_unique(\$themes);

        \$formSettings = \$integrationObject->getFormSettings();
        \$callbackUrl  = !empty(\$formSettings[\x27requires_callback\x27]) ? \$integrationObject->getAuthCallbackUrl() : \x27\x27;

        \$formNotes    = [];
        \$noteSections = [\x27authorization\x27, \x27features\x27, \x27feature_settings\x27, \x27custom\x27];
        foreach (\$noteSections as \$section) {
            if (\x27custom\x27 === \$section) {
                \$formNotes[\$section] = \$integrationObject->getFormNotes(\$section);
            } else {
                [\$specialInstructions, \$alertType] = \$integrationObject->getFormNotes(\$section);

                if (!empty(\$specialInstructions)) {
                    \$formNotes[\$section] = [
                        \x27note\x27 => \$specialInstructions,
                        \x27type\x27 => \$alertType,
                    ];
                }
            }
        }

        \$plugin  = \$entity->getPlugin();
        \$version = \$plugin?->getVersion();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27         => \$form->createView(),
                    \x27description\x27  => \$integrationObject->getDescription(),
                    \x27formSettings\x27 => \$formSettings,
                    \x27formNotes\x27    => \$formNotes,
                    \x27callbackUrl\x27  => \$callbackUrl,
                    \x27activeTab\x27    => \$activeTab,
                    \x27formThemes\x27   => \$themes,
                ],
                \x27contentTemplate\x27 => \$template,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_plugin_index\x27,
                    \x27mauticContent\x27 => \x27integrationConfig\x27,
                    \x27route\x27         => false,
                    \x27sidebar\x27       => \$this->renderView(\x27@MauticCore/LeftPanel/index.html.twig\x27),
                    \x27pluginVersion\x27 => \$version,
                ],
            ]
        );
    }

    /**
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function infoAction(IntegrationHelper \$integrationHelper, \$name)
    {
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }

        /** @var PluginModel \$pluginModel */
        \$pluginModel = \$this->getModel(\x27plugin\x27);

        \$bundle = \$pluginModel->getRepository()->findOneBy(
            [
                \x27bundle\x27 => InputHelper::clean(\$name),
            ]
        );

        if (!\$bundle) {
            return \$this->accessDenied();
        }

        \$bundle->splitDescriptions();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27bundle\x27 => \$bundle,
                    \x27icon\x27   => \$integrationHelper->getIconPath(\$bundle),
                ],
                \x27contentTemplate\x27 => \x27@MauticPlugin/Integration/info.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_plugin_index\x27,
                    \x27mauticContent\x27 => \x27integration\x27,
                    \x27route\x27         => false,
                    \x27pluginVersion\x27 => \$bundle->getVersion(),
                ],
            ]
        );
    }

    /**
     * Scans the addon bundles directly and loads bundles which are not registered to the database.
     *
     * @return Response
     */
    public function reloadAction(Request \$request, ReloadFacade \$reloadFacade)
    {
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }

        \$this->addFlashMessage(
            \$reloadFacade->reloadPlugins()
        );

        \$viewParameters = [
            \x27page\x27 => \$request->getSession()->get(\x27mautic.plugin.page\x27),
        ];

        // Refresh the index contents
        return \$this->postActionRedirect(
            [
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_plugin_index\x27, \$viewParameters),
                \x27viewParameters\x27  => \$viewParameters,
                \x27contentTemplate\x27 => \x27Mautic\\PluginBundle\\Controller\\PluginController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_plugin_index\x27,
                    \x27mauticContent\x27 => \x27plugin\x27,
                ],
            ]
        );
    }

    /**
     * @param array <string,mixed> \$keys
     * @param array <string,mixed> \$currentKeys
     *
     * @return array <string,mixed>
     *
     * @phpstan-ignore-next-line Ignore as AbstractIntegration is deprecated
     */
    private function removeAuthData(array \$keys, array \$currentKeys, AbstractIntegration \$integrationObject): array
    {
        \$resetTokens = false;
        \$secretKeys  = array_unique(array_merge(\$integrationObject->getSecretKeys(), [\$integrationObject->getClientIdKey()]));

        foreach (\$secretKeys as \$secretKey) {
            if ((\$keys[\$secretKey] ?? null) !== (\$currentKeys[\$secretKey] ?? null)) {
                \$resetTokens = true;
                break;
            }
        }

        if (!\$resetTokens) {
            return \$keys;
        }

        \$keysToRemove = array_unique(array_merge(\$integrationObject->getRefreshTokenKeys(), [\$integrationObject->getAuthTokenKey()]));

        return array_diff_key(\$keys, array_flip(\$keysToRemove));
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
        return "@bundles/PluginBundle/Controller/PluginController.php";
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
        return new Source("", "@bundles/PluginBundle/Controller/PluginController.php", "/var/www/html/mautic/app/bundles/PluginBundle/Controller/PluginController.php");
    }
}
