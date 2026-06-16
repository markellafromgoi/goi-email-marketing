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

/* @bundles/UserBundle/Form/Type/RoleListType.php */
class __TwigTemplate_48d8a8cb3d5c6765b8a05acc42569ef3 extends Template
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

namespace Mautic\\UserBundle\\Form\\Type;

use Mautic\\UserBundle\\Model\\RoleModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class RoleListType extends AbstractType
{
    public function __construct(
        private RoleModel \$roleModel,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27choices\x27           => \$this->getRoleChoices(),
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27required\x27          => false,
                \x27placeholder\x27       => \x27mautic.core.form.chooseone\x27,
            ]
        );
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
    }

    private function getRoleChoices(): array
    {
        \$choices = [];
        \$roles   = \$this->roleModel->getRepository()->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27r.isPublished\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                        ],
                    ],
                ],
            ]
        );

        foreach (\$roles as \$result) {
            \$role                          = is_array(\$result) ? \$result[0] : \$result;
            \$choices[\$role->getName(true)] = \$role->getId();
        }

        // sort by name
        ksort(\$choices);

        return \$choices;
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
        return "@bundles/UserBundle/Form/Type/RoleListType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/RoleListType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/RoleListType.php");
    }
}
