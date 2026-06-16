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

/* @bundles/CoreBundle/Controller/Api/ThemeApiController.php */
class __TwigTemplate_feccb20784e7b8b2d64387f5f726e99d extends Template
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

namespace Mautic\\CoreBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\ResponseHeaderBag;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<object>
 */
class ThemeApiController extends CommonApiController
{
    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        protected ThemeHelper \$themeHelper,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Accepts the zip file and installs the theme from it.
     *
     * @return Response
     */
    public function newAction(Request \$request, PathsHelper \$pathsHelper)
    {
        if (!\$this->security->isGranted(\x27core:themes:create\x27)) {
            return \$this->accessDenied();
        }

        \$response  = [\x27success\x27 => false];
        \$themeZip  = \$request->files->get(\x27file\x27);
        \$extension = \$themeZip->getClientOriginalExtension();

        if (!\$themeZip) {
            return \$this->returnError(
                \$this->translator->trans(\x27mautic.core.theme.upload.empty\x27, [], \x27validators\x27),
                Response::HTTP_BAD_REQUEST
            );
        } elseif (\x27zip\x27 !== \$extension) {
            return \$this->returnError(
                \$this->translator->trans(\x27mautic.core.not.allowed.file.extension\x27, [\x27%extension%\x27 => \$extension], \x27validators\x27),
                Response::HTTP_BAD_REQUEST
            );
        }
        \$fileName  = InputHelper::filename(\$themeZip->getClientOriginalName());
        \$dir       = \$pathsHelper->getSystemPath(\x27themes\x27, true);

        if (!empty(\$themeZip)) {
            try {
                \$themeZip->move(\$dir, \$fileName);
                \$response[\x27success\x27] = \$this->themeHelper->install(\$dir.\x27/\x27.\$fileName);
            } catch (\\Exception \$e) {
                return \$this->returnError(
                    \$this->translator->trans(\$e->getMessage(), [], \x27validators\x27)
                );
            }
        } else {
            return \$this->returnError(
                \$this->translator->trans(\x27mautic.dashboard.upload.filenotfound\x27, [], \x27validators\x27)
            );
        }

        \$view = \$this->view(\$response);

        return \$this->handleView(\$view);
    }

    /**
     * Get zip file of a theme.
     *
     * @param string \$theme dir name
     *
     * @return Response
     */
    public function getAction(\$theme)
    {
        if (!\$this->security->isGranted(\x27core:themes:view\x27)) {
            return \$this->accessDenied();
        }

        try {
            \$themeZip = \$this->themeHelper->zip(\$theme);
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage());
        }

        if (!\$themeZip) {
            return \$this->returnError(
                \$this->translator->trans(
                    \x27mautic.core.dir.not.accesssible\x27,
                    [\x27%dir%\x27 => \$theme]
                )
            );
        }

        \$response = new BinaryFileResponse(\$themeZip);
        \$response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT);

        return \$response;
    }

    /**
     * List the folders (themes) in the /themes directory.
     *
     * @return Response
     */
    public function listAction()
    {
        if (!\$this->security->isGranted(\x27core:themes:view\x27)) {
            return \$this->accessDenied();
        }

        try {
            \$themes = \$this->themeHelper->getInstalledThemes(\x27all\x27, true, false, false);
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage());
        }

        \$view = \$this->view([\x27themes\x27 => \$themes]);

        return \$this->handleView(\$view);
    }

    /**
     * Delete a theme.
     *
     * @param string \$theme
     *
     * @return Response
     */
    public function deleteAction(\$theme)
    {
        if (!\$this->security->isGranted(\x27core:themes:delete\x27)) {
            return \$this->accessDenied();
        }

        try {
            \$this->themeHelper->delete(\$theme);
            \$response = [\x27success\x27 => true];
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage());
        }

        \$view = \$this->view(\$response);

        return \$this->handleView(\$view);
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
        return "@bundles/CoreBundle/Controller/Api/ThemeApiController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/Api/ThemeApiController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/Api/ThemeApiController.php");
    }
}
