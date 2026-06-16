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

/* @bundles/CoreBundle/Controller/FileController.php */
class __TwigTemplate_d8c7dcd075cce6b1f687b638f7bcc4bc extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Mautic\\CoreBundle\\Exception\\FileUploadException;
use Mautic\\CoreBundle\\Helper\\FileUploader;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\HttpFoundation\\File\\File;
use Symfony\\Component\\HttpFoundation\\File\\UploadedFile;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class FileController extends AjaxController
{
    public const EDITOR_CKEDITOR = \x27ckeditor\x27;

    protected \$response = [];

    protected \$statusCode = Response::HTTP_OK;

    /**
     * Uploads a file.
     *
     * @throws FileUploadException
     */
    public function uploadAction(Request \$request, PathsHelper \$pathsHelper, FileUploader \$fileUploader): JsonResponse
    {
        \$editor   = \$request->get(\x27editor\x27);
        \$mediaDir = \$this->getMediaAbsolutePath(\$pathsHelper);
        if (!isset(\$this->response[\x27error\x27])) {
            foreach (\$request->files as \$file) {
                /** @var UploadedFile \$file */
                try {
                    \$fileUploader->validateImage(\$file);
                    \$fileName = \$fileUploader->upload(\$mediaDir, \$file);
                    \$this->successfulResponse(\$request, \$fileName, \$editor);
                } catch (FileUploadException) {
                    \$this->failureResponse(\$editor);
                }
            }
        }

        return \$this->sendJsonResponse(\$this->response, \$this->statusCode);
    }

    /**
     * List the files in /media directory.
     */
    public function listAction(Request \$request, PathsHelper \$pathsHelper, FileUploader \$fileUploader): JsonResponse
    {
        \$fnames = scandir(\$this->getMediaAbsolutePath(\$pathsHelper));

        if (\$fnames) {
            foreach (\$fnames as \$name) {
                \$imagePath = \$this->getMediaAbsolutePath(\$pathsHelper).\x27/\x27.\$name;
                \$imageUrl  = \$this->getMediaUrl(\$request).\x27/\x27.\$name;
                \$imageFile = new File(\$imagePath, checkPath: false);
                if (!is_dir(\$name)) {
                    try {
                        \$fileUploader->validateImage(\$imageFile);
                        \$this->response[] = [
                            \x27url\x27   => \$imageUrl,
                            \x27thumb\x27 => \$imageUrl,
                            \x27name\x27  => \$name,
                        ];
                    } catch (FileUploadException) {
                    }
                }
            }
        } else {
            \$this->response[\x27error\x27] = \x27Images folder does not exist!\x27;
        }

        return \$this->sendJsonResponse(\$this->response, \$this->statusCode, false);
    }

    /**
     * Delete a file from /media directory.
     */
    public function deleteAction(Request \$request, PathsHelper \$pathsHelper): JsonResponse
    {
        \$src       = InputHelper::clean(\$request->request->get(\x27src\x27));
        \$imagePath = \$this->getMediaAbsolutePath(\$pathsHelper).\x27/\x27.basename(\$src);

        if (!file_exists(\$imagePath)) {
            \$this->response[\x27error\x27] = \x27File does not exist\x27;
            \$this->statusCode        = Response::HTTP_INTERNAL_SERVER_ERROR;
        } elseif (!is_writable(\$imagePath)) {
            \$this->response[\x27error\x27] = \x27File is not writable\x27;
            \$this->statusCode        = Response::HTTP_INTERNAL_SERVER_ERROR;
        } else {
            unlink(\$imagePath);
            \$this->response[\x27deleted\x27] = true;
        }

        return \$this->sendJsonResponse(\$this->response, \$this->statusCode);
    }

    /**
     * Get the Media directory full file system path.
     *
     * @return string
     */
    public function getMediaAbsolutePath(PathsHelper \$pathsHelper)
    {
        \$mediaDir = realpath(\$pathsHelper->getSystemPath(\x27images\x27, true));

        if (false === \$mediaDir) {
            \$this->response[\x27error\x27] = \x27Media dir does not exist\x27;
            \$this->statusCode        = Response::HTTP_INTERNAL_SERVER_ERROR;
        }

        if (false === is_writable(\$mediaDir)) {
            \$this->response[\x27error\x27] = \x27Media dir is not writable\x27;
            \$this->statusCode        = Response::HTTP_INTERNAL_SERVER_ERROR;
        }

        return \$mediaDir;
    }

    /**
     * Get the Media directory full file system path.
     */
    public function getMediaUrl(Request \$request): string
    {
        return \$request->getScheme().\x27://\x27
            .\$request->getHttpHost()
            .\$request->getBasePath().\x27/\x27
            .\$this->coreParametersHelper->get(\x27image_path\x27);
    }

    private function successfulResponse(Request \$request, string \$fileName, string \$editor): void
    {
        \$filePath = \$this->getMediaUrl(\$request).\x27/\x27.\$fileName;
        if (self::EDITOR_CKEDITOR === \$editor) {
            \$this->response[\x27uploaded\x27] = true;
            \$this->response[\x27url\x27]      = \$filePath;
        } else {
            \$this->response[\x27link\x27] = \$filePath;
        }
    }

    private function failureResponse(string \$editor): void
    {
        \$errorMsg = \x27The uploaded image does not have an allowed mime type\x27;
        if (self::EDITOR_CKEDITOR === \$editor) {
            \$this->response[\x27uploaded\x27]         = false;
            \$this->response[\x27error\x27][\x27message\x27] = \$errorMsg;
        } else {
            \$this->response[\x27error\x27] = \$errorMsg;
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
        return "@bundles/CoreBundle/Controller/FileController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/FileController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/FileController.php");
    }
}
