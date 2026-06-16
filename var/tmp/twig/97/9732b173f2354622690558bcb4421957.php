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

/* @bundles/UserBundle/Form/Type/RoleType.php */
class __TwigTemplate_10a54087acb3dba322161217843b394f extends Template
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

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\UserBundle\\Entity\\Role;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\Valid;

/**
 * @extends AbstractType<RoleType>
 */
class RoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27user.role\x27, \$options));

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.core.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(\x27isAdmin\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.user.role.form.isadmin\x27,
            \x27attr\x27  => [
                \x27onchange\x27 => \x27Mautic.togglePermissionVisibility();\x27,
                \x27tooltip\x27  => \x27mautic.user.role.form.isadmin.tooltip\x27,
            ],
        ]);

        // add a normal text field, but add your transformer to it
        \$hidden = (\$options[\x27data\x27]->isAdmin()) ? \x27 hide\x27 : \x27\x27;

        \$builder->add(
            \x27permissions\x27,
            PermissionsType::class,
            [
                \x27label\x27    => \x27mautic.user.role.permissions\x27,
                \x27mapped\x27   => false, // we\x27ll have to manually build the permissions for persisting
                \x27required\x27 => false,
                \x27attr\x27     => [
                    \x27class\x27 => \$hidden,
                ],
                \x27permissionsConfig\x27 => \$options[\x27permissionsConfig\x27],
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27        => Role::class,
            \x27constraints\x27       => [new Valid()],
            \x27permissionsConfig\x27 => [],
        ]);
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
        return "@bundles/UserBundle/Form/Type/RoleType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/RoleType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/RoleType.php");
    }
}
