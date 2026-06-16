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

/* @bundles/AssetBundle/EventListener/UploadSubscriber.php */
class __TwigTemplate_77ed8761bdf71b4c526e32341c16baf6 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Exception\\FileInvalidException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Validator\\FileUploadValidator;
use Oneup\\UploaderBundle\\Event\\PostUploadEvent;
use Oneup\\UploaderBundle\\Event\\ValidationEvent;
use Oneup\\UploaderBundle\\Uploader\\Exception\\ValidationException;
use Oneup\\UploaderBundle\\UploadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class UploadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private AssetModel \$assetModel,
        protected Translator \$translator,
        private FileUploadValidator \$fileUploadValidator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            UploadEvents::POST_UPLOAD => [\x27onPostUpload\x27, 0],
            UploadEvents::VALIDATION  => [\x27onUploadValidation\x27, 0],
        ];
    }

    /**
     * Moves upladed file to temporary directory where it can be found later
     * and all uploaded files in there cleared. Also sets file name to the response.
     */
    public function onPostUpload(PostUploadEvent \$event): void
    {
        \$request   = \$event->getRequest()->request;
        \$response  = \$event->getResponse();
        \$tempId    = basename(\$request->get(\x27tempId\x27));
        \$file      = \$event->getFile();
        \$config    = \$event->getConfig();
        \$uploadDir = \$config[\x27storage\x27][\x27directory\x27];
        \$tmpDir    = \$uploadDir.\x27/tmp/\x27.\$tempId;

        // Move uploaded file to temporary folder
        \$file->move(\$tmpDir);

        // Set resposnse data
        \$response[\x27state\x27]       = 1;
        \$response[\x27tmpFileName\x27] = \$file->getBasename();
    }

    /**
     * Validates file before upload.
     *
     * @throws ValidationException
     */
    public function onUploadValidation(ValidationEvent \$event): void
    {
        \$file                = \$event->getFile();
        \$extensions          = \$this->coreParametersHelper->get(\x27allowed_extensions\x27);
        \$configuredMimeTypes = \$this->coreParametersHelper->get(\x27allowed_mimetypes\x27);
        \$allowedMimeTypes    = array_intersect_key(\$configuredMimeTypes, array_flip(\$extensions));
        \$maxSize             = \$this->assetModel->getMaxUploadSize(\x27B\x27);

        if (null === \$file) {
            return;
        }

        try {
            \$this->fileUploadValidator->checkFileSize(\$file->getSize(), \$maxSize, \x27mautic.asset.asset.error.file.size\x27);
        } catch (FileInvalidException \$e) {
            throw new ValidationException(\$e->getMessage());
        }

        try {
            \$this->fileUploadValidator->checkExtension(\$file->getExtension(), \$extensions, \x27mautic.asset.asset.error.file.extension\x27);
        } catch (FileInvalidException \$e) {
            throw new ValidationException(\$e->getMessage());
        }

        if (array_key_exists(strtolower(\$file->getExtension()), array_change_key_case(\$configuredMimeTypes, CASE_LOWER))) {
            try {
                \$this->checkMimeType(\$file->getMimeType(), \$allowedMimeTypes, \x27mautic.asset.asset.error.file.mimetype\x27);
            } catch (FileInvalidException \$e) {
                throw new ValidationException(\$e->getMessage());
            }
        }
    }

    /**
     * @param array<string,string> \$allowedMimeTypes
     */
    private function checkMimeType(string \$mimeType, array \$allowedMimeTypes, string \$extensionErrorMsg): void
    {
        if (!in_array(strtolower(\$mimeType), array_map(\x27strtolower\x27, \$allowedMimeTypes), true)) {
            \$error = \$this->translator->trans(\$extensionErrorMsg, [
                \x27%fileMimetype%\x27 => \$mimeType,
                \x27%mimetypes%\x27    => implode(\x27, \x27, \$allowedMimeTypes),
            ], \x27validators\x27);

            throw new FileInvalidException(\$error);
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
        return "@bundles/AssetBundle/EventListener/UploadSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/UploadSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/UploadSubscriber.php");
    }
}
