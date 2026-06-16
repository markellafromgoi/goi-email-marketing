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

/* @bundles/AssetBundle/Controller/Api/AssetApiController.php */
class __TwigTemplate_f560a0de2ba311c70132164f97f130bb extends Template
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

namespace Mautic\\AssetBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Asset>
 */
class AssetApiController extends CommonApiController
{
    /**
     * @var AssetModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        RequestStack \$requestStack,
        private CoreParametersHelper \$parametersHelper,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$assetModel = \$modelFactory->getModel(\x27asset\x27);
        \\assert(\$assetModel instanceof AssetModel);

        \$this->model            = \$assetModel;
        \$this->entityClass      = Asset::class;
        \$this->entityNameOne    = \x27asset\x27;
        \$this->entityNameMulti  = \x27assets\x27;
        \$this->serializerGroups = [\x27assetDetails\x27, \x27categoryList\x27, \x27publishDetails\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Gives child controllers opportunity to analyze and do whatever to an entity before going through serializer.
     */
    protected function preSerializeEntity(object \$entity, string \$action = \x27view\x27): void
    {
        // During delete responses Doctrine may already de-reference the entity ID.
        // In that case, generating a public slug is not possible and should be skipped.
        if (null === \$entity->getId()) {
            return;
        }

        \$entity->setDownloadUrl(
            \$this->model->generateUrl(\$entity, true)
        );
    }

    /**
     * Convert posted parameters into what the form needs in order to successfully bind.
     *
     * @return mixed
     */
    protected function prepareParametersForBinding(Request \$request, \$parameters, \$entity, \$action)
    {
        \$assetDir = \$this->parametersHelper->get(\x27upload_dir\x27);
        \$entity->setUploadDir(\$assetDir);

        if (isset(\$parameters[\x27file\x27])) {
            if (\x27local\x27 === \$parameters[\x27storageLocation\x27]) {
                \$entity->setPath(\$parameters[\x27file\x27]);
                \$entity->setFileInfoFromFile();

                if (null === \$entity->loadFile()) {
                    return \$this->returnError(\x27File \x27.\$parameters[\x27file\x27].\x27 was not found in the asset directory.\x27, Response::HTTP_BAD_REQUEST);
                }
            } elseif (\x27remote\x27 === \$parameters[\x27storageLocation\x27]) {
                \$parameters[\x27remotePath\x27] = \$parameters[\x27file\x27];
                \$entity->setTitle(\$parameters[\x27title\x27]);
                \$entity->setStorageLocation(\x27remote\x27);
                \$entity->setRemotePath(\$parameters[\x27remotePath\x27]);
                \$entity->preUpload();
                \$entity->upload();
            }

            unset(\$parameters[\x27file\x27]);
        } elseif (\x27new\x27 === \$action) {
            return \$this->returnError(\x27File of the asset is required.\x27, Response::HTTP_BAD_REQUEST);
        }

        return \$parameters;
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
        return "@bundles/AssetBundle/Controller/Api/AssetApiController.php";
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
        return new Source("", "@bundles/AssetBundle/Controller/Api/AssetApiController.php", "/var/www/html/mautic/app/bundles/AssetBundle/Controller/Api/AssetApiController.php");
    }
}
