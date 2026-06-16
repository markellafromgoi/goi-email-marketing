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

/* @bundles/LeadBundle/Form/Type/NoteType.php */
class __TwigTemplate_b5800155478af7ec6f8be9595beefc83 extends Template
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
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\LeadNote;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<LeadNote>
 */
class NoteType extends AbstractType
{
    private DateTimeHelper \$dateHelper;

    public function __construct()
    {
        \$this->dateHelper = new DateTimeHelper();
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27text\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27lead.note\x27, \$options));

        \$builder->add(
            \x27text\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.lead.note.form.text\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label sr-only\x27],
                \x27attr\x27       => [\x27class\x27 => \x27mousetrap form-control editor\x27, \x27rows\x27 => 10, \x27autofocus\x27 => \x27autofocus\x27],
            ]
        );

        \$builder->add(
            \x27type\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.lead.note.form.type\x27,
                \x27choices\x27           => [
                    \x27mautic.lead.note.type.general\x27 => \x27general\x27,
                    \x27mautic.lead.note.type.email\x27   => \x27email\x27,
                    \x27mautic.lead.note.type.call\x27    => \x27call\x27,
                    \x27mautic.lead.note.type.meeting\x27 => \x27meeting\x27,
                ],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$dt   = \$options[\x27data\x27]->getDatetime();
        \$data = (null == \$dt) ? \$this->dateHelper->getDateTime() : \$dt;

        \$builder->add(
            \x27dateTime\x27,
            DateTimeType::class,
            [
                \x27label\x27      => \x27mautic.core.date.added\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27widget\x27     => \x27single_text\x27,
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27data-toggle\x27 => \x27datetime\x27,
                    \x27preaddon\x27    => \x27ri-calendar-line\x27,
                ],
                \x27format\x27 => \x27yyyy-MM-dd HH:mm\x27,
                \x27html5\x27  => false,
                \x27data\x27   => \$data,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class, [
            \x27apply_text\x27 => false,
            \x27save_text\x27  => \x27mautic.core.form.save\x27,
        ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27 => LeadNote::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27leadnote\x27;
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
        return "@bundles/LeadBundle/Form/Type/NoteType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/NoteType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/NoteType.php");
    }
}
