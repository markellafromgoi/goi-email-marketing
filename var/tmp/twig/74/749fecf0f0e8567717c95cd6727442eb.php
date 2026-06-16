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

/* @bundles/EmailBundle/Controller/BatchEmailController.php */
class __TwigTemplate_a3685de11f70df1189f8323adc50c6d2 extends Template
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

namespace Mautic\\EmailBundle\\Controller;

use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Form\\Type\\BatchCategoryType;
use Mautic\\EmailBundle\\Model\\EmailActionModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class BatchEmailController extends AbstractFormController
{
    /**
     * Adds or removes categories to multiple emails defined by email ID.
     */
    public function execAction(Request \$request, EmailActionModel \$actionModel, CategoryModel \$categoryModel): JsonResponse
    {
        \$params = \$request->get(\x27email_batch\x27);
        \$ids    = empty(\$params[\x27ids\x27]) ? [] : json_decode(\$params[\x27ids\x27]);

        if (\$ids && is_array(\$ids)) {
            \$newCategoryId = \$params[\x27newCategory\x27];

            \$newCategory = \$categoryModel->getEntity(\$newCategoryId);
            \$affected    = \$actionModel->setCategory(\$ids, \$newCategory);

            \$this->addFlashMessage(\x27mautic.email.batch_emails_affected\x27, [
                \x27%count%\x27 => count(\$affected),
            ]);
        } else {
            \$this->addFlashMessage(\x27mautic.core.error.ids.missing\x27);
        }

        return new JsonResponse([
            \x27closeModal\x27  => true,
            \x27flashes\x27     => \$this->getFlashContent(),
            \x27affected\x27    => !empty(\$affected) ? array_map(fn (Email \$affected) => \$affected->getId(), \$affected) : [],
            \x27newCategory\x27 => [
                \x27name\x27  => !empty(\$newCategory) ? \$newCategory->getTitle() : null,
                \x27color\x27 => !empty(\$newCategory) ? \$newCategory->getColor() : null,
            ],
            \x27callback\x27 => \x27emailBatchSubmitCallback\x27,
        ]);
    }

    /**
     * View the modal form for adding contacts into categories in batches.
     */
    public function indexAction(): Response
    {
        \$route = \$this->generateUrl(\x27mautic_email_batch_categories_set\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(
                        BatchCategoryType::class,
                        [],
                        [
                            \x27action\x27 => \$route,
                            \x27attr\x27   => [
                                \x27data-submit-callback\x27 => \x27emailBatchSubmit\x27,
                            ],
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27 => \x27emailBatch\x27,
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
        return "@bundles/EmailBundle/Controller/BatchEmailController.php";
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
        return new Source("", "@bundles/EmailBundle/Controller/BatchEmailController.php", "/var/www/html/mautic/app/bundles/EmailBundle/Controller/BatchEmailController.php");
    }
}
