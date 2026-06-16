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

/* @bundles/FormBundle/Config/config.php */
class __TwigTemplate_611cdb9f8c013a081a586e06433e61fb extends Template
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

use Mautic\\FormBundle\\Event\\Service\\FieldValueTransformer;
use Mautic\\FormBundle\\Form\\Type\\FieldType;
use Mautic\\FormBundle\\Form\\Type\\SubmitActionEmailType;
use Mautic\\FormBundle\\Form\\Type\\SubmitActionRepostType;
use Mautic\\FormBundle\\Helper\\BlockedFreeEmailProvidersHelper;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Helper\\FormUploader;
use Mautic\\FormBundle\\Helper\\TokenHelper;
use Mautic\\FormBundle\\Validator\\Constraint\\FileExtensionConstraintValidator;
use Mautic\\FormBundle\\Validator\\UploadFieldValidator;

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_formaction_action\x27 => [
                \x27path\x27       => \x27/forms/action/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ActionController::executeAction\x27,
            ],
            \x27mautic_formfield_action\x27 => [
                \x27path\x27       => \x27/forms/field/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\FieldController::executeAction\x27,
            ],
            \x27mautic_form_index\x27 => [
                \x27path\x27       => \x27/forms/{page}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
            ],
            \x27mautic_form_results\x27 => [
                \x27path\x27       => \x27/forms/results/{objectId}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::indexAction\x27,
            ],
            \x27mautic_form_export\x27 => [
                \x27path\x27       => \x27/forms/results/{objectId}/export/{format}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::exportAction\x27,
                \x27defaults\x27   => [
                    \x27format\x27 => \x27csv\x27,
                ],
            ],
            \x27mautic_form_results_add_segment\x27 => [
                \x27path\x27       => \x27/forms/results/{objectId}/add-to-segment\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::addToSegmentAction\x27,
            ],
            \x27mautic_form_results_action\x27 => [
                \x27path\x27       => \x27/forms/results/{formId}/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::executeAction\x27,
                \x27defaults\x27   => [
                    \x27objectId\x27 => 0,
                ],
            ],
            \x27mautic_form_action\x27 => [
                \x27path\x27       => \x27/forms/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_formstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27forms\x27,
                \x27path\x27            => \x27/forms\x27,
                \x27controller\x27      => Mautic\\FormBundle\\Controller\\Api\\FormApiController::class,
            ],
            \x27mautic_api_formresults\x27 => [
                \x27path\x27       => \x27/forms/{formId}/submissions\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\Api\\SubmissionApiController::getEntitiesAction\x27,
            ],
            \x27mautic_api_formresult\x27 => [
                \x27path\x27       => \x27/forms/{formId}/submissions/{submissionId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\Api\\SubmissionApiController::getEntityAction\x27,
            ],
            \x27mautic_api_contactformresults\x27 => [
                \x27path\x27       => \x27/forms/{formId}/submissions/contact/{contactId}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\Api\\SubmissionApiController::getEntitiesForContactAction\x27,
            ],
            \x27mautic_api_formdeletefields\x27 => [
                \x27path\x27       => \x27/forms/{formId}/fields/delete\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\Api\\FormApiController::deleteFieldsAction\x27,
                \x27method\x27     => \x27DELETE\x27,
            ],
            \x27mautic_api_formdeleteactions\x27 => [
                \x27path\x27       => \x27/forms/{formId}/actions/delete\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\Api\\FormApiController::deleteActionsAction\x27,
                \x27method\x27     => \x27DELETE\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_form_file_download\x27 => [
                \x27path\x27       => \x27/forms/results/file/{submissionId}/{field}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::downloadFileAction\x27,
            ],
            \x27mautic_form_file_download_by_name\x27 => [
                \x27path\x27       => \x27/forms/results/file/{fieldId}/filename/{fileName}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::downloadFileByFileNameAction\x27,
            ],
            \x27mautic_form_postresults\x27 => [
                \x27path\x27       => \x27/form/submit\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::submitAction\x27,
            ],
            \x27mautic_form_generateform\x27 => [
                \x27path\x27       => \x27/form/generate.js\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::generateAction\x27,
            ],
            \x27mautic_form_postmessage\x27 => [
                \x27path\x27       => \x27/form/message\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::messageAction\x27,
            ],
            \x27mautic_form_preview\x27 => [
                \x27path\x27       => \x27/form/{id}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::previewAction\x27,
                \x27defaults\x27   => [
                    \x27id\x27 => \x270\x27,
                ],
            ],
            \x27mautic_form_embed\x27 => [
                \x27path\x27       => \x27/form/embed/{id}\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::embedAction\x27,
            ],
            \x27mautic_form_postresults_ajax\x27 => [
                \x27path\x27       => \x27/form/submit/ajax\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\AjaxController::submitAction\x27,
            ],
            \x27mautic_form_company_lookup\x27 => [
                \x27path\x27       => \x27/form/company-lookup/autocomplete\x27,
                \x27controller\x27 => \x27Mautic\\FormBundle\\Controller\\PublicController::lookupCompanyAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.form.forms\x27 => [
                    \x27route\x27    => \x27mautic_form_index\x27,
                    \x27access\x27   => [\x27form:forms:viewown\x27, \x27form:forms:viewother\x27],
                    \x27parent\x27   => \x27mautic.core.components\x27,
                    \x27priority\x27 => 200,
                ],
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27form\x27 => [
            \x27class\x27 => Mautic\\FormBundle\\Entity\\Form::class,
        ],
    ],

    \x27services\x27 => [
        \x27forms\x27 => [
            \x27mautic.form.type.field\x27 => [
                \x27class\x27       => FieldType::class,
                \x27arguments\x27   => [
                    \x27translator\x27,
                    \x27mautic.form.collector.object\x27,
                    \x27mautic.form.collector.field\x27,
                    \x27mautic.form.collector.already.mapped.field\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27setFieldModel\x27 => [\x27mautic.form.model.field\x27],
                    \x27setFormModel\x27  => [\x27mautic.form.model.form\x27],
                ],
            ],
            \x27mautic.form.type.form_submitaction_sendemail\x27 => [
                \x27class\x27       => SubmitActionEmailType::class,
                \x27arguments\x27   => [
                    \x27translator\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27setFieldModel\x27 => [\x27mautic.form.model.field\x27],
                    \x27setFormModel\x27  => [\x27mautic.form.model.form\x27],
                ],
            ],
            \x27mautic.form.type.form_submitaction_repost\x27 => [
                \x27class\x27       => SubmitActionRepostType::class,
                \x27methodCalls\x27 => [
                    \x27setFieldModel\x27 => [\x27mautic.form.model.field\x27],
                    \x27setFormModel\x27  => [\x27mautic.form.model.form\x27],
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.form.collector.object\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\Collector\\ObjectCollector::class,
                \x27arguments\x27 => [\x27event_dispatcher\x27],
            ],
            \x27mautic.form.collector.field\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\Collector\\FieldCollector::class,
                \x27arguments\x27 => [\x27event_dispatcher\x27],
            ],
            \x27mautic.form.collector.mapped.object\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\Collector\\MappedObjectCollector::class,
                \x27arguments\x27 => [\x27mautic.form.collector.field\x27],
            ],
            \x27mautic.form.collector.already.mapped.field\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\Collector\\AlreadyMappedFieldCollector::class,
                \x27arguments\x27 => [\x27mautic.cache.provider_tag_aware\x27],
            ],
            \x27mautic.helper.form.field_helper\x27 => [
                \x27class\x27     => FormFieldHelper::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27validator\x27,
                ],
            ],
            \x27mautic.form.helper.form_uploader\x27 => [
                \x27class\x27     => FormUploader::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.file_uploader\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.form.helper.token\x27 => [
                \x27class\x27     => TokenHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.form.model.form\x27,
                    \x27mautic.security\x27,
                ],
            ],
            \x27mautic.form.service.field.value.transformer\x27 => [
                \x27class\x27     => FieldValueTransformer::class,
                \x27arguments\x27 => [
                    \x27router\x27,
                ],
            ],
            \x27mautic.form.helper.properties.accessor\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\Helper\\PropertiesAccessor::class,
                \x27arguments\x27 => [
                    \x27mautic.form.model.form\x27,
                ],
            ],
        ],
        \x27validator\x27 => [
            \x27mautic.form.validator.upload_field_validator\x27 => [
                \x27class\x27     => UploadFieldValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.core.validator.file_upload\x27,
                ],
            ],
            \x27mautic.form.validator.constraint.file_extension_constraint_validator\x27 => [
                \x27class\x27     => FileExtensionConstraintValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
                \x27tags\x27 => [
                    \x27name\x27  => \x27validator.constraint_validator\x27,
                    \x27alias\x27 => \x27file_extension_constraint_validator\x27,
                ],
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.form.fixture.form\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\DataFixtures\\ORM\\LoadFormData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.form.model.form\x27, \x27mautic.form.model.field\x27, \x27mautic.form.model.action\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.form.fixture.form_result\x27 => [
                \x27class\x27     => Mautic\\FormBundle\\DataFixtures\\ORM\\LoadFormResultData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.page.model.page\x27, \x27mautic.form.model.submission\x27],
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27form_upload_dir\x27              => \x27%mautic.application_dir%/media/files/form\x27,
        \x27blacklisted_extensions\x27       => [\x27php\x27, \x27sh\x27],
        \x27do_not_submit_emails\x27         => [],
        \x27blocked_free_email_providers\x27 => BlockedFreeEmailProvidersHelper::load(),
        \x27form_results_data_sources\x27    => false,
        \x27successful_submit_action\x27     => \x27top\x27,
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
        return "@bundles/FormBundle/Config/config.php";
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
        return new Source("", "@bundles/FormBundle/Config/config.php", "/var/www/html/mautic/app/bundles/FormBundle/Config/config.php");
    }
}
