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

/* @bundles/DashboardBundle/Form/Type/WidgetType.php */
class __TwigTemplate_84913eef77c06eaffbaa37e91082310d extends Template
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

namespace Mautic\\DashboardBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\DashboardBundle\\DashboardEvents;
use Mautic\\DashboardBundle\\Event\\WidgetFormEvent;
use Mautic\\DashboardBundle\\Event\\WidgetTypeListEvent;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;

/**
 * @extends AbstractType<mixed>
 */
class WidgetType extends AbstractType
{
    public function __construct(protected EventDispatcherInterface \$dispatcher, protected CorePermissions \$security)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.dashboard.widget.form.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control form-control-widget\x27],
                \x27required\x27   => false,
            ]
        );

        \$event = new WidgetTypeListEvent();
        \$event->setSecurity(\$this->security);
        \$this->dispatcher->dispatch(\$event, DashboardEvents::DASHBOARD_ON_MODULE_LIST_GENERATE);

        \$types = array_map(fn (\$category): array => array_flip(\$category), \$event->getTypes());

        \$builder->add(
            \x27type\x27,
            ChoiceType::class,
            [
                \x27label\x27             => \x27mautic.dashboard.widget.form.type\x27,
                \x27choices\x27           => \$types,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27       => \x27mautic.core.select\x27,
                \x27attr\x27              => [
                    \x27class\x27    => \x27form-control form-control-widget\x27,
                    \x27onchange\x27 => \x27Mautic.updateWidgetForm(this)\x27,
                ],
            ]
        );

        \$builder->add(
            \x27width\x27,
            ChoiceType::class,
            [
                \x27label\x27   => \x27mautic.dashboard.widget.form.width\x27,
                \x27choices\x27 => [
                    \x2725%\x27  => \x2725\x27,
                    \x2750%\x27  => \x2750\x27,
                    \x2775%\x27  => \x2775\x27,
                    \x27100%\x27 => \x27100\x27,
                ],
                \x27empty_data\x27        => \x27100\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27class\x27 => \x27form-control form-control-widget\x27],
                \x27required\x27          => false,
            ]
        );

        \$builder->add(
            \x27height\x27,
            ChoiceType::class,
            [
                \x27label\x27   => \x27mautic.dashboard.widget.form.height\x27,
                \x27choices\x27 => [
                    \x27mautic.dashboard.widget.size.extra_small\x27 => \x27215\x27,
                    \x27mautic.dashboard.widget.size.small\x27       => \x27330\x27,
                    \x27mautic.dashboard.widget.size.medium\x27      => \x27445\x27,
                    \x27mautic.dashboard.widget.size.large\x27       => \x27560\x27,
                    \x27mautic.dashboard.widget.size.extra_large\x27 => \x27675\x27,
                ],
                \x27empty_data\x27        => \x27330\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27class\x27 => \x27form-control form-control-widget\x27],
                \x27required\x27          => false,
            ]
        );

        // function to add a form for specific widget type dynamically
        \$func = function (FormEvent \$e): void {
            \$data   = \$e->getData();
            \$form   = \$e->getForm();
            \$event  = new WidgetFormEvent();
            \$type   = null;
            \$params = [];

            // \$data is object on load, array on save (??)
            if (is_array(\$data)) {
                if (isset(\$data[\x27type\x27])) {
                    \$type = \$data[\x27type\x27];
                }
                if (isset(\$data[\x27params\x27])) {
                    \$params = \$data[\x27params\x27];
                }
            } else {
                \$type   = \$data->getType();
                \$params = \$data->getParams();
            }

            \$event->setType(\$type);
            \$this->dispatcher->dispatch(\$event, DashboardEvents::DASHBOARD_ON_MODULE_FORM_GENERATE);
            \$widgetForm = \$event->getForm();
            \$form->setData(\$params);

            if (isset(\$widgetForm[\x27formAlias\x27])) {
                \$form->add(\x27params\x27, \$widgetForm[\x27formAlias\x27], [
                    \x27label\x27 => false,
                ]);
            }
        };

        \$builder->add(
            \x27id\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27 => false,
                \x27save_text\x27  => \x27mautic.core.form.save\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        // Register the function above as EventListener on PreSet and PreBind
        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$func);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$func);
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
        return "@bundles/DashboardBundle/Form/Type/WidgetType.php";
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
        return new Source("", "@bundles/DashboardBundle/Form/Type/WidgetType.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Form/Type/WidgetType.php");
    }
}
