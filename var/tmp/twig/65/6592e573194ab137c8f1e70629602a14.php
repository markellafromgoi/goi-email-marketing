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

/* @bundles/UserBundle/Form/Type/PasswordResetType.php */
class __TwigTemplate_b19794b8f6c5f4b01878770eb83b55e4 extends Template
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
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints as Assert;

/**
 * @extends AbstractType<array<mixed>>
 */
class PasswordResetType extends AbstractType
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
                \x27constraints\x27 => [
                    new Assert\\NotBlank([\x27message\x27 => \x27mautic.user.user.passwordreset.notblank\x27]),
                ],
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
        return \x27passwordreset\x27;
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
        return "@bundles/UserBundle/Form/Type/PasswordResetType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/PasswordResetType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/PasswordResetType.php");
    }
}
