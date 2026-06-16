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

/* @bundles/LeadBundle/Controller/Api/CustomFieldsApiControllerTrait.php */
class __TwigTemplate_47a14d56b2149c38a8b3036fd110aba6 extends Template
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

namespace Mautic\\LeadBundle\\Controller\\Api;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\CustomFieldEntityInterface;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

trait CustomFieldsApiControllerTrait
{
    private ?RequestStack \$requestStack = null;

    /**
     * @var mixed[]
     */
    private \$fieldCache = [];

    /**
     * Remove IpAddress and lastActive as it\x27ll be handled outside the form.
     *
     * @param mixed[]      \$parameters
     * @param Lead|Company \$entity
     * @param string       \$action
     *
     * @return mixed|void
     */
    protected function prepareParametersForBinding(Request \$request, \$parameters, \$entity, \$action)
    {
        if (\x27company\x27 === \$this->entityNameOne) {
            \$object = \x27company\x27;
        } else {
            \$object = \x27lead\x27;
            unset(\$parameters[\x27lastActive\x27], \$parameters[\x27tags\x27], \$parameters[\x27ipAddress\x27]);
        }

        if (in_array(\$request->getMethod(), [\x27POST\x27, \x27PUT\x27])) {
            // If a new contact or PUT update (complete representation of the objectd), set empty fields to field defaults if the parameter
            // is not defined in the request

            /** @var FieldModel \$fieldModel */
            \$fieldModel = \$this->getModel(\x27lead.field\x27);
            \$fields     = \$fieldModel->getFieldListWithProperties(\$object);

            foreach (\$fields as \$alias => \$field) {
                // Set the default value if the parameter is not included in the request, there is no value for the given entity, and a default is defined
                \$currentValue = \$entity->getFieldValue(\$alias);
                if (!isset(\$parameters[\$alias]) && (\x27\x27 === \$currentValue || null == \$currentValue) && \x27\x27 !== \$field[\x27defaultValue\x27] && null !== \$field[\x27defaultValue\x27]) {
                    \$parameters[\$alias] = \$field[\x27defaultValue\x27];
                }
            }
        }

        return \$parameters;
    }

    /**
     * Flatten fields into an \x27all\x27 key for dev convenience.
     */
    protected function preSerializeEntity(object \$entity, string \$action = \x27view\x27): void
    {
        if (\$entity instanceof CustomFieldEntityInterface) {
            \$fields        = \$entity->getFields();
            \$fields[\x27all\x27] = \$entity->getProfileFields();

            // Temporary hack to address numbers being type casted to float which broke some API implementations because M2 used to return
            // these as strings and values are normalized in a dozen differneet ways throughout LeadModel::setFieldValues methods and became
            // too risky to hotfix
            \$fields = \$this->fixNumbers(\$fields);

            \$entity->setFields(\$fields);
        }
    }

    /**
     * @param mixed[] \$fields
     *
     * @return mixed[]
     */
    private function fixNumbers(array \$fields): array
    {
        \$numberFields = [];
        foreach (\$fields as \$group => \$groupFields) {
            if (\x27all\x27 === \$group) {
                continue;
            }

            foreach (\$groupFields as \$field => \$fieldDefinition) {
                if (\x27points\x27 === \$field) {
                    // Points were always a number in M2
                    \$numberFields[\$field] = (int) \$fields[\$group][\$field][\x27value\x27];
                }

                if (\x27number\x27 !== \$fieldDefinition[\x27type\x27] || null === \$fields[\$group][\$field][\x27value\x27]) {
                    continue;
                }

                // Some requests don\x27t seem to have properties unserialized by default (even in M2)
                if (!isset(\$fieldDefinition[\x27properties\x27])) {
                    \$fieldDefinition[\x27properties\x27] = [];
                }
                \$properties = is_string(\$fieldDefinition[\x27properties\x27]) ? unserialize(\$fieldDefinition[\x27properties\x27]) : \$fieldDefinition[\x27properties\x27];

                \$fields[\$group][\$field][\x27value\x27]           = empty(\$properties[\x27scale\x27]) ? (int) \$fields[\$group][\$field][\x27value\x27]
                    : (float) \$fields[\$group][\$field][\x27value\x27];
                \$fields[\$group][\$field][\x27normalizedValue\x27] = empty(\$properties[\x27scale\x27]) ? (int) \$fields[\$group][\$field][\x27normalizedValue\x27]
                    : (float) \$fields[\$group][\$field][\x27normalizedValue\x27];

                \$numberFields[\$field] = \$fields[\$group][\$field][\x27value\x27];
            }
        }

        // Fix \"all\" fields
        \$fields[\x27all\x27] = array_merge(\$fields[\x27all\x27], \$numberFields);

        return \$fields;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getEntityFormOptions(): array
    {
        \$object = (\x27company\x27 === \$this->entityNameOne) ? \x27company\x27 : \x27lead\x27;

        if (!empty(\$this->fieldCache[\$object])) {
            return \$this->fieldCache[\$object];
        }

        \$model = \$this->getModel(\x27lead.field\x27);
        \\assert(\$model instanceof FieldModel);

        \$fields = \$model->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27f.isPublished\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                        ],
                        [
                            \x27column\x27 => \x27f.object\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$object,
                        ],
                    ],
                ],
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
            ]
        );
        \\assert(\$fields instanceof Paginator);

        \$this->fieldCache[\$object] = [\x27fields\x27 => \$fields->getIterator()];

        return \$this->fieldCache[\$object];
    }

    /**
     * @param Lead|Company \$entity
     * @param Form         \$form
     * @param mixed[]      \$parameters
     * @param bool         \$isPostOrPatch
     *
     * @return bool|void
     */
    protected function setCustomFieldValues(\$entity, \$form, \$parameters, \$isPostOrPatch = false)
    {
        // set the custom field values
        // pull the data from the form in order to apply the form\x27s formatting
        foreach (\$form as \$f) {
            \$parameters[\$f->getName()] = \$f->getData();
        }

        if (\$isPostOrPatch) {
            // Don\x27t overwrite the contacts accumulated points
            if (isset(\$parameters[\x27points\x27]) && empty(\$parameters[\x27points\x27])) {
                unset(\$parameters[\x27points\x27]);
            }

            // When merging a contact because of a unique identifier match in POST /api/contacts//new or PATCH /api/contacts//edit all 0 values must be unset because
            // we have to assume 0 was not meant to overwrite an existing value. Other empty values will be caught by LeadModel::setFieldValues
            \$parameters = array_filter(
                \$parameters,
                function (\$value): bool {
                    if (is_numeric(\$value)) {
                        return 0 !== (int) \$value;
                    }

                    return true;
                }
            );
        }

        \$overwriteWithBlank = !\$isPostOrPatch;
        if (isset(\$parameters[\x27overwriteWithBlank\x27]) && !empty(\$parameters[\x27overwriteWithBlank\x27])) {
            \$overwriteWithBlank = true;
            unset(\$parameters[\x27overwriteWithBlank\x27]);
        }

        \$this->model->setFieldValues(\$entity, \$parameters, \$overwriteWithBlank);
    }

    #[\\Symfony\\Contracts\\Service\\Attribute\\Required]
    public function setRequestStack(RequestStack \$requestStack): void
    {
        \$this->requestStack = \$requestStack;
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
        return "@bundles/LeadBundle/Controller/Api/CustomFieldsApiControllerTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/Api/CustomFieldsApiControllerTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/Api/CustomFieldsApiControllerTrait.php");
    }
}
