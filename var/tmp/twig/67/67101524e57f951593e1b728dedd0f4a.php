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

/* @bundles/FormBundle/Controller/FieldController.php */
class __TwigTemplate_5a552a6f14332e0f9a76d2a8d2964d8c extends Template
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
use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Collector\\AlreadyMappedFieldCollectorInterface;
use Mautic\\FormBundle\\Collector\\MappedObjectCollectorInterface;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Twig\\Environment;

class FieldController extends CommonFormController
{
    public function __construct(
        private FormModel \$formModel,
        private FieldModel \$formFieldModel,
        FormFieldHelper \$fieldHelper,
        FormFactoryInterface \$formFactory,
        private MappedObjectCollectorInterface \$mappedObjectCollector,
        private AlreadyMappedFieldCollectorInterface \$alreadyMappedFieldCollector,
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
        \$this->fieldHelper                 = \$fieldHelper;
        \$this->formFactory                 = \$formFactory;

        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * Generates new form and processes post data.
     *
     * @return Response
     */
    public function newAction(Request \$request, Environment \$twig)
    {
        \$success = 0;
        \$valid   = \$cancelled   = false;
        \$method  = \$request->getMethod();
        \$session = \$request->getSession();

        if (\x27POST\x27 == \$method) {
            \$formField = \$request->request->all()[\x27formfield\x27] ?? [];
            \$fieldType = \$formField[\x27type\x27];
            \$formId    = \$formField[\x27formId\x27];
        } else {
            \$fieldType = \$request->query->get(\x27type\x27);
            \$formId    = \$request->query->get(\x27formId\x27);
            \$formField = [
                \x27type\x27     => \$fieldType,
                \x27formId\x27   => \$formId,
                \x27parent\x27   => \$request->query->get(\x27parent\x27),
            ];
        }

        \$customComponents = \$this->formModel->getCustomComponents();
        \$customParams     = \$customComponents[\x27fields\x27][\$fieldType] ?? false;
        // ajax only for form fields
        if (!\$fieldType
            || !\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
        ) {
            return \$this->modalAccessDenied();
        }

        // Generate the form
        \$form = \$this->getFieldForm(\$formId, \$formField);

        if (!empty(\$customParams)) {
            \$formField[\x27isCustom\x27]         = true;
            \$formField[\x27customParameters\x27] = \$customParams;
        }

        // Check for a submitted form and process it
        if (\x27POST\x27 == \$method) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$keyId = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));

                    // save the properties to session
                    \$fields          = \$session->get(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, []);
                    \$formData        = \$form->getData();
                    \$formField       = array_merge(\$formField, \$formData);
                    \$formField[\x27id\x27] = \$keyId;

                    // Get aliases in order to generate a new one for the new field
                    \$aliases = [];
                    foreach (\$fields as \$f) {
                        \$aliases[] = \$f[\x27alias\x27];
                    }

                    // Generate or ensure a unique alias
                    \$alias          = empty(\$formField[\x27alias\x27]) ? \$formField[\x27label\x27] : \$formField[\x27alias\x27];
                    \$formFieldModel = \$this->getModel(\x27form.field\x27);
                    \\assert(\$formFieldModel instanceof FieldModel);
                    \$formField[\x27alias\x27] = \$formFieldModel->generateAlias(\$alias, \$aliases);

                    // Force required for captcha if not a honeypot
                    if (\x27captcha\x27 == \$formField[\x27type\x27]) {
                        \$formField[\x27isRequired\x27] = !empty(\$formField[\x27properties\x27][\x27captcha\x27]);
                    }

                    // Add it to the next to last assuming the last is the submit button
                    if (count(\$fields)) {
                        \$lastField = end(\$fields);
                        \$lastKey   = key(\$fields);
                        array_pop(\$fields);

                        \$fields[\$keyId]   = \$formField;
                        \$fields[\$lastKey] = \$lastField;
                    } else {
                        \$fields[\$keyId] = \$formField;
                    }

                    \$session->set(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, \$fields);

                    // Keep track of used lead fields
                    if (!empty(\$formField[\x27mappedObject\x27]) && !empty(\$formField[\x27mappedField\x27]) && empty(\$formData[\x27parent\x27])) {
                        \$this->alreadyMappedFieldCollector->addField(\$formId, \$formField[\x27mappedObject\x27], \$formField[\x27mappedField\x27]);
                    }
                } else {
                    \$success = 0;
                }
            }
        }

        \$viewParams = [\x27type\x27 => \$fieldType];
        if (\$cancelled || \$valid) {
            \$closeModal = true;
        } else {
            \$closeModal                = false;
            \$viewParams[\x27tmpl\x27]        = \x27field\x27;
            \$viewParams[\x27form\x27]        = (isset(\$customParams[\x27formTheme\x27])) ? \$this->setFormTheme(\$form, \$twig, \$customParams[\x27formTheme\x27]) : \$form->createView();
            \$viewParams[\x27fieldHeader\x27] = (!empty(\$customParams)) ? \$this->translator->trans(\$customParams[\x27label\x27]) : \$this->translator->transConditional(\x27mautic.core.type.\x27.\$fieldType, \x27mautic.form.field.type.\x27.\$fieldType);
        }

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27formField\x27,
            \x27success\x27       => \$success,
            \x27route\x27         => false,
        ];

        if (!empty(\$keyId)) {
            \$entity     = new Field();
            \$blank      = \$entity->convertToArray();
            \$formField  = array_merge(\$blank, \$formField);
            \$formEntity = \$this->formModel->getEntity(\$formId);

            \$passthroughVars[\x27parent\x27]    = \$formField[\x27parent\x27];
            \$passthroughVars[\x27fieldId\x27]   = \$keyId;
            \$template                     = (!empty(\$customParams)) ? \$customParams[\x27template\x27] : \x27@MauticForm/Field/\x27.\$fieldType.\x27.html.twig\x27;
            \$leadFieldModel               = \$this->getModel(\x27lead.field\x27);
            \\assert(\$leadFieldModel instanceof \\Mautic\\LeadBundle\\Model\\FieldModel);
            \$passthroughVars[\x27fieldHtml\x27] = \$this->renderView(
                \x27@MauticForm/Builder/_field_wrapper.html.twig\x27,
                [
                    \x27isConditional\x27        => !empty(\$formField[\x27parent\x27]),
                    \x27template\x27             => \$template,
                    \x27inForm\x27               => true,
                    \x27field\x27                => \$formField,
                    \x27id\x27                   => \$keyId,
                    \x27formId\x27               => \$formId,
                    \x27formName\x27             => null === \$formEntity ? \x27newform\x27 : \$formEntity->generateFormName(),
                    \x27mappedFields\x27         => \$this->mappedObjectCollector->buildCollection((string) \$formField[\x27mappedObject\x27]),
                    \x27inBuilder\x27            => true,
                    \x27fields\x27               => \$this->fieldHelper->getChoiceList(\$customComponents[\x27fields\x27]),
                    \x27viewOnlyFields\x27       => \$customComponents[\x27viewOnlyFields\x27],
                    \x27formFields\x27           => \$fields,
                ]
            );
        }

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->ajaxAction(\$request, [
            \x27contentTemplate\x27 => \x27@MauticForm/Builder/\x27.\$viewParams[\x27tmpl\x27].\x27.html.twig\x27,
            \x27viewParameters\x27  => \$viewParams,
            \x27passthroughVars\x27 => \$passthroughVars,
        ]);
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function editAction(Request \$request, Environment \$twig, \$objectId)
    {
        \$session   = \$request->getSession();
        \$method    = \$request->getMethod();
        \$formfield = \$request->request->all()[\x27formfield\x27] ?? [];
        \$formId    = \x27POST\x27 === \$method ? (\$formfield[\x27formId\x27] ?? \x27\x27) : \$request->query->get(\x27formId\x27);
        \$fields    = \$session->get(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, []);
        \$success   = 0;
        \$valid     = \$cancelled = false;
        \$formField = array_key_exists(\$objectId, \$fields) ? \$fields[\$objectId] : [];

        if (\$formField) {
            \$fieldType = \$formField[\x27type\x27];

            // ajax only for form fields
            if (!\$fieldType
                || !\$request->isXmlHttpRequest()
                || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
            ) {
                return \$this->modalAccessDenied();
            }

            // Generate the form
            \$form = \$this->getFieldForm(\$formId, \$formField);

            // Check for a submitted form and process it
            if (\x27POST\x27 == \$method) {
                if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                    if (\$valid = \$this->isFormValid(\$form)) {
                        \$success = 1;

                        // form is valid so process the data

                        // save the properties to session
                        \$session  = \$request->getSession();
                        \$fields   = \$session->get(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27);
                        \$formData = \$form->getData();

                        // overwrite with updated data
                        \$formField = array_merge(\$fields[\$objectId], \$formData);

                        if (str_contains((string) \$objectId, \x27new\x27)) {
                            // Get aliases in order to generate update for this one
                            \$aliases = [];
                            foreach (\$fields as \$k => \$f) {
                                if (\$k != \$objectId) {
                                    \$aliases[] = \$f[\x27alias\x27];
                                }
                            }
                            \$formField[\x27alias\x27] = \$this->formFieldModel->generateAlias(
                                \$formField[\x27alias\x27] ?? \$formField[\x27label\x27] ?? \x27\x27,
                                \$aliases
                            );
                        }

                        // Force required for captcha if not a honeypot
                        if (\x27captcha\x27 == \$formField[\x27type\x27]) {
                            \$formField[\x27isRequired\x27] = !empty(\$formField[\x27properties\x27][\x27captcha\x27]);
                        }

                        \$fields[\$objectId] = \$formField;
                        \$session->set(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, \$fields);

                        // Keep track of used lead fields
                        if (!empty(\$formField[\x27mappedObject\x27]) && !empty(\$formField[\x27mappedField\x27]) && empty(\$formData[\x27parent\x27])) {
                            \$this->alreadyMappedFieldCollector->addField(\$formId, \$formField[\x27mappedObject\x27], \$formField[\x27mappedField\x27]);
                        }
                    }
                }
            }

            \$viewParams       = [\x27type\x27 => \$fieldType];
            \$customComponents = \$this->formModel->getCustomComponents();
            \$customParams     = \$customComponents[\x27fields\x27][\$fieldType] ?? false;

            if (\$cancelled || \$valid) {
                \$closeModal = true;
            } else {
                \$closeModal         = false;
                \$viewParams[\x27tmpl\x27] = \x27field\x27;
                \$viewParams[\x27form\x27] = (isset(\$customParams[\x27formTheme\x27])) ? \$this->setFormTheme(
                    \$form,
                    \$twig,
                    \$customParams[\x27formTheme\x27]
                ) : \$form->createView();
                \$viewParams[\x27fieldHeader\x27] = (!empty(\$customParams))
                    ? \$this->translator->trans(\$customParams[\x27label\x27])
                    : \$this->translator->transConditional(\x27mautic.core.type.\x27.\$fieldType, \x27mautic.form.field.type.\x27.\$fieldType);
            }

            \$passthroughVars = [
                \x27mauticContent\x27 => \x27formField\x27,
                \x27success\x27       => \$success,
                \x27route\x27         => false,
            ];

            \$passthroughVars[\x27fieldId\x27] = \$objectId;
            \$template                   = (!empty(\$customParams)) ? \$customParams[\x27template\x27] : \x27@MauticForm/Field/\x27.\$fieldType.\x27.html.twig\x27;

            // prevent undefined errors
            \$entity       = new Field();
            \$blank        = \$entity->convertToArray();
            \$formField    = array_merge(\$blank, \$formField);

            \$leadFieldModel = \$this->getModel(\x27lead.field\x27);
            \\assert(\$leadFieldModel instanceof \\Mautic\\LeadBundle\\Model\\FieldModel);
            \$passthroughVars[\x27fieldHtml\x27] = \$this->renderView(
                \x27@MauticForm/Builder/_field_wrapper.html.twig\x27,
                [
                    \x27isConditional\x27        => !empty(\$formField[\x27parent\x27]),
                    \x27template\x27             => \$template,
                    \x27inForm\x27               => true,
                    \x27field\x27                => \$formField,
                    \x27id\x27                   => \$objectId,
                    \x27formId\x27               => \$formId,
                    \x27mappedFields\x27         => \$this->mappedObjectCollector->buildCollection((string) \$formField[\x27mappedObject\x27]),
                    \x27inBuilder\x27            => true,
                    \x27fields\x27               => \$this->fieldHelper->getChoiceList(\$customComponents[\x27fields\x27]),
                    \x27formFields\x27           => \$fields,
                    \x27viewOnlyFields\x27       => \$customComponents[\x27viewOnlyFields\x27],
                ]
            );

            if (\$closeModal) {
                // just close the modal
                \$passthroughVars[\x27closeModal\x27] = 1;

                return new JsonResponse(\$passthroughVars);
            }

            return \$this->ajaxAction(
                \$request,
                [
                    \x27contentTemplate\x27 => \x27@MauticForm/Builder/\x27.\$viewParams[\x27tmpl\x27].\x27.html.twig\x27,
                    \x27viewParameters\x27  => \$viewParams,
                    \x27passthroughVars\x27 => \$passthroughVars,
                ]
            );
        }

        return new JsonResponse([\x27success\x27 => 0]);
    }

    /**
     * Deletes the entity.
     *
     * @param int \$objectId
     *
     * @return JsonResponse
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$session = \$request->getSession();
        \$formId  = \$request->query->get(\x27formId\x27);
        \$fields  = \$session->get(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, []);
        \$delete  = \$session->get(\x27mautic.form.\x27.\$formId.\x27.fields.deleted\x27, []);

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
        ) {
            return \$this->accessDenied();
        }

        \$formField = (array_key_exists(\$objectId, \$fields)) ? \$fields[\$objectId] : null;

        if (\x27POST\x27 === \$request->getMethod() && null !== \$formField) {
            if (\$formField[\x27mappedObject\x27] && \$formField[\x27mappedField\x27]) {
                // Allow to select the lead field from the delete field again
                \$this->alreadyMappedFieldCollector->removeField(\$formId, \$formField[\x27mappedObject\x27], \$formField[\x27mappedField\x27]);
            }

            // add the field to the delete list
            if (!in_array(\$objectId, \$delete)) {
                \$delete[] = \$objectId;
                \$session->set(\x27mautic.form.\x27.\$formId.\x27.fields.deleted\x27, \$delete);
            }

            \$dataArray = [
                \x27mauticContent\x27 => \x27formField\x27,
                \x27success\x27       => 1,
                \x27route\x27         => false,
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    /**
     * @param int     \$formId
     * @param mixed[] \$formField
     *
     * @return mixed
     */
    private function getFieldForm(\$formId, array \$formField)
    {
        // fire the form builder event
        \$formModel = \$this->getModel(\x27form.form\x27);
        \\assert(\$formModel instanceof FormModel);
        \$customComponents = \$this->formModel->getCustomComponents();
        \$customParams     = \$customComponents[\x27fields\x27][\$formField[\x27type\x27]] ?? false;

        \$formFieldModel = \$this->getModel(\x27form.field\x27);
        \\assert(\$formFieldModel instanceof FieldModel);
        \$form = \$formFieldModel->createForm(
            \$formField,
            \$this->formFactory,
            (!empty(\$formField[\x27id\x27])) ?
                \$this->generateUrl(\x27mautic_formfield_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$formField[\x27id\x27]])
                : \$this->generateUrl(\x27mautic_formfield_action\x27, [\x27objectAction\x27 => \x27new\x27]),
            [\x27customParameters\x27 => \$customParams]
        );
        \$form->get(\x27formId\x27)->setData(\$formId);

        \$event      = new FormBuilderEvent(\$this->translator);
        \$this->dispatcher->dispatch(\$event, FormEvents::FORM_ON_BUILD);
        \$event->addValidatorsToBuilder(\$form);

        return \$form;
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
        return "@bundles/FormBundle/Controller/FieldController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/FieldController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/FieldController.php");
    }
}
