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

/* @bundles/FormBundle/Controller/ActionController.php */
class __TwigTemplate_48513c7950d33a4ae888419fd2c89907 extends Template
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

use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Form\\Type\\ActionType;
use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class ActionController extends CommonFormController
{
    /**
     * Generates new form and processes post data.
     *
     * @return Response
     */
    public function newAction(Request \$request)
    {
        \$success = 0;
        \$valid   = \$cancelled   = false;
        \$method  = \$request->getMethod();
        \$session = \$request->getSession();

        if (\x27POST\x27 == \$method) {
            \$formAction = \$request->request->all()[\x27formaction\x27] ?? [];
            \$actionType = \$formAction[\x27type\x27];
            \$formId     = \$formAction[\x27formId\x27];
        } else {
            \$actionType = \$request->query->get(\x27type\x27);
            \$formId     = \$request->query->get(\x27formId\x27);
            \$formAction = [
                \x27type\x27   => \$actionType,
                \x27formId\x27 => \$formId,
            ];
        }

        // ajax only for form fields
        if (!\$actionType
            || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
        ) {
            return \$this->modalAccessDenied();
        }

        // fire the form builder event
        \$formModel = \$this->getModel(\x27form.form\x27);
        \\assert(\$formModel instanceof FormModel);
        \$customComponents = \$formModel->getCustomComponents();
        \$form             = \$this->formFactory->create(ActionType::class, \$formAction, [
            \x27action\x27   => \$this->generateUrl(\x27mautic_formaction_action\x27, [\x27objectAction\x27 => \x27new\x27]),
            \x27settings\x27 => \$customComponents[\x27actions\x27][\$actionType],
            \x27formId\x27   => \$formId,
        ]);
        \$form->get(\x27formId\x27)->setData(\$formId);
        \$formAction[\x27settings\x27] = \$customComponents[\x27actions\x27][\$actionType];

        // Check for a submitted form and process it
        if (\x27POST\x27 == \$method) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$keyId = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));

                    // save the properties to session
                    \$actions          = \$session->get(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27, []);
                    \$formData         = \$form->getData();
                    \$formAction       = array_merge(\$formAction, \$formData);
                    \$formAction[\x27id\x27] = \$keyId;
                    if (empty(\$formAction[\x27name\x27])) {
                        // set it to the event default
                        \$formAction[\x27name\x27] = \$this->translator->trans(\$formAction[\x27settings\x27][\x27label\x27]);
                    }
                    \$actions[\$keyId] = \$formAction;
                    \$session->set(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27, \$actions);
                } else {
                    \$success = 0;
                }
            }
        }

        \$viewParams = [\x27type\x27 => \$actionType];

        if (\$cancelled || \$valid) {
            \$closeModal = true;
        } else {
            \$closeModal                 = false;
            \$viewParams[\x27tmpl\x27]         = \x27action\x27;
            \$viewParams[\x27form\x27]         = \$form->createView();
            \$header                     = \$formAction[\x27settings\x27][\x27label\x27];
            \$viewParams[\x27actionHeader\x27] = \$this->translator->trans(\$header);

            if (isset(\$formAction[\x27settings\x27][\x27formTheme\x27])) {
                \$viewParams[\x27formTheme\x27] = \$formAction[\x27settings\x27][\x27formTheme\x27];
            }
        }

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27formAction\x27,
            \x27success\x27       => \$success,
            \x27route\x27         => false,
        ];

        if (!empty(\$keyId)) {
            // prevent undefined errors
            \$entity     = new Action();
            \$blank      = \$entity->convertToArray();
            \$formAction = array_merge(\$blank, \$formAction);

            \$template = (!empty(\$formAction[\x27settings\x27][\x27template\x27])) ? \$formAction[\x27settings\x27][\x27template\x27] :
                \x27@MauticForm/Action/base_form_action.html.twig\x27;
            \$passthroughVars[\x27actionId\x27]   = \$keyId;
            \$passthroughVars[\x27actionHtml\x27] = \$this->renderView(\$template, [
                \x27inForm\x27 => true,
                \x27action\x27 => \$formAction,
                \x27id\x27     => \$keyId,
                \x27formId\x27 => \$formId,
            ]);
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
    public function editAction(Request \$request, \$objectId)
    {
        \$session    = \$request->getSession();
        \$method     = \$request->getMethod();
        \$formaction = \$request->request->all()[\x27formaction\x27] ?? [];
        \$formId     = \x27POST\x27 === \$method ? (\$formaction[\x27formId\x27] ?? \x27\x27) : \$request->query->get(\x27formId\x27);
        \$actions    = \$session->get(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27, []);
        \$success    = 0;
        \$valid      = \$cancelled      = false;
        \$formAction = array_key_exists(\$objectId, \$actions) ? \$actions[\$objectId] : null;

        if (null !== \$formAction) {
            \$formModel = \$this->getModel(\x27form.form\x27);
            \\assert(\$formModel instanceof FormModel);
            \$actionType             = \$formAction[\x27type\x27];
            \$customComponents       = \$formModel->getCustomComponents();
            \$formAction[\x27settings\x27] = \$customComponents[\x27actions\x27][\$actionType];

            // ajax only for form fields
            if (!\$actionType
                || !\$request->isXmlHttpRequest()
                || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
            ) {
                return \$this->modalAccessDenied();
            }

            \$form = \$this->formFactory->create(ActionType::class, \$formAction, [
                \x27action\x27   => \$this->generateUrl(\x27mautic_formaction_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]),
                \x27settings\x27 => \$formAction[\x27settings\x27],
                \x27formId\x27   => \$formId,
            ]);
            \$form->get(\x27formId\x27)->setData(\$formId);

            // Check for a submitted form and process it
            if (\x27POST\x27 == \$method) {
                if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                    if (\$valid = \$this->isFormValid(\$form)) {
                        \$success = 1;

                        // form is valid so process the data

                        // save the properties to session
                        \$session  = \$request->getSession();
                        \$actions  = \$session->get(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27);
                        \$formData = \$form->getData();
                        // overwrite with updated data
                        \$formAction = array_merge(\$actions[\$objectId], \$formData);
                        if (empty(\$formAction[\x27name\x27])) {
                            // set it to the event default
                            \$formAction[\x27name\x27] = \$this->translator->trans(\$formAction[\x27settings\x27][\x27label\x27]);
                        }
                        \$actions[\$objectId] = \$formAction;
                        \$session->set(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27, \$actions);

                        // generate HTML for the field
                        \$keyId = \$objectId;

                        // take note if this is a submit button or not
                        if (\x27button\x27 == \$actionType) {
                            \$submits = \$session->get(\x27mautic.formactions.submits\x27, []);
                            if (\x27submit\x27 == \$formAction[\x27properties\x27][\x27type\x27] && !in_array(\$keyId, \$submits)) {
                                // button type updated to submit
                                \$submits[] = \$keyId;
                                \$session->set(\x27mautic.formactions.submits\x27, \$submits);
                            } elseif (\x27submit\x27 != \$formAction[\x27properties\x27][\x27type\x27] && in_array(\$keyId, \$submits)) {
                                // button type updated to something other than submit
                                \$key = array_search(\$keyId, \$submits);
                                unset(\$submits[\$key]);
                                \$session->set(\x27mautic.formactions.submits\x27, \$submits);
                            }
                        }
                    }
                }
            }

            \$viewParams = [\x27type\x27 => \$actionType];
            if (\$cancelled || \$valid) {
                \$closeModal = true;
            } else {
                \$closeModal                 = false;
                \$viewParams[\x27tmpl\x27]         = \x27action\x27;
                \$viewParams[\x27form\x27]         = \$form->createView();
                \$viewParams[\x27actionHeader\x27] = \$this->translator->trans(\$formAction[\x27settings\x27][\x27label\x27]);

                if (isset(\$formAction[\x27settings\x27][\x27formTheme\x27])) {
                    \$viewParams[\x27formTheme\x27] = \$formAction[\x27settings\x27][\x27formTheme\x27];
                }
            }

            \$passthroughVars = [
                \x27mauticContent\x27 => \x27formAction\x27,
                \x27success\x27       => \$success,
                \x27route\x27         => false,
            ];

            if (!empty(\$keyId)) {
                \$passthroughVars[\x27actionId\x27] = \$keyId;

                // prevent undefined errors
                \$entity     = new Action();
                \$blank      = \$entity->convertToArray();
                \$formAction = array_merge(\$blank, \$formAction);
                \$template   = (!empty(\$formAction[\x27settings\x27][\x27template\x27])) ? \$formAction[\x27settings\x27][\x27template\x27] :
                    \x27@MauticForm/Action/base_form_action.html.twig\x27;
                \$passthroughVars[\x27actionHtml\x27] = \$this->renderView(\$template, [
                    \x27inForm\x27 => true,
                    \x27action\x27 => \$formAction,
                    \x27id\x27     => \$keyId,
                    \x27formId\x27 => \$formId,
                ]);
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

        return new JsonResponse([\x27success\x27 => 0]);
    }

    /**
     * Deletes the entity.
     *
     * @return JsonResponse
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$session = \$request->getSession();
        \$formId  = \$request->query->get(\x27formId\x27);
        \$actions = \$session->get(\x27mautic.form.\x27.\$formId.\x27.actions.modified\x27, []);
        \$delete  = \$session->get(\x27mautic.form.\x27.\$formId.\x27.actions.deleted\x27, []);

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27, \x27form:forms:create\x27], \x27MATCH_ONE\x27)
        ) {
            return \$this->accessDenied();
        }

        \$formAction = (array_key_exists(\$objectId, \$actions)) ? \$actions[\$objectId] : null;
        if (\x27POST\x27 == \$request->getMethod() && null !== \$formAction) {
            // add the field to the delete list
            if (!in_array(\$objectId, \$delete)) {
                \$delete[] = \$objectId;
                \$session->set(\x27mautic.form.\x27.\$formId.\x27.actions.deleted\x27, \$delete);
            }

            // take note if this is a submit button or not
            if (\x27button\x27 == \$formAction[\x27type\x27]) {
                \$submits    = \$session->get(\x27mautic.formactions.submits\x27, []);
                \$properties = \$formAction[\x27properties\x27];
                if (\x27submit\x27 == \$properties[\x27type\x27] && in_array(\$objectId, \$submits)) {
                    \$key = array_search(\$objectId, \$submits);
                    unset(\$submits[\$key]);
                    \$session->set(\x27mautic.formactions.submits\x27, \$submits);
                }
            }

            \$dataArray = [
                \x27mauticContent\x27 => \x27formAction\x27,
                \x27success\x27       => 1,
                \x27route\x27         => false,
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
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
        return "@bundles/FormBundle/Controller/ActionController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/ActionController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/ActionController.php");
    }
}
