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

/* @bundles/ProjectBundle/Form/Type/ProjectAddEntityType.php */
class __TwigTemplate_78d9539e8f3f17c9e95f9f8785bf2833 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
final class ProjectAddEntityType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27entityType\x27,
            HiddenType::class,
            [
                \x27data\x27 => \$options[\x27entityType\x27],
            ]
        );

        \$builder->add(
            \x27projectId\x27,
            HiddenType::class,
            [
                \x27data\x27 => \$options[\x27projectId\x27],
            ]
        );

        \$builder->add(
            \x27entityIds\x27,
            ProjectListEntityType::class,
            [
                \x27label\x27            => \x27mautic.project.form.select_entities\x27,
                \x27required\x27         => true,
                \x27multiple\x27         => true,
                \x27entityType\x27       => \$options[\x27entityType\x27],
                \x27projectId\x27        => \$options[\x27projectId\x27],
            ]
        );

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27 => false,
                \x27save_text\x27  => \x27mautic.core.form.add\x27,
                \x27save_icon\x27  => \x27ri-add-line\x27,
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27entityType\x27 => \x27email\x27,
            \x27projectId\x27  => null,
        ]);

        \$resolver->setRequired([\x27entityType\x27, \x27projectId\x27]);
        \$resolver->setAllowedTypes(\x27entityType\x27, \x27string\x27);
        \$resolver->setAllowedTypes(\x27projectId\x27, [\x27int\x27, \x27string\x27]);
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
        return "@bundles/ProjectBundle/Form/Type/ProjectAddEntityType.php";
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
        return new Source("", "@bundles/ProjectBundle/Form/Type/ProjectAddEntityType.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Form/Type/ProjectAddEntityType.php");
    }
}
