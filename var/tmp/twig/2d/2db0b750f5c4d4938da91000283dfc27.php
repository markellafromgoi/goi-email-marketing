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

/* @bundles/UserBundle/Form/Type/PasswordResetConfirmType.php */
class __TwigTemplate_54516c5fe04eee8992e757d57863c7f9 extends Template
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
use Mautic\\UserBundle\\Form\\Validator\\Constraints\\NotWeak;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\RepeatedType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints as Assert;

/**
 * @extends AbstractType<array<mixed>>
 */
class PasswordResetConfirmType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([]));

        \$builder->add(
            \x27identifier\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.user.auth.form.loginusername\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27sr-only\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27preaddon\x27    => \x27ri-user-6-fill\x27,
                    \x27placeholder\x27 => \x27mautic.user.auth.form.loginusername\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new Assert\\NotBlank([\x27message\x27 => \x27mautic.user.user.passwordreset.notblank\x27]),
                ],
            ]
        );

        \$builder->add(
            \x27plainPassword\x27,
            RepeatedType::class,
            [
                \x27first_name\x27    => \x27password\x27,
                \x27first_options\x27 => [
                    \x27label\x27      => \x27mautic.core.password\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27placeholder\x27  => \x27mautic.user.user.passwordreset.password.placeholder\x27,
                        \x27tooltip\x27      => \x27mautic.user.user.form.help.passwordrequirements\x27,
                        \x27preaddon\x27     => \x27ri-lock-fill\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27required\x27       => true,
                    \x27error_bubbling\x27 => false,
                    \x27constraints\x27    => [
                        new Assert\\NotBlank([\x27message\x27 => \x27mautic.user.user.passwordreset.notblank\x27]),
                        new Assert\\Length([
                            \x27min\x27        => 6,
                            \x27minMessage\x27 => \x27mautic.user.user.password.minlength\x27,
                        ]),
                        new NotWeak([
                            \x27message\x27 => \x27mautic.user.user.password.weak\x27,
                        ]),
                    ],
                ],
                \x27second_name\x27    => \x27confirm\x27,
                \x27second_options\x27 => [
                    \x27label\x27      => \x27mautic.user.user.form.passwordconfirm\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27placeholder\x27  => \x27mautic.user.user.passwordreset.confirm.placeholder\x27,
                        \x27tooltip\x27      => \x27mautic.user.user.form.help.passwordrequirements\x27,
                        \x27preaddon\x27     => \x27ri-lock-fill\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27required\x27       => true,
                    \x27error_bubbling\x27 => false,
                    \x27constraints\x27    => [
                        new Assert\\NotBlank([\x27message\x27 => \x27mautic.user.user.passwordreset.notblank\x27]),
                    ],
                ],
                \x27type\x27            => PasswordType::class,
                \x27invalid_message\x27 => \x27mautic.user.user.password.mismatch\x27,
                \x27required\x27        => true,
                \x27error_bubbling\x27  => false,
            ]
        );

        \$builder->add(
            \x27submit\x27,
            SubmitType::class,
            [
                \x27attr\x27 => [
                    \x27class\x27 => \x27btn btn-lg btn-primary btn-block\x27,
                ],
                \x27label\x27 => \x27mautic.user.user.passwordreset.reset\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27passwordresetconfirm\x27;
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
        return "@bundles/UserBundle/Form/Type/PasswordResetConfirmType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/PasswordResetConfirmType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/PasswordResetConfirmType.php");
    }
}
