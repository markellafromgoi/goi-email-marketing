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

/* @bundles/CoreBundle/Form/EventListener/FormExitSubscriber.php */
class __TwigTemplate_89fad3486983c459bd084984271a55d0 extends Template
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

namespace Mautic\\CoreBundle\\Form\\EventListener;

use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;

class FormExitSubscriber implements EventSubscriberInterface
{
    /**
     * @param string \$model
     * @param array  \$options
     */
    public function __construct(
        private \$model,
        private \$options = [],
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [FormEvents::PRE_SET_DATA => \x27preSetData\x27];
    }

    public function preSetData(FormEvent \$event): void
    {
        \$id = !empty(\$this->options[\x27data\x27]) ? \$this->options[\x27data\x27]->getId() : 0;
        if (\$id && empty(\$this->options[\x27ignore_formexit\x27])) {
            // add a hidden field that is used exclusively to warn a user to use save/cancel to exit a form
            \$form = \$event->getForm();

            \$form->add(
                \x27unlockModel\x27,
                HiddenType::class,
                [
                    \x27data\x27     => \$this->model,
                    \x27required\x27 => false,
                    \x27mapped\x27   => false,
                    \x27attr\x27     => [\x27class\x27 => \x27form-exit-unlock-model\x27],
                ]
            );

            \$form->add(
                \x27unlockId\x27,
                HiddenType::class,
                [
                    \x27data\x27     => \$id,
                    \x27required\x27 => false,
                    \x27mapped\x27   => false,
                    \x27attr\x27     => [\x27class\x27 => \x27form-exit-unlock-id\x27],
                ]
            );

            if (isset(\$this->options[\x27unlockParameter\x27])) {
                \$form->add(
                    \x27unlockParameter\x27,
                    HiddenType::class,
                    [
                        \x27data\x27     => \$this->options[\x27unlockParameter\x27],
                        \x27required\x27 => false,
                        \x27mapped\x27   => false,
                        \x27attr\x27     => [\x27class\x27 => \x27form-exit-unlock-parameter\x27],
                    ]
                );
            }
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
        return "@bundles/CoreBundle/Form/EventListener/FormExitSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/Form/EventListener/FormExitSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/EventListener/FormExitSubscriber.php");
    }
}
