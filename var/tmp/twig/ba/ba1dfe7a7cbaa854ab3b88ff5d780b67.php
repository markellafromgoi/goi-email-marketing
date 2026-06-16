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

/* @bundles/FormBundle/Controller/AjaxController.php */
class __TwigTemplate_95affe1cf54b37790cd8d4ef3f01d3b9 extends Template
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

namespace Mautic\\FormBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Collector\\AlreadyMappedFieldCollectorInterface;
use Mautic\\FormBundle\\Collector\\FieldCollectorInterface;
use Mautic\\FormBundle\\Crate\\FieldCrate;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class AjaxController extends CommonAjaxController
{
    public function __construct(
        private FieldCollectorInterface \$fieldCollector,
        private AlreadyMappedFieldCollectorInterface \$mappedFieldCollector,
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

    public function reorderFieldsAction(Request \$request, string \$name = \x27fields\x27): JsonResponse
    {
        if (\x27form\x27 === \$name) {
            \$name = \x27fields\x27;
        }
        \$dataArray   = [\x27success\x27 => 0];
        \$sessionId   = InputHelper::clean(\$request->request->get(\x27formId\x27));
        \$sessionName = \x27mautic.form.\x27.\$sessionId.\x27.\x27.\$name.\x27.modified\x27;
        \$session     = \$request->getSession();
        \$orderName   = (\x27fields\x27 == \$name) ? \x27mauticform\x27 : \x27mauticform_action\x27;
        \$order       = InputHelper::clean(\$request->request->all()[\$orderName]);
        \$components  = \$session->get(\$sessionName);

        if (!empty(\$order) && !empty(\$components)) {
            \$components = array_replace(array_flip(\$order), \$components);
            \$session->set(\$sessionName, \$components);
            \$dataArray[\x27success\x27] = 1;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getFieldsForObjectAction(Request \$request): JsonResponse
    {
        \$formId       = \$request->get(\x27formId\x27);
        \$mappedObject = \$request->get(\x27mappedObject\x27);
        \$mappedField  = \$request->get(\x27mappedField\x27);
        \$mappedFields = \$this->mappedFieldCollector->getFields(\$formId, \$mappedObject);
        \$fields       = \$this->fieldCollector->getFields(\$mappedObject);
        \$fields       = \$fields->removeFieldsWithKeys(\$mappedFields, \$mappedField);

        return \$this->sendJsonResponse(
            [
                \x27fields\x27 => array_map(
                    fn (FieldCrate \$field): array => [
                        \x27label\x27      => \$field->getName(),
                        \x27value\x27      => \$field->getKey(),
                        \x27isListType\x27 => \$field->isListType(),
                    ],
                    \$fields->getArrayCopy()
                ),
            ]
        );
    }

    public function reorderActionsAction(Request \$request): JsonResponse
    {
        return \$this->reorderFieldsAction(\$request, \x27actions\x27);
    }

    public function updateFormFieldsAction(Request \$request): JsonResponse
    {
        \$formId     = (int) \$request->request->get(\x27formId\x27);
        \$dataArray  = [\x27success\x27 => 0];
        \$model      = \$this->getModel(\x27form\x27);
        \$entity     = \$model->getEntity(\$formId);
        \$formFields = empty(\$entity) ? [] : \$entity->getFields();
        \$fields     = [];

        foreach (\$formFields as \$field) {
            if (\x27button\x27 != \$field->getType()) {
                \$properties = \$field->getProperties();
                \$options    = [];

                if (!empty(\$properties[\x27list\x27][\x27list\x27])) {
                    // If the field is a SELECT field then the data gets stored in [list][list]
                    \$optionList = \$properties[\x27list\x27][\x27list\x27];
                } elseif (!empty(\$properties[\x27optionlist\x27][\x27list\x27])) {
                    // If the field is a radio or a checkbox then it will be stored in [optionlist][list]
                    \$optionList = \$properties[\x27optionlist\x27][\x27list\x27];
                }
                if (!empty(\$optionList)) {
                    foreach (\$optionList as \$listItem) {
                        if (is_array(\$listItem) && isset(\$listItem[\x27value\x27]) && isset(\$listItem[\x27label\x27])) {
                            // The select box needs values to be [value] => label format so make sure we have that style then put it in
                            \$options[\$listItem[\x27value\x27]] = \$listItem[\x27label\x27];
                        } elseif (!is_array(\$listItem)) {
                            // Keeping for BC
                            \$options[] = \$listItem;
                        }
                    }
                }

                \$fields[] = [
                    \x27id\x27      => \$field->getId(),
                    \x27label\x27   => \$field->getLabel(),
                    \x27alias\x27   => \$field->getAlias(),
                    \x27type\x27    => \$field->getType(),
                    \x27options\x27 => \$options,
                ];

                // Be sure to not pollute the symbol table.
                unset(\$optionList);
            }
        }

        \$dataArray[\x27fields\x27]  = \$fields;
        \$dataArray[\x27success\x27] = 1;

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Ajax submit for forms.
     */
    public function submitAction(Request \$request): JsonResponse
    {
        \$response     = \$this->forwardWithPost(\x27Mautic\\FormBundle\\Controller\\PublicController::submitAction\x27, \$request->request->all(), [], [\x27ajax\x27 => true]);
        \$responseData = json_decode(\$response->getContent(), true);
        \$success      = (!in_array(\$response->getStatusCode(), [404, 500]) && empty(\$responseData[\x27errorMessage\x27])
            && empty(\$responseData[\x27validationErrors\x27]));

        \$message = \x27\x27;
        \$type    = \x27\x27;
        if (isset(\$responseData[\x27successMessage\x27])) {
            \$message = \$responseData[\x27successMessage\x27];
            \$type    = \x27notice\x27;
        } elseif (isset(\$responseData[\x27errorMessage\x27])) {
            \$message = \$responseData[\x27errorMessage\x27];
            \$type    = \x27error\x27;
        }

        \$data = is_array(\$responseData)
            ? array_merge(\$responseData, [\x27message\x27 => \$message, \x27type\x27 => \$type, \x27success\x27 => \$success])
            : [];

        return \$this->sendJsonResponse(\$data);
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
        return "@bundles/FormBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/AjaxController.php");
    }
}
