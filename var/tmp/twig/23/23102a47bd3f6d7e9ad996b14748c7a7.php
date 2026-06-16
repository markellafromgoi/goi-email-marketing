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

/* @bundles/LeadBundle/Form/Type/LeadListType.php */
class __TwigTemplate_af33eb03f93e0f8b38163c62cc074f17 extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class LeadListType extends AbstractType
{
    public function __construct(
        private ListModel \$segmentModel,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27choices\x27 => function (Options \$options): array {
                \$lists = (empty(\$options[\x27global_only\x27])) ? \$this->segmentModel->getUserLists() : \$this->segmentModel->getGlobalLists();
                \$lists = (empty(\$options[\x27preference_center_only\x27])) ? \$lists : \$this->segmentModel->getPreferenceCenterLists();

                \$choices = [];
                foreach (\$lists as \$l) {
                    if (empty(\$options[\x27preference_center_only\x27])) {
                        \$choices[\$l[\x27name\x27].\x27 (\x27.\$l[\x27id\x27].\x27)\x27] = \$l[\x27id\x27];
                    } else {
                        \$choices[empty(\$l[\x27publicName\x27]) ? \$l[\x27name\x27].\x27 (\x27.\$l[\x27id\x27].\x27)\x27 : \$l[\x27publicName\x27].\x27 (\x27.\$l[\x27id\x27].\x27)\x27] = \$l[\x27id\x27];
                    }
                }

                return \$choices;
            },
            \x27global_only\x27            => false,
            \x27preference_center_only\x27 => false,
            \x27required\x27               => false,
        ]);
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return \x27leadlist_choices\x27;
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
        return "@bundles/LeadBundle/Form/Type/LeadListType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/LeadListType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/LeadListType.php");
    }
}
