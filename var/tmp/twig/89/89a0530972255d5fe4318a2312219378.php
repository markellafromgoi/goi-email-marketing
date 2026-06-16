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

/* @bundles/IntegrationsBundle/Controller/FieldPaginationController.php */
class __TwigTemplate_4e63e24536fd43308a72b3220eb40ce4 extends Template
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

declare(strict_types=1);

namespace Mautic\\IntegrationsBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\CommonController;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Form\\Type\\IntegrationSyncSettingsObjectFieldMappingType;
use Mautic\\IntegrationsBundle\\Helper\\ConfigIntegrationsHelper;
use Mautic\\IntegrationsBundle\\Helper\\FieldFilterHelper;
use Mautic\\IntegrationsBundle\\Helper\\FieldMergerHelper;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormSyncInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class FieldPaginationController extends CommonController
{
    /**
     * @return Response
     */
    public function paginateAction(
        Request \$request,
        FormFactoryInterface \$formFactory,
        ConfigIntegrationsHelper \$integrationsHelper,
        string \$integration,
        string \$object,
        int \$page,
    ) {
        // Check ACL
        if (!\$this->security->isGranted(\x27plugin:plugins:manage\x27)) {
            return \$this->accessDenied();
        }

        // Find the integration
        try {
            /** @var ConfigFormSyncInterface \$integrationObject */
            \$integrationObject        = \$integrationsHelper->getIntegration(\$integration);
            \$integrationConfiguration = \$integrationObject->getIntegrationConfiguration();
        } catch (IntegrationNotFoundException) {
            return \$this->notFound();
        }

        \$keyword         = \$request->get(\x27keyword\x27);
        \$featureSettings = \$integrationConfiguration->getFeatureSettings();
        \$currentFields   = \$this->getFields(\$request, \$integrationObject, \$featureSettings, \$object);

        \$fieldFilterHelper = new FieldFilterHelper(\$integrationObject);
        if (\$keyword) {
            \$fieldFilterHelper->filterFieldsByKeyword(\$object, \$keyword, \$page);
        } else {
            \$fieldFilterHelper->filterFieldsByPage(\$object, \$page);
        }

        // Create the form
        \$form = \$formFactory->create(
            IntegrationSyncSettingsObjectFieldMappingType::class,
            \$currentFields,
            [
                \x27integrationFields\x27 => \$fieldFilterHelper->getFilteredFields(),
                \x27page\x27              => \$page,
                \x27keyword\x27           => \$keyword,
                \x27totalFieldCount\x27   => \$fieldFilterHelper->getTotalFieldCount(),
                \x27object\x27            => \$object,
                \x27integrationObject\x27 => \$integrationObject,
                \x27csrf_protection\x27   => false,
            ]
        );

        \$html = \$this->render(
            \x27@Integrations/Config/field_mapping.html.twig\x27,
            [
                \x27form\x27        => \$form->createView(),
                \x27integration\x27 => \$integration,
                \x27object\x27      => \$object,
                \x27page\x27        => \$page,
            ]
        )->getContent();

        \$prefix   = \"integration_config[featureSettings][sync][fieldMappings][\$object]\";
        \$idPrefix = str_replace([\x27][\x27, \x27[\x27, \x27]\x27], \x27_\x27, \$prefix);
        if (str_ends_with(\$idPrefix, \x27_\x27)) {
            \$idPrefix = substr(\$idPrefix, 0, -1);
        }

        \$formType = \x27integration_sync_settings_object_field_mapping\x27;
        \$html     = preg_replace(\x27/\x27.\$formType.\x27\\[(.*?)\\]/\x27, \$prefix.\x27[\$1]\x27, \$html);
        \$html     = str_replace(\$formType, \$idPrefix, \$html);

        return new JsonResponse(
            [
                \x27success\x27 => 1,
                \x27html\x27    => \$html,
            ]
        );
    }

    private function getFields(Request \$request, ConfigFormSyncInterface \$integrationObject, array \$featureSettings, string \$object): array
    {
        \$fields = \$featureSettings[\x27sync\x27][\x27fieldMappings\x27] ?? [];

        if (!isset(\$fields[\$object])) {
            \$fields[\$object] = [];
        }

        // Pull those changed from session
        \$session       = \$request->getSession();
        \$sessionFields = \$session->get(sprintf(\x27%s-fields\x27, \$integrationObject->getName()), []);

        if (!isset(\$sessionFields[\$object])) {
            return \$fields[\$object];
        }

        \$fieldMerger = new FieldMergerHelper(\$integrationObject, \$fields);
        \$fieldMerger->mergeSyncFieldMapping(\$object, \$sessionFields[\$object]);

        return \$fieldMerger->getFieldMappings()[\$object];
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
        return "@bundles/IntegrationsBundle/Controller/FieldPaginationController.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Controller/FieldPaginationController.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Controller/FieldPaginationController.php");
    }
}
