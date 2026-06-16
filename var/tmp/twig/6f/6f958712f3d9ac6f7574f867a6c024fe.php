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

/* @bundles/CoreBundle/Helper/FileUploader.php */
class __TwigTemplate_bd033f004e87c302edb240f21ecf0614 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Mautic\\CoreBundle\\Exception\\FilePathException;
use Mautic\\CoreBundle\\Exception\\FileUploadException;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileException;
use Symfony\\Component\\HttpFoundation\\File\\File;
use Symfony\\Component\\HttpFoundation\\File\\UploadedFile;

class FileUploader
{
    /** @var string[] */
    protected array \$imageMimes = [
        \x27image/gif\x27,
        \x27image/jpeg\x27,
        \x27image/pjpeg\x27,
        \x27image/png\x27,
        \x27image/x-png\x27,
        \x27image/webp\x27,
        \x27image/svg+xml\x27,
    ];

    /** @var string[] */
    protected array \$imageExtensions = [
        \x27jpg\x27,
        \x27jpeg\x27,
        \x27png\x27,
        \x27gif\x27,
        \x27webp\x27,
        \x27svg\x27,
    ];

    public function __construct(
        private FilePathResolver \$filePathResolver,
        private Translator \$translator,
    ) {
    }

    /**
     * @param string \$uploadDir
     *
     * @return string
     *
     * @throws FileUploadException
     */
    public function upload(\$uploadDir, UploadedFile \$file)
    {
        try {
            \$fileName = \$this->filePathResolver->getUniqueFileName(\$uploadDir, \$file);
            \$this->filePathResolver->createDirectory(\$uploadDir);

            try {
                \$file->move(\$uploadDir, \$fileName);

                return \$fileName;
            } catch (FileException) {
                throw new FileUploadException(\$this->translator->trans(\x27mautic.core.fileuploader.upload_error\x27));
            }
        } catch (FilePathException \$e) {
            throw new FileUploadException(\$e->getMessage());
        }
    }

    /**
     * Verify that the file is an image.
     *
     * @throws FileUploadException
     */
    public function validateImage(File \$file): void
    {
        // Check if the file is an image
        if (!in_array(\$file->getMimeType(), \$this->getAllowedImageMimeTypes())) {
            throw new FileUploadException(\$this->translator->trans(\x27mautic.core.fileuploader.unsupported_image\x27, [\x27%types%\x27 => implode(\x27, \x27, \$this->getAllowedImageExtensions())]));
        }
        // Also check the file extension
        \$extension = strtolower(pathinfo(\$file instanceof UploadedFile ? \$file->getClientOriginalName() : \$file->getFilename(), PATHINFO_EXTENSION));
        if (!in_array(\$extension, \$this->getAllowedImageExtensions())) {
            throw new FileUploadException(\$this->translator->trans(\x27mautic.core.fileuploader.unsupported_image\x27, [\x27%types%\x27 => implode(\x27, \x27, \$this->getAllowedImageExtensions())]));
        }
    }

    /**
     * @param string \$path
     */
    public function delete(\$path): void
    {
        \$this->filePathResolver->delete(\$path);
    }

    /**
     * @return string[]
     */
    public function getAllowedImageMimeTypes(): array
    {
        return \$this->imageMimes;
    }

    /**
     * @return string[]
     */
    public function getAllowedImageExtensions(): array
    {
        return \$this->imageExtensions;
    }

    /**
     * Allow compiler passes to add additional image MIME types.
     */
    public function addAllowedImageMimeType(string \$mimeType): self
    {
        \$this->imageMimes[] = \$mimeType;

        return \$this;
    }

    /**
     * Allow compiler passes to add additional image extensions.
     */
    public function addAllowedImageExtension(string \$extension): self
    {
        \$this->imageExtensions[] = \$extension;

        return \$this;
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
        return "@bundles/CoreBundle/Helper/FileUploader.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/FileUploader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/FileUploader.php");
    }
}
