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

/* @bundles/LeadBundle/Controller/BatchSegmentController.php */
class __TwigTemplate_34360084ce4488ad36858735ceff0161 extends Template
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

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Form\\Type\\BatchType;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Model\\SegmentActionModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class BatchSegmentController extends AbstractFormController
{
    public function __construct(
        private SegmentActionModel \$segmentActionModel,
        private ListModel \$segmentModel,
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

    /**
     * API for batch action.
     */
    public function setAction(Request \$request): JsonResponse
    {
        \$params     = \$request->query->all()[\x27lead_batch\x27] ?? \$request->request->all()[\x27lead_batch\x27] ?? [];
        \$contactIds = empty(\$params[\x27ids\x27]) ? [] : json_decode(\$params[\x27ids\x27]);

        if (\$contactIds && is_array(\$contactIds)) {
            \$segmentsToAdd    = \$params[\x27add\x27] ?? [];
            \$segmentsToRemove = \$params[\x27remove\x27] ?? [];

            if (\$segmentsToAdd) {
                \$this->segmentActionModel->addContacts(\$contactIds, \$segmentsToAdd);
            }

            if (\$segmentsToRemove) {
                \$this->segmentActionModel->removeContacts(\$contactIds, \$segmentsToRemove);
            }

            \$this->addFlashMessage(\x27mautic.lead.batch_leads_affected\x27, [
                \x27%count%\x27 => count(\$contactIds),
            ]);
        } else {
            \$this->addFlashMessage(\x27mautic.core.error.ids.missing\x27);
        }

        return new JsonResponse([
            \x27closeModal\x27 => true,
            \x27flashes\x27    => \$this->getFlashContent(),
        ]);
    }

    /**
     * View for batch action.
     */
    public function indexAction(): \\Symfony\\Component\\HttpFoundation\\Response
    {
        \$route = \$this->generateUrl(\x27mautic_segment_batch_contact_set\x27);
        \$lists = \$this->segmentModel->getUserLists();
        \$items = [];

        foreach (\$lists as \$list) {
            \$items[\$list[\x27name\x27].\x27 (\x27.\$list[\x27id\x27].\x27)\x27] = \$list[\x27id\x27];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(
                        BatchType::class,
                        [],
                        [
                            \x27items\x27  => \$items,
                            \x27action\x27 => \$route,
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27leadBatch\x27,
                    \x27route\x27         => \$route,
                ],
            ]
        );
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
        return "@bundles/LeadBundle/Controller/BatchSegmentController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/BatchSegmentController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/BatchSegmentController.php");
    }
}
