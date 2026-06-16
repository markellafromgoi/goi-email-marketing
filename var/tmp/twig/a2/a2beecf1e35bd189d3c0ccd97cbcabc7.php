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

/* @bundles/CategoryBundle/Controller/BatchContactController.php */
class __TwigTemplate_45aff271334e0a03aab3ade8a0df2ec7 extends Template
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

namespace Mautic\\CategoryBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CategoryBundle\\Model\\ContactActionModel;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Form\\Type\\BatchType;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class BatchContactController extends AbstractFormController
{
    public function __construct(
        private ContactActionModel \$actionModel,
        private CategoryModel \$categoryModel,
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
     * Adds or removes categories to multiple contacts defined by contact ID.
     */
    public function execAction(Request \$request): JsonResponse
    {
        \$params = \$request->get(\x27lead_batch\x27);
        \$ids    = empty(\$params[\x27ids\x27]) ? [] : json_decode(\$params[\x27ids\x27]);

        if (\$ids && is_array(\$ids)) {
            \$categoriesToAdd    = \$params[\x27add\x27] ?? [];
            \$categoriesToRemove = \$params[\x27remove\x27] ?? [];
            \$contactIds         = json_decode(\$params[\x27ids\x27]);

            \$this->actionModel->addContactsToCategories(\$contactIds, \$categoriesToAdd);
            \$this->actionModel->removeContactsFromCategories(\$contactIds, \$categoriesToRemove);

            \$this->addFlashMessage(\x27mautic.lead.batch_leads_affected\x27, [
                \x27%count%\x27     => count(\$ids),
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
     * View the modal form for adding contacts into categories in batches.
     */
    public function indexAction(): \\Symfony\\Component\\HttpFoundation\\Response
    {
        \$route = \$this->generateUrl(\x27mautic_category_batch_contact_set\x27);
        \$rows  = \$this->categoryModel->getLookupResults(\x27global\x27, \x27\x27, 300);
        \$items = [];

        foreach (\$rows as \$category) {
            \$items[\$category[\x27title\x27].\x27 (\x27.\$category[\x27id\x27].\x27)\x27] = \$category[\x27id\x27];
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
        return "@bundles/CategoryBundle/Controller/BatchContactController.php";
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
        return new Source("", "@bundles/CategoryBundle/Controller/BatchContactController.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Controller/BatchContactController.php");
    }
}
