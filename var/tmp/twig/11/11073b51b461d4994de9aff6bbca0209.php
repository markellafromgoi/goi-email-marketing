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

/* @bundles/FormBundle/Form/Type/SubmitActionEmailType.php */
class __TwigTemplate_7684dfa502e48748a649ec9b3dcceca1 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\ToBcBccFieldsTrait;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\EmailBundle\\Form\\Type\\EmailListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class SubmitActionEmailType extends AbstractType
{
    use FormFieldTrait;
    use ToBcBccFieldsTrait;

    public function __construct(
        private TranslatorInterface \$translator,
        protected CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$data = \$options[\x27data\x27][\x27subject\x27] ?? \$this->translator->trans(
            \x27mautic.form.action.sendemail.subject.default\x27
        );
        \$builder->add(
            \x27subject\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.action.sendemail.subject\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
                \x27data\x27       => \$data,
            ]
        );

        if (!isset(\$options[\x27data\x27][\x27message\x27])) {
            \$fields  = \$this->getFormFields(\$options[\x27attr\x27][\x27data-formid\x27]);
            \$message = \x27\x27;

            foreach (\$fields as \$token => \$label) {
                \$message .= \"<strong>\$label</strong>: \$token<br />\";
            }
        } else {
            \$message = \$options[\x27data\x27][\x27message\x27];
        }

        \$builder->add(
            \x27message\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.form.action.sendemail.message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control editor editor-basic\x27, \x27allow-full-html\x27 => true],
                \x27required\x27   => false,
                \x27data\x27       => \$message,
            ]
        );

        \$builder->add(
            \x27immediately\x27,
            HiddenType::class,
            [
                \x27data\x27 => false,
            ]
        );

        \$default = \$options[\x27data\x27][\x27copy_lead\x27] ?? false;
        \$builder->add(
            \x27copy_lead\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.action.sendemail.copytolead\x27,
                \x27data\x27  => \$default,
            ]
        );

        \$default = \$options[\x27data\x27][\x27set_replyto\x27] ?? true;
        \$builder->add(
            \x27set_replyto\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.action.sendemail.setreplyto\x27,
                \x27data\x27  => \$default,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.form.action.sendemail.setreplyto_tooltip\x27,
                ],
            ]
        );

        \$default = \$options[\x27data\x27][\x27email_to_owner\x27] ?? false;
        \$builder->add(
            \x27email_to_owner\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.action.sendemail.emailtoowner\x27,
                \x27data\x27  => \$default,
            ]
        );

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
                \x27multiple\x27   => false,
            ]
        );

        \$this->addToBcBccFields(\$builder);
    }

    public function getBlockPrefix(): string
    {
        return \x27form_submitaction_sendemail\x27;
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27formFields\x27] = \$this->getFormFields(\$options[\x27attr\x27][\x27data-formid\x27]);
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
        return "@bundles/FormBundle/Form/Type/SubmitActionEmailType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/SubmitActionEmailType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/SubmitActionEmailType.php");
    }
}
