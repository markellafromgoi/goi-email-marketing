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

/* @bundles/LeadBundle/Form/Type/CampaignConditionLeadPageHitType.php */
class __TwigTemplate_9b6b9cee5fee6e6caba8247536812abe extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\DataTransformer\\SecondsConversionTransformer;
use Mautic\\PageBundle\\Form\\Type\\PageListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;

/**
 * @extends AbstractType<mixed>
 */
class CampaignConditionLeadPageHitType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27page_url\x27, TextType::class, [
            \x27label\x27      => \x27mautic.page.point.action.form.page.url\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27       => \x27form-control\x27,
                \x27tooltip\x27     => \x27mautic.page.point.action.form.page.url.descr\x27,
                \x27placeholder\x27 => \x27https://\x27,
            ],
            \x27required\x27 => false,
        ]);

        \$builder->add(\x27page\x27, PageListType::class, [
            \x27label\x27      => \x27mautic.page.campaign.condition.form.page\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.page.campaign.condition.form.page.descr\x27,
            ],
            \x27multiple\x27     => false,
            \x27required\x27     => false,
            \x27placeholder\x27  => \x27Choose Page\x27,
        ]);

        \$builder->add(
            \x27startDate\x27,
            TextType::class,
            [
                \x27label\x27  => \x27mautic.page.campaign.condition.form.startdate\x27,
                \x27attr\x27   => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27preaddon\x27    => \x27ri-calendar-line\x27,
                    \x27data-toggle\x27 => \x27datetime\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27endDate\x27,
            TextType::class,
            [
                \x27label\x27  => \x27mautic.page.campaign.condition.form.enddate\x27,
                \x27attr\x27   => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27preaddon\x27    => \x27ri-calendar-line\x27,
                    \x27data-toggle\x27 => \x27datetime\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$formModifier = function (FormInterface \$form, \$data) use (\$builder): void {
            \$unit = \x27s\x27;
            \$form->add(\x27accumulative_time_unit\x27, HiddenType::class, [
                \x27data\x27 => \$unit,
            ]);

            \$secondsTransformer = new SecondsConversionTransformer(\$unit);
            \$form->add(
                \$builder->create(\x27accumulative_time\x27, TextType::class, [
                    \x27label\x27      => \x27mautic.page.campaign.condition.form.timespent\x27,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                    ],
                    \x27auto_initialize\x27 => false,
                ])
                    ->addViewTransformer(\$secondsTransformer)
                    ->getForm()
            );

            \$unit               =  \x27s\x27;
            \$secondsTransformer = new SecondsConversionTransformer(\$unit);
            \$form->add(\x27returns_within_unit\x27, HiddenType::class, [
                \x27data\x27 => \$unit,
            ]);
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data);
            }
        );

        \$builder->addEventListener(FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data);
            }
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaigncondition_lead_pageHit\x27;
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
        return "@bundles/LeadBundle/Form/Type/CampaignConditionLeadPageHitType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignConditionLeadPageHitType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignConditionLeadPageHitType.php");
    }
}
