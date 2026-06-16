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

/* @bundles/InstallBundle/Controller/InstallController.php */
class __TwigTemplate_10d00ca6654732947670403d9f9e1d22 extends Template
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

namespace Mautic\\InstallBundle\\Controller;

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Configurator\\Configurator;
use Mautic\\CoreBundle\\Configurator\\Step\\StepInterface;
use Mautic\\CoreBundle\\Controller\\CommonController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\InstallBundle\\Install\\InstallService;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class InstallController extends CommonController
{
    public function __construct(
        private Configurator \$configurator,
        private InstallService \$installer,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * Controller action for install steps.
     *
     * @param int \$index The step number to process
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function stepAction(Request \$request, EntityManagerInterface \$entityManager, PathsHelper \$pathsHelper, float \$index = 0): \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
    {
        // We\x27re going to assume a bit here; if the config file exists already and DB info is provided, assume the app
        // is installed and redirect
        if (\$this->installer->checkIfInstalled()) {
            return \$this->redirectToRoute(\x27mautic_dashboard_index\x27);
        }

        if (\$index - floor(\$index) > 0) {
            \$subIndex = (int) (round(\$index - floor(\$index), 1) * 10);
            \$index    = floor(\$index);
        }
        \$index = (int) \$index;

        \$params = \$this->configurator->getParameters();

        \$session        = \$request->getSession();
        \$completedSteps = \$session->get(\x27mautic.installer.completedsteps\x27, []);

        // Check to ensure the installer is in the right place
        if ((empty(\$params) || empty(\$params[\x27db_driver\x27])) && \$index > 1) {
            \$session->set(\x27mautic.installer.completedsteps\x27, [0]);

            return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => 1]);
        }

        \$step   = \$this->configurator->getStep(\$index)[0];
        \\assert(\$step instanceof StepInterface);
        \$action = \$this->generateUrl(\x27mautic_installer_step\x27, [\x27index\x27 => \$index]);

        \$form = \$this->createForm(\$step->getFormType(), \$step, [\x27action\x27 => \$action]);
        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        // Note if this step is complete
        \$complete = false;

        if (\x27POST\x27 === \$request->getMethod()) {
            \$form->handleRequest(\$request);
            if (\$form->isValid()) {
                // Post-step processing
                \$formData = (array) \$form->getData();

                switch (\$index) {
                    case InstallService::CHECK_STEP:
                        \$complete = true;

                        break;
                    case InstallService::DOCTRINE_STEP:
                        // password field does not retain configured defaults
                        if (empty(\$formData[\x27password\x27]) && !empty(\$params[\x27db_password\x27])) {
                            \$formData[\x27password\x27] = \$params[\x27db_password\x27];
                        }
                        \$messages = \$this->installer->createDatabaseStep(\$step, \$formData);
                        if (!empty(\$messages)) {
                            \$this->handleInstallerErrors(\$form, \$messages);
                            break;
                        }

                        /**
                         * We need to clear the ORM metadata cache before creating the schema. If the user provided a database
                         * table prefix in the UI installer, cached table names don\x27t have the prefix yet (e.g. oauth2_clients).
                         * After clearing the metadata cache, Doctrine automatically recreates it with the correct prefixes (e.g.
                         * mau_oauth2_clients), if applicable.
                         */
                        \$entityManager->getConfiguration()->getMetadataCache()->clear();

                        // Refresh to install schema with new connection information in the container
                        return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => 1.1]);
                    case InstallService::USER_STEP:
                        \$messages = \$this->installer->createAdminUserStep(\$formData);

                        if (!empty(\$messages)) {
                            \$this->handleInstallerErrors(\$form, \$messages);
                            break;
                        }

                        // Store the data to repopulate the form
                        unset(\$formData[\x27password\x27]);
                        \$session->set(\x27mautic.installer.user\x27, \$formData);

                        \$complete = true;
                        break;
                }
            }
        } elseif (!empty(\$subIndex)) {
            switch (\$index) {
                case InstallService::DOCTRINE_STEP:
                    \$dbParams = (array) \$step;

                    switch (\$subIndex) {
                        case 1:
                            \$messages = \$this->installer->createSchemaStep(\$dbParams);
                            if (!empty(\$messages)) {
                                \$this->handleInstallerErrors(\$form, \$messages);

                                return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => 1]);
                            }

                            return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => 1.2]);
                        case 2:
                            \$messages = \$this->installer->createFixturesStep();
                            if (!empty(\$messages)) {
                                \$this->handleInstallerErrors(\$form, \$messages);

                                return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => 1]);
                            }

                            \$complete = true;
                            break;
                    }
                    break;
            }
        }

        if (\$complete) {
            \$completedSteps[] = \$index;
            \$session->set(\x27mautic.installer.completedsteps\x27, \$completedSteps);
            ++\$index;

            if (\$index < \$this->configurator->getStepCount()) {
                // On to the next step

                return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => (int) \$index]);
            }
            \$siteUrl  = \$request->getSchemeAndHttpHost().\$request->getBaseUrl();
            \$messages = \$this->installer->createFinalConfigStep(\$siteUrl);

            if (!empty(\$messages)) {
                \$this->handleInstallerErrors(\$form, \$messages);
            }

            return \$this->postActionRedirect(
                [
                    \x27viewParameters\x27    => [
                        \x27welcome_url\x27 => \$this->generateUrl(\x27mautic_dashboard_index\x27),
                        \x27parameters\x27  => \$this->configurator->render(),
                        \x27version\x27     => MAUTIC_VERSION,
                        \x27tmpl\x27        => \$tmpl,
                    ],
                    \x27returnUrl\x27         => \$this->generateUrl(\x27mautic_installer_final\x27),
                    \x27contentTemplate\x27   => \x27@MauticInstall/Install/final.html.twig\x27,
                    \x27forwardController\x27 => false,
                ]
            );
        }
        // Redirect back to last step if the user advanced ahead via the URL
        \$last = (int) end(\$completedSteps) + 1;
        if (\$index && \$index > \$last) {
            return \$this->redirectToRoute(\x27mautic_installer_step\x27, [\x27index\x27 => \$last]);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => [
                    \x27form\x27           => \$form->createView(),
                    \x27index\x27          => \$index,
                    \x27count\x27          => \$this->configurator->getStepCount(),
                    \x27version\x27        => MAUTIC_VERSION,
                    \x27tmpl\x27           => \$tmpl,
                    \x27majors\x27         => \$this->configurator->getRequirements(),
                    \x27minors\x27         => \$this->configurator->getOptionalSettings(),
                    \x27appRoot\x27        => \$this->coreParametersHelper->get(\x27mautic.application_dir\x27).\x27/app\x27,
                    \x27cacheDir\x27       => \$this->coreParametersHelper->get(\x27kernel.cache_dir\x27),
                    \x27logDir\x27         => \$this->coreParametersHelper->get(\x27kernel.logs_dir\x27),
                    \x27configFile\x27     => ParameterLoader::getLocalConfigFile(\$pathsHelper->getSystemPath(\x27root\x27).\x27/app\x27),
                    \x27completedSteps\x27 => \$completedSteps,
                ],
                \x27contentTemplate\x27 => \$step->getTemplate(),
                \x27passthroughVars\x27 => [
                    \x27route\x27 => \$this->generateUrl(\x27mautic_installer_step\x27, [\x27index\x27 => \$index]),
                ],
            ]
        );
    }

    /**
     * Controller action for the final step.
     *
     * @throws \\Exception
     */
    public function finalAction(Request \$request, PathsHelper \$pathsHelper): \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
    {
        \$session = \$request->getSession();

        // We\x27re going to assume a bit here; if the config file exists already and DB info is provided, assume the app is installed and redirect
        if (\$this->installer->checkIfInstalled()) {
            if (!\$session->has(\x27mautic.installer.completedsteps\x27)) {
                // Arrived here by directly browsing to URL so redirect to the dashboard

                return \$this->redirectToRoute(\x27mautic_dashboard_index\x27);
            }
        } else {
            // Shouldn\x27t have made it to this step without having a successful install
            return \$this->redirectToRoute(\x27mautic_installer_home\x27);
        }

        // Remove installer session variables
        \$session->remove(\x27mautic.installer.completedsteps\x27);
        \$session->remove(\x27mautic.installer.user\x27);

        \$this->installer->finalMigrationStep();

        \$welcomeUrl = \$this->generateUrl(\x27mautic_dashboard_index\x27);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27welcome_url\x27 => \$welcomeUrl,
                    \x27parameters\x27  => \$this->configurator->render(),
                    \x27config_path\x27 => ParameterLoader::getLocalConfigFile(\$pathsHelper->getSystemPath(\x27root\x27).\x27/app\x27),
                    \x27is_writable\x27 => \$this->configurator->isFileWritable(),
                    \x27version\x27     => MAUTIC_VERSION,
                    \x27tmpl\x27        => \$tmpl,
                ],
                \x27contentTemplate\x27 => \x27@MauticInstall/Install/final.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_installer_index\x27,
                    \x27mauticContent\x27 => \x27installer\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_installer_final\x27),
                ],
            ]
        );
    }

    /**
     * Handle installer errors.
     */
    private function handleInstallerErrors(FormInterface \$form, array \$messages): void
    {
        foreach (\$messages as \$type => \$message) {
            match (\$type) {
                \x27warning\x27, \x27error\x27, \x27notice\x27 => \$this->addFlashMessage(\$message, [], \$type),
                default => \$form[\$type]->addError(new FormError(\$message)),
            };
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
        return "@bundles/InstallBundle/Controller/InstallController.php";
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
        return new Source("", "@bundles/InstallBundle/Controller/InstallController.php", "/var/www/html/mautic/app/bundles/InstallBundle/Controller/InstallController.php");
    }
}
