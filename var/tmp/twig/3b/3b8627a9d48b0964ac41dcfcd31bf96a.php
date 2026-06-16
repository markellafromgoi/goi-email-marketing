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

/* @bundles/CoreBundle/Controller/Api/FileApiController.php */
class __TwigTemplate_d784a5ad7ec68f3f941ed48eeda86cb8 extends Template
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
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<object>
 */
class FileApiController extends CommonApiController
{
    /**
     * Holds array of allowed file extensions.
     *
     * @var array
     */
    protected \$allowedExtensions = [];

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper)
    {
        \$this->entityNameOne     = \x27file\x27;
        \$this->entityNameMulti   = \x27files\x27;
        \$this->allowedExtensions = \$coreParametersHelper->get(\x27allowed_extensions\x27);

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Uploads a file.
     *
     * @return Response
     */
    public function createAction(Request \$request, PathsHelper \$pathsHelper, LoggerInterface \$mauticLogger, \$dir)
    {
        try {
            \$path = \$this->getAbsolutePath(\$request, \$pathsHelper, \$mauticLogger, \$dir, true);
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage(), Response::HTTP_NOT_ACCEPTABLE);
        }

        \$response = [\$this->entityNameOne => []];
        if (\$request->files->count() > 0) {
            foreach (\$request->files as \$file) {
                \$extension = \$file->guessExtension() ?: \$file->getClientOriginalExtension();
                if (in_array(\$extension, \$this->allowedExtensions)) {
                    \$fileName = md5(uniqid()).\x27.\x27.\$extension;
                    \$moved    = \$file->move(\$path, \$fileName);

                    if (str_starts_with(\$dir, \x27images\x27)) {
                        \$response[\$this->entityNameOne][\x27link\x27] = \$this->getMediaUrl(\$request).\x27/\x27.\$fileName;
                    }

                    \$response[\$this->entityNameOne][\x27name\x27] = \$fileName;
                } else {
                    return \$this->returnError(\x27The uploaded file can have only these extensions: \x27.implode(\x27,\x27, \$this->allowedExtensions).\x27.\x27, Response::HTTP_NOT_ACCEPTABLE);
                }
            }
        } else {
            return \$this->returnError(\x27File was not found in the request.\x27, Response::HTTP_NOT_ACCEPTABLE);
        }

        \$view = \$this->view(\$response);

        return \$this->handleView(\$view);
    }

    /**
     * List the files in /media directory.
     *
     * @return Response
     */
    public function listAction(Request \$request, PathsHelper \$pathsHelper, LoggerInterface \$mauticLogger, \$dir)
    {
        try {
            \$filePath = \$this->getAbsolutePath(\$request, \$pathsHelper, \$mauticLogger, \$dir);
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage(), Response::HTTP_NOT_ACCEPTABLE);
        }

        \$fnames = scandir(\$filePath);

        if (is_array(\$fnames)) {
            foreach (\$fnames as \$key => \$name) {
                // remove hidden files
                if (str_starts_with(\$name, \x27.\x27)) {
                    unset(\$fnames[\$key]);
                }
            }
        } else {
            return \$this->returnError(ucfirst(\$dir).\x27 dir is not readable\x27);
        }

        \$view = \$this->view([\$this->entityNameMulti => \$fnames]);

        return \$this->handleView(\$view);
    }

    /**
     * Delete a file from /media directory.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, PathsHelper \$pathsHelper, LoggerInterface \$mauticLogger, \$dir, \$file)
    {
        \$response = [\x27success\x27 => false];

        try {
            \$filePath = \$this->getAbsolutePath(\$request, \$pathsHelper, \$mauticLogger, \$dir).\x27/\x27.basename(\$file);
        } catch (\\Exception \$e) {
            return \$this->returnError(\$e->getMessage(), Response::HTTP_NOT_ACCEPTABLE);
        }

        if (!file_exists(\$filePath)) {
            return \$this->returnError(\x27File does not exist\x27, Response::HTTP_NOT_FOUND);
        } elseif (!is_writable(\$filePath)) {
            return \$this->returnError(\x27File is not writable\x27);
        }
        unlink(\$filePath);
        \$response[\x27success\x27] = true;

        \$view = \$this->view(\$response);

        return \$this->handleView(\$view);
    }

    /**
     * Get the Media directory full file system path.
     *
     * @param string \$dir
     * @param bool   \$createDir
     *
     * @return string
     */
    protected function getAbsolutePath(Request \$request, PathsHelper \$pathsHelper, LoggerInterface \$mauticLogger, \$dir, \$createDir = false)
    {
        try {
            \$possibleDirs = [\x27media\x27, \x27images\x27];
            \$dir          = InputHelper::alphanum(\$dir, true, null, [\x27_\x27, \x27.\x27]);
            \$subdir       = trim(InputHelper::alphanum(\$request->get(\x27subdir\x27, \x27\x27), true, null, [\x27/\x27]));

            // Dots in the dir name are slashes
            if (str_contains(\$dir, \x27.\x27) && !\$subdir) {
                \$dirs = explode(\x27.\x27, \$dir);
                \$dir  = \$dirs[0];
                unset(\$dirs[0]);
                \$subdir = implode(\x27/\x27, \$dirs);
            }

            if (!in_array(\$dir, \$possibleDirs)) {
                throw new \\InvalidArgumentException(\$dir.\x27 not found. Only \x27.implode(\x27 or \x27, \$possibleDirs).\x27 options are possible.\x27);
            }

            if (\x27images\x27 === \$dir) {
                \$absoluteDir = realpath(\$pathsHelper->getSystemPath(\$dir, true));
            } elseif (\x27media\x27 === \$dir) {
                \$absoluteDir = realpath(\$this->coreParametersHelper->get(\x27upload_dir\x27));
            }

            if (false === \$absoluteDir) {
                throw new \\InvalidArgumentException(\$dir.\x27 dir does not exist\x27, Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            if (false === is_writable(\$absoluteDir)) {
                throw new \\InvalidArgumentException(\$dir.\x27 dir is not writable\x27, Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            \$path = \$absoluteDir.\x27/\x27.\$subdir;

            if (!file_exists(\$path)) {
                if (\$createDir) {
                    if (false === mkdir(\$path)) {
                        throw new \\InvalidArgumentException(\$dir.\x27/\x27.\$subdir.\x27 subdirectory could not be created.\x27, Response::HTTP_INTERNAL_SERVER_ERROR);
                    }
                } else {
                    throw new \\InvalidArgumentException(\$subdir.\x27 doesn\\\x27t exist in the \x27.\$dir.\x27 dir.\x27);
                }
            }

            return \$path;
        } catch (\\Exception \$e) {
            \$mauticLogger->error(\$e->getMessage(), [\x27exception\x27 => \$e]);

            throw \$e;
        }
    }

    /**
     * Get the Media directory full file system path.
     */
    protected function getMediaUrl(Request \$request): string
    {
        return \$request->getScheme().\x27://\x27
            .\$request->getHttpHost()
            .\x27:\x27.\$request->getPort()
            .\$request->getBasePath().\x27/\x27
            .\$this->coreParametersHelper->get(\x27image_path\x27);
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
        return "@bundles/CoreBundle/Controller/Api/FileApiController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/Api/FileApiController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/Api/FileApiController.php");
    }
}
