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

/* @bundles/ProjectBundle/Controller/AjaxController.php */
class __TwigTemplate_7a9a1d42db5b2032db7c9ffa0634e9a9 extends Template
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

namespace Mautic\\ProjectBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Controller\\AjaxLookupControllerTrait;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Entity\\ProjectRepository;
use Mautic\\ProjectBundle\\Model\\ProjectModel;
use Mautic\\ProjectBundle\\Security\\Permissions\\ProjectPermissions;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

final class AjaxController extends CommonAjaxController
{
    use AjaxLookupControllerTrait;

    public function getLookupChoiceListAction(Request \$request, ProjectModel \$projectModel): JsonResponse
    {
        \$entityType  = \$request->query->get(\x27entityType\x27);
        \$projectId   = \$request->query->getInt(\x27projectId\x27, 0) ?: null;

        if (empty(\$entityType)) {
            return new JsonResponse([]);
        }

        \$searchKey   = \$request->query->get(\x27searchKey\x27, \x27\x27);
        \$searchValue = \$request->query->get(\$searchKey, \x27\x27);
        \$filter      = \$searchValue ?: \$request->query->get(\x27search\x27, \x27\x27);
        \$limit       = (int) \$request->query->get(\x27limit\x27, \x271000\x27);
        \$start       = (int) \$request->query->get(\x27start\x27, \x270\x27);

        \$results = \$projectModel->getLookupResults(\$entityType, \$filter, \$limit, \$start, [
            \x27projectId\x27 => \$projectId,
        ]);

        // Format results to match AjaxLookupControllerTrait structure
        \$dataArray = [];
        foreach (\$results as \$value => \$text) {
            \$dataArray[] = [
                \x27text\x27  => \$text,
                \x27value\x27 => \$value,
            ];
        }

        return new JsonResponse(\$dataArray);
    }

    public function addProjectsAction(Request \$request, ProjectModel \$projectModel, ProjectRepository \$projectRepository, CorePermissions \$corePermissions): JsonResponse
    {
        if (!\$corePermissions->isGranted(ProjectPermissions::CAN_ASSOCIATE)) {
            \$this->accessDenied();
        }

        \$existingProjectIds = json_decode(\$request->request->get(\x27existingProjectIds\x27), true);
        \$newProjectNames    = json_decode(\$request->request->get(\x27newProjectNames\x27), true);

        if (\$corePermissions->isGranted(ProjectPermissions::CAN_CREATE)) {
            foreach (\$newProjectNames as \$projectName) {
                \$project = new Project();
                \$project->setName(\$projectName);

                \$existingProjectIds[] = \$this->createProjectIfNotExists(trim(\$projectName), \$projectModel, \$projectRepository);
            }
        }

        // Get an updated list of projects
        \$allProjects    = \$projectRepository->getSimpleList(null, [], \x27name\x27);
        \$projectOptions = \x27\x27;

        foreach (\$allProjects as \$project) {
            \$value    = htmlspecialchars((string) \$project[\x27value\x27], ENT_QUOTES | ENT_SUBSTITUTE, \x27UTF-8\x27);
            \$label    = htmlspecialchars((string) \$project[\x27label\x27], ENT_QUOTES | ENT_SUBSTITUTE, \x27UTF-8\x27);
            \$selected = in_array(\$project[\x27value\x27], \$existingProjectIds) ? \x27 selected=\"selected\"\x27 : \x27\x27;
            \$projectOptions .= \"<option{\$selected} value=\\\"{\$value}\\\">{\$label}</option>\";
        }

        return \$this->sendJsonResponse([\x27projects\x27 => \$projectOptions]);
    }

    private function createProjectIfNotExists(string \$name, ProjectModel \$projectModel, ProjectRepository \$projectRepository): int
    {
        if (\$project = \$projectRepository->findOneBy([\x27name\x27 => \$name])) {
            return \$project->getId();
        }

        \$project = new Project();
        \$project->setName(\$name);
        \$projectModel->saveEntity(\$project);

        return \$project->getId();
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
        return "@bundles/ProjectBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/ProjectBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Controller/AjaxController.php");
    }
}
