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

/* @bundles/EmailBundle/Form/Type/ExampleSendType.php */
class __TwigTemplate_c4fc1788c908caefc7344b34e535e978 extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\LookupType;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\EmailType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class ExampleSendType extends AbstractType
{
    public function __construct(private TranslatorInterface \$translator, private CorePermissions \$security, private UserHelper \$userHelper)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27emails\x27,
            SortableListType::class,
            [
                \x27entry_type\x27       => EmailType::class,
                \x27label\x27            => \x27mautic.email.example_recipients\x27,
                \x27add_value_button\x27 => \x27mautic.email.add_recipient\x27,
                \x27option_notblank\x27  => false,
            ]
        );

        if (\$this->security->isAdmin()
            || \$this->security->hasEntityAccess(
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \$this->userHelper->getUser()->getId()
            )) {
            \$builder->add(
                \x27contact\x27,
                LookupType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-callback\x27        => \x27activateExampleContactLookupField\x27,
                        \x27data-toggle\x27          => \x27field-lookup\x27,
                        \x27data-lookup-callback\x27 => \x27updateExampleContactLookupListFilter\x27,
                        \x27data-chosen-lookup\x27   => \x27lead:contactList\x27,
                        \x27placeholder\x27          => \$this->translator->trans(
                            \x27mautic.lead.list.form.startTyping\x27
                        ),
                        \x27data-no-record-message\x27 => \$this->translator->trans(
                            \x27mautic.core.form.nomatches\x27
                        ),
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27contact_id\x27,
                HiddenType::class
            );
        }

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27 => false,
                \x27save_text\x27  => \x27mautic.email.send\x27,
                \x27save_icon\x27  => \x27ri-send-plane-line\x27,
            ]
        );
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
        return "@bundles/EmailBundle/Form/Type/ExampleSendType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/ExampleSendType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/ExampleSendType.php");
    }
}
