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

/* @bundles/AssetBundle/Config/config.php */
class __TwigTemplate_49193b7e53d2062ff630e787f81d3f2d extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_asset_index\x27 => [
                \x27path\x27       => \x27/assets/{page}\x27,
                \x27controller\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
            ],
            \x27mautic_asset_remote\x27 => [
                \x27path\x27       => \x27/assets/remote\x27,
                \x27controller\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::remoteAction\x27,
            ],
            \x27mautic_asset_action\x27 => [
                \x27path\x27       => \x27/assets/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_assetsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27assets\x27,
                \x27path\x27            => \x27/assets\x27,
                \x27controller\x27      => Mautic\\AssetBundle\\Controller\\Api\\AssetApiController::class,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_asset_download\x27 => [
                \x27path\x27       => \x27/asset/{slug}\x27,
                \x27controller\x27 => \x27Mautic\\AssetBundle\\Controller\\PublicController::downloadAction\x27,
                \x27defaults\x27   => [
                    \x27slug\x27 => \x27\x27,
                ],
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.asset.assets\x27 => [
                    \x27route\x27    => \x27mautic_asset_index\x27,
                    \x27access\x27   => [\x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27],
                    \x27parent\x27   => \x27mautic.core.components\x27,
                    \x27priority\x27 => 300,
                ],
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27asset\x27 => [
            \x27class\x27 => Mautic\\AssetBundle\\Entity\\Asset::class,
        ],
    ],

    \x27services\x27 => [
        \x27permissions\x27 => [
            \x27mautic.asset.permissions\x27 => [
                \x27class\x27     => Mautic\\AssetBundle\\Security\\Permissions\\AssetPermissions::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
        ],
        \x27others\x27 => [
            \x27mautic.asset.upload.error.handler\x27 => [
                \x27class\x27     => Mautic\\AssetBundle\\ErrorHandler\\DropzoneErrorHandler::class,
            ],
            // Override the DropzoneController
            \x27oneup_uploader.controller.dropzone.class\x27 => [
                \x27class\x27     => Mautic\\AssetBundle\\Controller\\UploadController::class,
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.asset.fixture.asset\x27 => [
                \x27class\x27     => Mautic\\AssetBundle\\DataFixtures\\ORM\\LoadAssetData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27upload_dir\x27          => \x27%mautic.application_dir%/media/files\x27,
        \x27max_size\x27            => \x276\x27,
        \x27allowed_extensions\x27  => [\x27csv\x27, \x27doc\x27, \x27docx\x27, \x27epub\x27, \x27gif\x27, \x27jpg\x27, \x27jpeg\x27, \x27mpg\x27, \x27mpeg\x27, \x27mp3\x27, \x27odt\x27, \x27odp\x27, \x27ods\x27, \x27pdf\x27, \x27png\x27, \x27ppt\x27, \x27pptx\x27, \x27tif\x27, \x27tiff\x27, \x27txt\x27, \x27xls\x27, \x27xlsx\x27, \x27wav\x27],
        \x27streamed_extensions\x27 => [\x27gif\x27, \x27jpg\x27, \x27jpeg\x27, \x27mpg\x27, \x27mpeg\x27, \x27mp3\x27, \x27pdf\x27, \x27png\x27, \x27wav\x27],
        \x27allowed_mimetypes\x27   => [
            \x27csv\x27  => \x27text/csv\x27,
            \x27doc\x27  => \x27application/msword\x27,
            \x27docx\x27 => \x27application/vnd.openxmlformats-officedocument.wordprocessingml.document\x27,
            \x27epub\x27 => \x27application/epub+zip\x27,
            \x27gif\x27  => \x27image/gif\x27,
            \x27jpg\x27  => \x27image/jpeg\x27,
            \x27jpeg\x27 => \x27image/jpeg\x27,
            \x27mpg\x27  => \x27video/mpeg\x27,
            \x27mpeg\x27 => \x27video/mpeg\x27,
            \x27mp3\x27  => \x27audio/mpeg\x27,
            \x27odt\x27  => \x27application/vnd.oasis.opendocument.text\x27,
            \x27odp\x27  => \x27application/vnd.oasis.opendocument.presentation\x27,
            \x27ods\x27  => \x27application/vnd.oasis.opendocument.spreadsheet\x27,
            \x27pdf\x27  => \x27application/pdf\x27,
            \x27png\x27  => \x27image/png\x27,
            \x27ppt\x27  => \x27application/vnd.ms-powerpoint\x27,
            \x27pptx\x27 => \x27application/vnd.openxmlformats-officedocument.presentationml.presentation\x27,
            \x27tif\x27  => \x27image/tiff\x27,
            \x27tiff\x27 => \x27image/tiff\x27,
            \x27txt\x27  => \x27text/plain\x27,
            \x27xls\x27  => \x27application/vnd.ms-excel\x27,
            \x27xlsx\x27 => \x27application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\x27,
            \x27wav\x27  => \x27audio/wav\x27,
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/AssetBundle/Config/config.php";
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
        return new Source("", "@bundles/AssetBundle/Config/config.php", "/var/www/html/mautic/app/bundles/AssetBundle/Config/config.php");
    }
}
