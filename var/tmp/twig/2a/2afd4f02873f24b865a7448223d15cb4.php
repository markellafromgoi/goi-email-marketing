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

/* @bundles/UserBundle/Form/Type/ContactType.php */
class __TwigTemplate_b13e75c7971376405aba475686d451f0 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Length;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<array<mixed>>
 */
class ContactType extends AbstractType
{
    /**
     * @param FormBuilderInterface<array<mixed>|null> \$builder
     * @param array<string, mixed>                    \$options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder
            ->add(
                \x27msg_subject\x27,
                TextType::class,
                [
                    \x27label\x27       => \x27mautic.email.subject\x27,
                    \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                    \x27constraints\x27 => [
                        new NotBlank([\x27message\x27 => \x27Subject should not be blank.\x27]),
                        new Length([\x27min\x27 => 3]),
                    ],
                ]
            )
            ->add(
                \x27msg_body\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.user.user.contact.message\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                        \x27rows\x27  => 10,
                    ],
                    \x27constraints\x27 => [
                        new NotBlank([\x27message\x27 => \x27Message should not be blank.\x27]),
                        new Length([\x27min\x27 => 5]),
                    ],
                ]
            )
            ->add(
                \x27entity\x27,
                HiddenType::class,
                [
                    \x27attr\x27 => [
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                ]
            )
            ->add(
                \x27id\x27,
                HiddenType::class,
                [
                    \x27attr\x27 => [
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                ]
            )
            ->add(
                \x27returnUrl\x27,
                HiddenType::class,
                [
                    \x27attr\x27 => [
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                ]
            )
            ->add(\x27buttons\x27, FormButtonsType::class, [
                \x27save_text\x27  => \x27mautic.user.user.contact.send\x27,
                \x27save_icon\x27  => \x27ri-send-plane-line\x27,
                \x27apply_text\x27 => false,
            ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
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
        return "@bundles/UserBundle/Form/Type/ContactType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/ContactType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/ContactType.php");
    }
}
