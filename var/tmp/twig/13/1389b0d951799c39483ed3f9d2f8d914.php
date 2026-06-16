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

/* @bundles/LeadBundle/Controller/NoteController.php */
class __TwigTemplate_f56822e27e0a0d5236b8f1f9ea769bc0 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\LeadBundle\\Entity\\LeadNote;
use Mautic\\LeadBundle\\Model\\NoteModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class NoteController extends FormController
{
    use LeadAccessTrait;

    /**
     * Generate\x27s default list view.
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, \$leadId = 0, \$page = 1)
    {
        if (empty(\$leadId)) {
            return \$this->accessDenied();
        }

        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        \$this->setListFilters();

        \$session = \$request->getSession();

        // set limits
        \$limit = \$session->get(
            \x27mautic.lead.\x27.\$lead->getId().\x27.note.limit\x27,
            \$this->coreParametersHelper->get(\x27default_pagelimit\x27)
        );
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.note.filter\x27, \x27\x27));
        \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.note.filter\x27, \$search);

        // do some default filtering
        \$orderBy    = \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.note.orderby\x27, \x27n.dateTime\x27);
        \$orderByDir = \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.note.orderbydir\x27, \x27DESC\x27);

        \$model = \$this->getModel(\x27lead.note\x27);
        \$force = [
            [
                \x27column\x27 => \x27n.lead\x27,
                \x27expr\x27   => \x27eq\x27,
                \x27value\x27  => \$lead,
            ],
        ];

        \$tmpl     = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$noteType = InputHelper::clean(\$request->request->all()[\x27noteTypes\x27] ?? []);
        if (empty(\$noteType) && \x27index\x27 === \$tmpl) {
            \$noteType = \$session->get(\x27mautic.lead.\x27.\$lead->getId().\x27.notetype.filter\x27, []);
        }
        \$session->set(\x27mautic.lead.\x27.\$lead->getId().\x27.notetype.filter\x27, \$noteType);

        \$noteTypes = [
            \x27general\x27 => \x27mautic.lead.note.type.general\x27,
            \x27email\x27   => \x27mautic.lead.note.type.email\x27,
            \x27call\x27    => \x27mautic.lead.note.type.call\x27,
            \x27meeting\x27 => \x27mautic.lead.note.type.meeting\x27,
        ];

        if (!empty(\$noteType)) {
            \$force[] = [
                \x27column\x27 => \x27n.type\x27,
                \x27expr\x27   => \x27in\x27,
                \x27value\x27  => \$noteType,
            ];
        }

        \$items = \$model->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27  => \$force,
                    \x27string\x27 => \$search,
                ],
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
            ]
        );

        \$security = \$this->security;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27notes\x27       => \$items,
                    \x27lead\x27        => \$lead,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27search\x27      => \$search,
                    \x27noteType\x27    => \$noteType,
                    \x27noteTypes\x27   => \$noteTypes,
                    \x27tmpl\x27        => \$tmpl,
                    \x27permissions\x27 => [
                        \x27edit\x27   => \$security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser()),
                        \x27delete\x27 => \$security->hasEntityAccess(\x27lead:leads:deleteown\x27, \x27lead:leads:deleteown\x27, \$lead->getPermissionUser()),
                    ],
                ],
                \x27passthroughVars\x27 => [
                    \x27route\x27         => false,
                    \x27mauticContent\x27 => \x27leadNote\x27,
                    \x27noteCount\x27     => count(\$items),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Note/list.html.twig\x27,
            ]
        );
    }

    /**
     * Generate\x27s new note and processes post data.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, \$leadId)
    {
        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        // retrieve the entity
        \$note = new LeadNote();
        \$note->setLead(\$lead);

        \$model = \$this->getModel(\x27lead.note\x27);
        \\assert(\$model instanceof NoteModel);
        \$action = \$this->generateUrl(
            \x27mautic_contactnote_action\x27,
            [
                \x27objectAction\x27 => \x27new\x27,
                \x27leadId\x27       => \$leadId,
            ]
        );
        // get the user form factory
        \$form       = \$model->createForm(\$note, \$this->formFactory, \$action);
        \$closeModal = false;
        \$valid      = false;
        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$request->getMethod()) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$closeModal = true;

                    // form is valid so process the data
                    \$model->saveEntity(\$note);
                }
            } else {
                \$closeModal = true;
            }
        }

        \$security    = \$this->security;
        \$permissions = [
            \x27edit\x27   => \$security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser()),
            \x27delete\x27 => \$security->hasEntityAccess(\x27lead:leads:deleteown\x27, \x27lead:leads:deleteown\x27, \$lead->getPermissionUser()),
        ];

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars = [
                \x27closeModal\x27    => 1,
                \x27mauticContent\x27 => \x27leadNote\x27,
            ];

            if (\$valid && !\$cancelled) {
                \$passthroughVars[\x27upNoteCount\x27] = 1;
                \$passthroughVars[\x27noteHtml\x27]    = \$this->renderView(
                    \x27@MauticLead/Note/note.html.twig\x27,
                    [
                        \x27note\x27        => \$note,
                        \x27lead\x27        => \$lead,
                        \x27permissions\x27 => \$permissions,
                    ]
                );
                \$passthroughVars[\x27noteId\x27] = \$note->getId();

                \$this->addFlashMessage(\x27mautic.lead.note.created\x27);
            }

            \$passthroughVars[\x27flashes\x27] = \$this->getFlashContent();

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27        => \$form->createView(),
                    \x27lead\x27        => \$lead,
                    \x27permissions\x27 => \$permissions,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Note/form.html.twig\x27,
            ]
        );
    }

    /**
     * Generate\x27s edit form and processes post data.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, \$leadId, \$objectId)
    {
        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        \$model = \$this->getModel(\x27lead.note\x27);
        \\assert(\$model instanceof NoteModel);
        \$note       = \$model->getEntity(\$objectId);
        \$closeModal = false;
        \$valid      = false;

        if (null === \$note || !\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
            return \$this->accessDenied();
        }

        \$action = \$this->generateUrl(
            \x27mautic_contactnote_action\x27,
            [
                \x27objectAction\x27 => \x27edit\x27,
                \x27objectId\x27     => \$objectId,
                \x27leadId\x27       => \$leadId,
            ]
        );
        \$form = \$model->createForm(\$note, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$request->getMethod()) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$model->saveEntity(\$note);
                    \$closeModal = true;
                }
            } else {
                \$closeModal = true;
            }
        }

        \$security    = \$this->security;
        \$permissions = [
            \x27edit\x27   => \$security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser()),
            \x27delete\x27 => \$security->hasEntityAccess(\x27lead:leads:deleteown\x27, \x27lead:leads:deleteown\x27, \$lead->getPermissionUser()),
        ];

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            if (\$valid && !\$cancelled) {
                \$passthroughVars[\x27noteHtml\x27] = \$this->renderView(
                    \x27@MauticLead/Note/note.html.twig\x27,
                    [
                        \x27note\x27        => \$note,
                        \x27lead\x27        => \$lead,
                        \x27permissions\x27 => \$permissions,
                    ]
                );
                \$passthroughVars[\x27noteId\x27] = \$note->getId();
            }

            \$passthroughVars[\x27mauticContent\x27] = \x27leadNote\x27;

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27        => \$form->createView(),
                    \x27lead\x27        => \$lead,
                    \x27permissions\x27 => \$permissions,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Note/form.html.twig\x27,
            ]
        );
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$leadId, \$objectId)
    {
        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }
        \$model = \$this->getModel(\x27lead.note\x27);
        \\assert(\$model instanceof NoteModel);
        \$note = \$model->getEntity(\$objectId);

        if (null === \$note) {
            return \$this->notFound();
        }

        if (
            !\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())
            || \$model->isLocked(\$note)
        ) {
            return \$this->accessDenied();
        }

        \$model->deleteEntity(\$note);

        return new JsonResponse(
            [
                \x27deleteId\x27      => \$objectId,
                \x27mauticContent\x27 => \x27leadNote\x27,
                \x27downNoteCount\x27 => 1,
            ]
        );
    }

    /**
     * Executes an action defined in route.
     *
     * @param int \$objectId
     * @param int \$leadId
     *
     * @return Response
     */
    public function executeNoteAction(Request \$request, \$objectAction, \$objectId = 0, \$leadId = 0)
    {
        if (method_exists(\$this, \"{\$objectAction}Action\")) {
            return \$this->{\"{\$objectAction}Action\"}(\$request, \$leadId, \$objectId);
        }

        return \$this->accessDenied();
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
        return "@bundles/LeadBundle/Controller/NoteController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/NoteController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/NoteController.php");
    }
}
