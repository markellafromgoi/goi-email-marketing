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

/* @bundles/PageBundle/Form/Type/PageListType.php */
class __TwigTemplate_416c57e3997e776b797c56da4bbe43ba extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class PageListType extends AbstractType
{
    /**
     * @var bool
     */
    private \$canViewOther = false;

    public function __construct(
        private PageModel \$model,
        CorePermissions \$corePermissions,
    ) {
        \$this->canViewOther = \$corePermissions->isGranted(\x27page:pages:viewother\x27);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$model        = \$this->model;
        \$canViewOther = \$this->canViewOther;

        \$resolver->setDefaults(
            [
                \x27choices\x27 => function (Options \$options) use (\$model, \$canViewOther): array {
                    \$choices       = [];
                    \$publishedOnly = \$options[\x27published_only\x27] ?? false;
                    \$pages         = \$model->getRepository()->getPageList(\x27\x27, 0, 0, \$canViewOther, \$options[\x27top_level\x27], \$options[\x27ignore_ids\x27], [], \$publishedOnly);
                    foreach (\$pages as \$page) {
                        \$choices[\$page[\x27language\x27]][\"{\$page[\x27title\x27]} ({\$page[\x27id\x27]})\"] = \$page[\x27id\x27];
                    }

                    // sort by language
                    ksort(\$choices);

                    foreach (\$choices as &\$pages) {
                        ksort(\$pages);
                    }

                    return \$choices;
                },
                \x27placeholder\x27       => false,
                \x27expanded\x27          => false,
                \x27multiple\x27          => true,
                \x27required\x27          => false,
                \x27top_level\x27         => \x27variant\x27,
                \x27ignore_ids\x27        => [],
            ]
        );

        \$resolver->setDefined([\x27top_level\x27, \x27ignore_ids\x27, \x27published_only\x27]);
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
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
        return "@bundles/PageBundle/Form/Type/PageListType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/PageListType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/PageListType.php");
    }
}
