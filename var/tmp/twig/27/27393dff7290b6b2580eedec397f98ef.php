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

/* @bundles/ProjectBundle/Form/Type/ProjectType.php */
class __TwigTemplate_9865a5dc10d948782c7eb1b44a5d83c9 extends Template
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

namespace Mautic\\ProjectBundle\\Form\\Type;

use Doctrine\\ORM\\EntityRepository;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Security\\Permissions\\ProjectPermissions;
use Symfony\\Bridge\\Doctrine\\Form\\Type\\EntityType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class ProjectType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
        private CorePermissions \$corePermissions,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$attr = [\x27data-placeholder\x27 => \$this->translator->trans(\x27mautic.project.mautic.project.select\x27)];

        if (\$this->corePermissions->isGranted(ProjectPermissions::CAN_CREATE)) {
            \$attr[\x27data-placeholder\x27]     = \$this->translator->trans(\x27mautic.project.select_or_create\x27);
            \$attr[\x27data-action\x27]          = \x27createProject\x27;
            \$attr[\x27data-no-results-text\x27] = \$this->translator->trans(\x27mautic.project.enter_to_create\x27);
            \$attr[\x27data-allow-add\x27]       = \x27true\x27;
        }

        \$resolver->setDefaults(
            [
                \x27label\x27                => \x27project.menu.index\x27,
                \x27class\x27                => Project::class,
                \x27query_builder\x27        => fn (EntityRepository \$er) => \$er->createQueryBuilder(\x27p\x27)->orderBy(\x27p.name\x27, \x27ASC\x27),
                \x27choice_label\x27         => \x27name\x27,
                \x27multiple\x27             => true,
                \x27required\x27             => false,
                \x27disabled\x27             => !\$this->corePermissions->isGranted(ProjectPermissions::CAN_ASSOCIATE),
                \x27by_reference\x27         => false,
                \x27attr\x27                 => \$attr,
            ]
        );
    }

    public function getParent(): string
    {
        return EntityType::class;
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
        return "@bundles/ProjectBundle/Form/Type/ProjectType.php";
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
        return new Source("", "@bundles/ProjectBundle/Form/Type/ProjectType.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Form/Type/ProjectType.php");
    }
}
