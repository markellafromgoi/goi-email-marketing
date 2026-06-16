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

/* @bundles/ProjectBundle/Model/ProjectModel.php */
class __TwigTemplate_47e6c4462395aa9d0fa9ad315b417ee6 extends Template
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

namespace Mautic\\ProjectBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Entity\\ProjectRepository;
use Mautic\\ProjectBundle\\Service\\ProjectEntityLoaderService;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

final class ProjectModel extends FormModel implements AjaxLookupModelInterface
{
    public function __construct(
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$logger,
        CoreParametersHelper \$coreParametersHelper,
        private ProjectEntityLoaderService \$entityLoaderService,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$logger, \$coreParametersHelper);
    }

    public function getRepository(): ProjectRepository
    {
        \$repository = \$this->em->getRepository(Project::class);
        \\assert(\$repository instanceof ProjectRepository);

        return \$repository;
    }

    /**
     * {@inheritDoc}
     *
     * @param string               \$type
     * @param string               \$filter
     * @param int                  \$limit
     * @param int                  \$start
     * @param array<string, mixed> \$options
     *
     * @return array<int|string, string>
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, array \$options = []): array
    {
        // Convert filter to string if it\x27s an array (happens when \$data is replaced with actual data)
        if (is_array(\$filter)) {
            \$filter = implode(\x27|\x27, \$filter);
        }

        // Extract projectId from options if provided
        \$projectId = \$options[\x27projectId\x27] ?? null;

        // Results are already in the correct format (id => name)
        return \$this->entityLoaderService->getLookupResults(\$type, (string) \$filter, (int) \$limit, (int) \$start, \$projectId);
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
        return "@bundles/ProjectBundle/Model/ProjectModel.php";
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
        return new Source("", "@bundles/ProjectBundle/Model/ProjectModel.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Model/ProjectModel.php");
    }
}
