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

/* @bundles/InstallBundle/Configurator/Form/UserStepType.php */
class __TwigTemplate_222c39ffb01f170307079095e3c1a8d8 extends Template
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

namespace Mautic\\InstallBundle\\Configurator\\Form;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\UserBundle\\Form\\Validator\\Constraints\\NotWeak;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\EmailType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Validator\\Constraints as Assert;

/**
 * @extends AbstractType<mixed>
 */
class UserStepType extends AbstractType
{
    public function __construct(
        private RequestStack \$requestStack,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$storedData = \$this->requestStack->getSession()->get(\x27mautic.installer.user\x27, new \\stdClass());

        \$builder->add(
            \x27firstname\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.core.firstname\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => true,
                \x27data\x27        => (!empty(\$storedData->firstname)) ? \$storedData->firstname : \x27\x27,
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27lastname\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.core.lastname\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => true,
                \x27data\x27        => (!empty(\$storedData->lastname)) ? \$storedData->lastname : \x27\x27,
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27email\x27,
            EmailType::class,
            [
                \x27label\x27      => \x27mautic.install.form.user.email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                ],
                \x27required\x27    => true,
                \x27data\x27        => (!empty(\$storedData->email)) ? \$storedData->email : \x27\x27,
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                    new Assert\\Email(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27username\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.install.form.user.username\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27    => true,
                \x27data\x27        => (!empty(\$storedData->username)) ? \$storedData->username : \x27\x27,
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27password\x27,
            PasswordType::class,
            [
                \x27label\x27      => \x27mautic.install.form.user.password\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.user.user.form.help.passwordrequirements\x27,
                    \x27preaddon\x27 => \x27ri-lock-fill\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new Assert\\NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                    new Assert\\Length(
                        [
                            \x27min\x27        => 6,
                            \x27minMessage\x27 => \x27mautic.install.password.minlength\x27,
                        ]
                    ),
                    new NotWeak([
                        \x27message\x27 => \x27mautic.user.user.password.weak\x27,
                    ]),
                ],
            ]
        );

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27pre_extra_buttons\x27 => [
                    [
                        \x27name\x27  => \x27next\x27,
                        \x27label\x27 => \x27mautic.install.next.step\x27,
                        \x27type\x27  => \x27submit\x27,
                        \x27attr\x27  => [
                            \x27class\x27   => \x27btn btn-success pull-right btn-next\x27,
                            \x27icon\x27    => \x27ri-arrow-right-circle-line\x27,
                            \x27onclick\x27 => \x27MauticInstaller.showWaitMessage(event);\x27,
                        ],
                    ],
                ],
                \x27apply_text\x27  => \x27\x27,
                \x27save_text\x27   => \x27\x27,
                \x27cancel_text\x27 => \x27\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27install_user_step\x27;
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
        return "@bundles/InstallBundle/Configurator/Form/UserStepType.php";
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
        return new Source("", "@bundles/InstallBundle/Configurator/Form/UserStepType.php", "/var/www/html/mautic/app/bundles/InstallBundle/Configurator/Form/UserStepType.php");
    }
}
