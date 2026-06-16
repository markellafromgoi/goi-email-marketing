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

/* @bundles/PointBundle/Controller/TriggerEventController.php */
class __TwigTemplate_0f08b9a30cdddcecbc2dc7cb0f072a20 extends Template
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

namespace Mautic\\PointBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\PointBundle\\Entity\\TriggerEvent;
use Mautic\\PointBundle\\Form\\Type\\TriggerEventType;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class TriggerEventController extends CommonFormController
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
            \$triggerEvent = \$request->request->all()[\x27pointtriggerevent\x27] ?? [];
            \$eventType    = \$triggerEvent[\x27type\x27];
            \$triggerId    = \$triggerEvent[\x27triggerId\x27];
        } else {
            \$eventType = \$request->query->get(\x27type\x27);
            \$triggerId = \$request->query->get(\x27triggerId\x27);

            \$triggerEvent = [
                \x27type\x27      => \$eventType,
                \x27triggerId\x27 => \$triggerId,
            ];
        }

        // ajax only for form fields
        if (!\$eventType
            || !\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([
                \x27point:triggers:edit\x27,
                \x27point:triggers:create\x27,
            ], \x27MATCH_ONE\x27)
        ) {
            return \$this->modalAccessDenied();
        }

        // fire the builder event
        /** @var TriggerModel \$pointTriggerModel */
        \$pointTriggerModel = \$this->getModel(\x27point.trigger\x27);
        \\assert(\$pointTriggerModel instanceof TriggerModel);
        \$events = \$pointTriggerModel->getEvents();
        \$form   = \$this->formFactory->create(TriggerEventType::class, \$triggerEvent, [
            \x27action\x27   => \$this->generateUrl(\x27mautic_pointtriggerevent_action\x27, [\x27objectAction\x27 => \x27new\x27]),
            \x27settings\x27 => \$events[\$eventType],
        ]);
        \$form->get(\x27triggerId\x27)->setData(\$triggerId);
        \$triggerEvent[\x27settings\x27] = \$events[\$eventType];

        // Check for a submitted form and process it
        if (\x27POST\x27 == \$method) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$keyId = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));

                    // save the properties to session
                    \$actions            = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27);
                    \$formData           = \$form->getData();
                    \$triggerEvent       = array_merge(\$triggerEvent, \$formData);
                    \$triggerEvent[\x27id\x27] = \$keyId;
                    if (empty(\$triggerEvent[\x27name\x27])) {
                        // set it to the event default
                        \$triggerEvent[\x27name\x27] = \$this->translator->trans(\$triggerEvent[\x27settings\x27][\x27label\x27]);
                    }
                    \$actions[\$keyId] = \$triggerEvent;
                    \$session->set(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27, \$actions);
                }
            }
        }

        \$viewParams = [\x27type\x27 => \$eventType];
        if (\$cancelled || \$valid) {
            \$closeModal = true;
        } else {
            if (isset(\$triggerEvent[\x27settings\x27][\x27formTheme\x27])) {
                \$viewParams[\x27formTheme\x27] = \$triggerEvent[\x27settings\x27][\x27formTheme\x27];
            }

            \$closeModal                = false;
            \$viewParams[\x27form\x27]        = \$form->createView();
            \$header                    = \$triggerEvent[\x27settings\x27][\x27label\x27];
            \$viewParams[\x27eventHeader\x27] = \$this->translator->trans(\$header);
        }

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27pointTriggerEvent\x27,
            \x27success\x27       => \$success,
            \x27route\x27         => false,
        ];

        if (!empty(\$keyId)) {
            // prevent undefined errors
            \$entity       = new TriggerEvent();
            \$blank        = \$entity->convertToArray();
            \$triggerEvent = array_merge(\$blank, \$triggerEvent);

            \$template = (empty(\$triggerEvent[\x27settings\x27][\x27template\x27])) ? \x27@MauticPoint/Event/generic.html.twig\x27
                : \$triggerEvent[\x27settings\x27][\x27template\x27];

            \$passthroughVars[\x27eventId\x27]   = \$keyId;
            \$passthroughVars[\x27eventHtml\x27] = \$this->renderView(\$template, [
                \x27event\x27     => \$triggerEvent,
                \x27id\x27        => \$keyId,
                \x27sessionId\x27 => \$triggerId,
            ]);
        }

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->ajaxAction(\$request, [
            \x27contentTemplate\x27 => \x27@MauticPoint/Event/form.html.twig\x27,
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
        \$session      = \$request->getSession();
        \$method       = \$request->getMethod();
        \$triggerEvent = \$request->request->all()[\x27pointtriggerevent\x27] ?? [];
        \$triggerId    = \x27POST\x27 === \$method ? (\$triggerEvent[\x27triggerId\x27] ?? \x27\x27) : \$request->query->get(\x27triggerId\x27);
        \$events       = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27, []);
        \$success      = 0;
        \$valid        = \$cancelled = false;
        \$triggerEvent = array_key_exists(\$objectId, \$events) ? \$events[\$objectId] : null;

        if (null !== \$triggerEvent) {
            \$eventType         = \$triggerEvent[\x27type\x27];
            \$pointTriggerModel = \$this->getModel(\x27point.trigger\x27);
            \\assert(\$pointTriggerModel instanceof TriggerModel);
            \$events                   = \$pointTriggerModel->getEvents();
            \$triggerEvent[\x27settings\x27] = \$events[\$eventType];

            // ajax only for form fields
            if (!\$eventType
                || !\$request->isXmlHttpRequest()
                || !\$this->security->isGranted([
                    \x27point:triggers:edit\x27,
                    \x27point:triggers:create\x27,
                ], \x27MATCH_ONE\x27)
            ) {
                return \$this->modalAccessDenied();
            }

            \$form = \$this->formFactory->create(TriggerEventType::class, \$triggerEvent, [
                \x27action\x27   => \$this->generateUrl(\x27mautic_pointtriggerevent_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]),
                \x27settings\x27 => \$triggerEvent[\x27settings\x27],
            ]);
            \$form->get(\x27triggerId\x27)->setData(\$triggerId);
            // Check for a submitted form and process it
            if (\x27POST\x27 == \$method) {
                if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                    if (\$valid = \$this->isFormValid(\$form)) {
                        \$success = 1;

                        // form is valid so process the data

                        // save the properties to session
                        \$session  = \$request->getSession();
                        \$events   = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27);
                        /** @var array<mixed> \$formData */
                        \$formData = \$form->getData();
                        // overwrite with updated data
                        \$triggerEvent = array_merge(\$events[\$objectId], \$formData);
                        if (empty(\$triggerEvent[\x27name\x27])) {
                            // set it to the event default
                            \$triggerEvent[\x27name\x27] = \$this->translator->trans(\$triggerEvent[\x27settings\x27][\x27label\x27]);
                        }
                        \$events[\$objectId] = \$triggerEvent;
                        \$session->set(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27, \$events);

                        // generate HTML for the field
                        \$keyId = \$objectId;
                    }
                }
            }

            \$viewParams = [\x27type\x27 => \$eventType];
            if (\$cancelled || \$valid) {
                \$closeModal = true;
            } else {
                if (isset(\$triggerEvent[\x27settings\x27][\x27formTheme\x27])) {
                    \$viewParams[\x27formTheme\x27] = \$triggerEvent[\x27settings\x27][\x27formTheme\x27];
                }

                \$closeModal                = false;
                \$viewParams[\x27form\x27]        = \$form->createView();
                \$viewParams[\x27eventHeader\x27] = \$this->translator->trans(\$triggerEvent[\x27settings\x27][\x27label\x27]);
            }

            \$passthroughVars = [
                \x27mauticContent\x27 => \x27pointTriggerEvent\x27,
                \x27success\x27       => \$success,
                \x27route\x27         => false,
            ];

            if (!empty(\$keyId)) {
                \$passthroughVars[\x27eventId\x27] = \$keyId;

                // prevent undefined errors
                \$entity       = new TriggerEvent();
                \$blank        = \$entity->convertToArray();
                \$triggerEvent = array_merge(\$blank, \$triggerEvent);
                \$template     = (empty(\$triggerEvent[\x27settings\x27][\x27template\x27])) ? \x27@MauticPoint/Event/generic.html.twig\x27
                    : \$triggerEvent[\x27settings\x27][\x27template\x27];

                \$passthroughVars[\x27eventId\x27]   = \$keyId;
                \$passthroughVars[\x27eventHtml\x27] = \$this->renderView(\$template, [
                    \x27event\x27     => \$triggerEvent,
                    \x27id\x27        => \$keyId,
                    \x27sessionId\x27 => \$triggerId,
                ]);
            }

            if (\$closeModal) {
                // just close the modal
                \$passthroughVars[\x27closeModal\x27] = 1;

                return new JsonResponse(\$passthroughVars);
            }

            return \$this->ajaxAction(\$request, [
                \x27contentTemplate\x27 => \x27@MauticPoint/Event/form.html.twig\x27,
                \x27viewParameters\x27  => \$viewParams,
                \x27passthroughVars\x27 => \$passthroughVars,
            ]);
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
        \$session   = \$request->getSession();
        \$triggerId = \$request->get(\x27triggerId\x27);
        \$events    = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27, []);
        \$delete    = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.deleted\x27, []);

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([
                \x27point:triggers:edit\x27,
                \x27point:triggers:create\x27,
            ], \x27MATCH_ONE\x27)
        ) {
            return \$this->accessDenied();
        }

        \$triggerEvent = (array_key_exists(\$objectId, \$events)) ? \$events[\$objectId] : null;

        if (\x27POST\x27 == \$request->getMethod() && null !== \$triggerEvent) {
            // add the field to the delete list
            if (!in_array(\$objectId, \$delete)) {
                \$delete[] = \$objectId;
                \$session->set(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.deleted\x27, \$delete);
            }

            \$template = (empty(\$triggerEvent[\x27settings\x27][\x27template\x27])) ? \x27@MauticPoint/Event/generic.html.twig\x27
                : \$triggerEvent[\x27settings\x27][\x27template\x27];

            // prevent undefined errors
            \$entity       = new TriggerEvent();
            \$blank        = \$entity->convertToArray();
            \$triggerEvent = array_merge(\$blank, \$triggerEvent);

            \$dataArray = [
                \x27mauticContent\x27 => \x27pointTriggerEvent\x27,
                \x27success\x27       => 1,
                \x27target\x27        => \x27#triggerEvent\x27.\$objectId,
                \x27route\x27         => false,
                \x27eventId\x27       => \$objectId,
                \x27eventHtml\x27     => \$this->renderView(\$template, [
                    \x27event\x27     => \$triggerEvent,
                    \x27id\x27        => \$objectId,
                    \x27deleted\x27   => true,
                    \x27sessionId\x27 => \$triggerId,
                ]),
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    /**
     * Undeletes the entity.
     *
     * @param int \$objectId
     *
     * @return JsonResponse
     */
    public function undeleteAction(Request \$request, \$objectId)
    {
        \$session   = \$request->getSession();
        \$triggerId = \$request->get(\x27triggerId\x27);
        \$events    = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27, []);
        \$delete    = \$session->get(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.deleted\x27, []);

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted([
                \x27point:triggers:edit\x27,
                \x27point:triggers:create\x27,
            ], \x27MATCH_ONE\x27)
        ) {
            return \$this->accessDenied();
        }

        \$triggerEvent = (array_key_exists(\$objectId, \$events)) ? \$events[\$objectId] : null;

        if (\x27POST\x27 === \$request->getMethod() && null !== \$triggerEvent) {
            // add the field to the delete list
            if (in_array(\$objectId, \$delete)) {
                \$key = array_search(\$objectId, \$delete);
                unset(\$delete[\$key]);
                \$session->set(\x27mautic.point.\x27.\$triggerId.\x27.triggerevents.deleted\x27, \$delete);
            }

            \$template = (empty(\$triggerEvent[\x27settings\x27][\x27template\x27])) ? \x27@MauticPoint/Event/generic.html.twig\x27
                : \$triggerEvent[\x27settings\x27][\x27template\x27];

            // prevent undefined errors
            \$entity       = new TriggerEvent();
            \$blank        = \$entity->convertToArray();
            \$triggerEvent = array_merge(\$blank, \$triggerEvent);

            \$dataArray = [
                \x27mauticContent\x27 => \x27pointTriggerEvent\x27,
                \x27success\x27       => 1,
                \x27target\x27        => \x27#triggerEvent\x27.\$objectId,
                \x27route\x27         => false,
                \x27eventId\x27       => \$objectId,
                \x27eventHtml\x27     => \$this->renderView(\$template, [
                    \x27event\x27     => \$triggerEvent,
                    \x27id\x27        => \$objectId,
                    \x27deleted\x27   => false,
                    \x27triggerId\x27 => \$triggerId,
                ]),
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
        return "@bundles/PointBundle/Controller/TriggerEventController.php";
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
        return new Source("", "@bundles/PointBundle/Controller/TriggerEventController.php", "/var/www/html/mautic/app/bundles/PointBundle/Controller/TriggerEventController.php");
    }
}
