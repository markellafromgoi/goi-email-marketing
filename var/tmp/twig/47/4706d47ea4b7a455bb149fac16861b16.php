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

/* @bundles/FormBundle/Form/Type/SortableListTrait.php */
class __TwigTemplate_82b71d3b62c29a0fdb903c064b7f157c extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;

trait SortableListTrait
{
    public function addSortableList(FormBuilderInterface \$builder, \$options, \$listName = \x27list\x27, \$listData = null, \$formName = \x27formfield\x27): void
    {
        \$listOptions = [
            \x27with_labels\x27 => true,
            \x27attr\x27        => [
                \x27data-show-on\x27 => \x27{\"\x27.\$formName.\x27_properties_syncList_1\": \"\", \"\x27.\$formName.\x27_mappedField:data-list-type\": \"empty\"}\x27,
            ],
            \x27option_required\x27     => false,
            \x27constraint_callback\x27 => new Callback(
                function (\$validateMe, ExecutionContextInterface \$context) use (\$listName): void {
                    \$data = \$context->getRoot()->getData();
                    if ((empty(\$data[\x27properties\x27][\x27syncList\x27]) || empty(\$data[\x27mappedField\x27])) && !count(\$data[\x27properties\x27][\$listName][\x27list\x27])) {
                        \$context->buildViolation(\x27mautic.form.lists.count\x27)->addViolation();
                    }
                }
            ),
        ];

        if (null !== \$listData) {
            \$listOptions[\x27data\x27] = \$listData;
        }

        \$builder->add(\$listName, SortableListType::class, \$listOptions);
        \$builder->add(
            \x27syncList\x27,
            YesNoButtonGroupType::class,
            [
                \x27attr\x27 => [
                    \x27data-show-on\x27 => \x27{\"\x27.\$formName.\x27_mappedField:data-list-type\": \"1\"}\x27,
                ],
                \x27label\x27 => \x27mautic.form.field.form.property_list_sync_choices\x27,
                \x27data\x27  => !isset(\$options[\x27data\x27][\x27syncList\x27]) ? false : (bool) \$options[\x27data\x27][\x27syncList\x27],
            ]
        );

        \$builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent \$event): void {
            \$formData = \$event->getForm()->getParent()->getData();
            \$form     = \$event->getForm();
            if (empty(\$formData[\x27mappedField\x27])) {
                // Disable sync list if a contact field is not mapped
                \$data             = \$event->getData();
                \$data[\x27syncList\x27] = \x270\x27;
                \$form->setData(\$data);
            }
        });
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
        return "@bundles/FormBundle/Form/Type/SortableListTrait.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/SortableListTrait.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/SortableListTrait.php");
    }
}
