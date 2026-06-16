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

/* @bundles/CoreBundle/Form/Type/ThemeListType.php */
class __TwigTemplate_9232fd8c81df17b62d60c0e3feb84080 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class ThemeListType extends AbstractType
{
    public function __construct(
        private ThemeHelperInterface \$themeHelper,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27choices\x27           => function (Options \$options): array {
                    \$themes = \$this->themeHelper->getInstalledThemes(\$options[\x27feature\x27]);
                    if (\$options[\x27include_code_mode\x27]) {
                        \$themes[\x27mautic_code_mode\x27] = \x27Code Mode\x27;
                    }

                    return array_flip(\$themes);
                },
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.core.form.theme\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27       => false,
                \x27required\x27          => false,
                \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
                \x27feature\x27           => \x27all\x27,
                \x27include_code_mode\x27 => true,
            ]
        );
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
        return "@bundles/CoreBundle/Form/Type/ThemeListType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/ThemeListType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/ThemeListType.php");
    }
}
