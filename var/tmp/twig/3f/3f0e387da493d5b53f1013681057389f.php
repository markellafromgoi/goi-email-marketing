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

/* @bundles/EmailBundle/Form/Type/DashboardEmailsInTimeWidgetType.php */
class __TwigTemplate_e70d77a8db9c7a1b8a859176e0b52f6b extends Template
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

use Mautic\\CampaignBundle\\Form\\Type\\CampaignListType;
use Mautic\\LeadBundle\\Form\\Type\\CompanyListType;
use Mautic\\LeadBundle\\Form\\Type\\LeadListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class DashboardEmailsInTimeWidgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27flag\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.email.flag.filter\x27,
                \x27choices\x27           => [
                    \x27mautic.email.flag.sent\x27                       => \x27\x27,
                    \x27mautic.email.flag.opened\x27                     => \x27opened\x27,
                    \x27mautic.email.flag.failed\x27                     => \x27failed\x27,
                    \x27mautic.email.flag.sent.and.opened\x27            => \x27sent_and_opened\x27,
                    \x27mautic.email.flag.sent.and.opened.and.failed\x27 => \x27sent_and_opened_and_failed\x27,
                ],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27empty_data\x27 => \x27\x27,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27companyId\x27,
            CompanyListType::class,
            [
                \x27label\x27       => \x27mautic.email.companyId.filter\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27placeholder\x27 => \x27\x27,
                \x27required\x27    => false,
                \x27multiple\x27    => false,
                \x27modal_route\x27 => null,
            ]
        );

        \$builder->add(
            \x27campaignId\x27,
            CampaignListType::class,
            [
                \x27label\x27       => \x27mautic.email.campaignId.filter\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27empty_data\x27  => \x27\x27,
                \x27placeholder\x27 => \x27\x27,
                \x27required\x27    => false,
                \x27multiple\x27    => false,
            ]
        );

        \$builder->add(
            \x27segmentId\x27,
            LeadListType::class,
            [
                \x27label\x27       => \x27mautic.email.segmentId.filter\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27placeholder\x27 => \x27\x27,
                \x27required\x27    => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27email_dashboard_emails_in_time_widget\x27;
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
        return "@bundles/EmailBundle/Form/Type/DashboardEmailsInTimeWidgetType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/DashboardEmailsInTimeWidgetType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/DashboardEmailsInTimeWidgetType.php");
    }
}
