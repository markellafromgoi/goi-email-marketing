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

/* @bundles/LeadBundle/Form/Type/EmailType.php */
class __TwigTemplate_6846436f54f7ebcd94d8673e5c2e7787 extends Template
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

use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\EmailBundle\\Form\\Type\\EmailListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\Email;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;

/**
 * @extends AbstractType<mixed>
 */
class EmailType extends AbstractType
{
    public const REPLY_TO_ADDRESS = \x27replyToAddress\x27;

    public function __construct(
        private UserHelper \$userHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27body\x27 => \x27raw\x27]));

        \$builder->add(
            \x27subject\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.email.subject\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27constraints\x27 => [
                    new NotBlank(message: \x27mautic.core.subject.required\x27),
                ],
            ]
        );

        \$user = \$this->userHelper->getUser();

        \$default = (empty(\$options[\x27data\x27][\x27fromname\x27])) ? \$user->getFirstName().\x27 \x27.\$user->getLastName() : \$options[\x27data\x27][\x27fromname\x27];
        \$builder->add(
            \x27fromname\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.email.from_name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-user-6-fill\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => \$default,
            ]
        );

        \$default = (empty(\$options[\x27data\x27][\x27from\x27])) ? \$user->getEmail() : \$options[\x27data\x27][\x27from\x27];
        \$builder->add(
            \x27from\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.lead.email.from_email\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                ],
                \x27required\x27    => false,
                \x27data\x27        => \$default,
                \x27constraints\x27 => [
                    new NotBlank(message: \x27mautic.core.email.required\x27),
                    new Email(message: \x27mautic.core.email.required\x27),
                ],
            ]
        );

        \$builder->add(
            self::REPLY_TO_ADDRESS,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.reply_to_email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                    \x27tooltip\x27  => \x27mautic.email.reply_to_email.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27body\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.form.body\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27                => \x27form-control editor editor-basic-fullpage editor-builder-tokens editor-email\x27,
                    \x27data-token-callback\x27  => \x27email:getBuilderTokens\x27,
                    \x27data-token-activator\x27 => \x27{\x27,
                    \x27allow-full-html\x27      => true,
                ],
                \x27constraints\x27 => [
                    new Callback(callback: function (\$value, ExecutionContextInterface \$context) {
                        if (\x27\x27 === trim(strip_tags(\$value))) {
                            \$context->buildViolation(\x27mautic.lead.email.body.required\x27)->addViolation();
                        }
                    }),
                ],
            ]
        );

        \$builder->add(\x27list\x27, HiddenType::class);

        \$builder->add(
            \x27templates\x27,
            EmailListType::class,
            [
                \x27label\x27      => \x27mautic.lead.email.template\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27onchange\x27 => \x27Mautic.getLeadEmailContent(this)\x27,
                ],
                \x27multiple\x27 => false,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class, [
            \x27apply_text\x27  => false,
            \x27save_text\x27   => \x27mautic.email.send\x27,
            \x27save_class\x27  => \x27btn btn-primary\x27,
            \x27save_icon\x27   => \x27ri-send-plane-line\x27,
            \x27cancel_icon\x27 => \x27ri-close-line\x27,
        ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27lead_quickemail\x27;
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
        return "@bundles/LeadBundle/Form/Type/EmailType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/EmailType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/EmailType.php");
    }
}
