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

/* @bundles/FormBundle/Event/FormBuilderEvent.php */
class __TwigTemplate_998e22e7a0414c866851a7d66f2ac162 extends Template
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

namespace Mautic\\FormBundle\\Event;

use Mautic\\CoreBundle\\Event\\ComponentValidationTrait;
use Mautic\\CoreBundle\\Exception\\BadConfigurationException;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FormBuilderEvent extends Event
{
    use ComponentValidationTrait;

    private array \$actions = [];

    private array \$fields = [];

    private array \$validators = [];

    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * Adds a submit action to the list of available actions.
     *
     * @param string \$key    a unique identifier; it is recommended that it be namespaced i.e. lead.action
     * @param array  \$action can contain the following keys:
     *                       \$action = [
     *                       \x27group\x27              => (required) Label of the group to add this action to
     *                       \x27label\x27              => (required) what to display in the list
     *                       \x27eventName\x27          => (required) Event dispatched to execute action; it will receive a SubmissionEvent object
     *                       \x27formType\x27           => (required) name of the form type SERVICE for the action
     *                       \x27description\x27        => (optional) short description of event
     *                       \x27template\x27           => (optional) template to use for the action\x27s HTML in the form builder; eg AcmeMyBundle:FormAction:theaction.html.twig
     *                       \x27formTypeOptions\x27    => (optional) array of options to pass to formType
     *                       \x27formTheme\x27          => (optional)  theme for custom form views
     *                       ]
     *
     * @throws BadConfigurationException
     */
    public function addSubmitAction(string \$key, array \$action): void
    {
        if (array_key_exists(\$key, \$this->actions)) {
            throw new \\InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another action. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent(
            [\x27group\x27, \x27label\x27, \x27formType\x27, \x27eventName\x27],
            \$action
        );

        \$action[\x27label\x27]       = \$this->translator->trans(\$action[\x27label\x27]);
        \$action[\x27description\x27] ??= \x27\x27;

        \$this->actions[\$key] = \$action;
    }

    /**
     * Get submit actions.
     *
     * @return array
     */
    public function getSubmitActions()
    {
        uasort(
            \$this->actions,
            fn (\$a, \$b): int => strnatcasecmp(
                \$a[\x27label\x27],
                \$b[\x27label\x27]
            )
        );

        return \$this->actions;
    }

    /**
     * Get submit actions by groups.
     */
    public function getSubmitActionGroups(): array
    {
        \$actions = \$this->getSubmitActions();
        \$groups  = [];
        foreach (\$actions as \$key => \$action) {
            \$groups[\$action[\x27group\x27]][\$key] = \$action;
        }

        return \$groups;
    }

    /**
     * Adds a form field to the list of available fields in the form builder.
     *
     * @param string \$key   unique identifier; it is recommended that it be namespaced i.e. leadbundle.myfield
     * @param array  \$field can contain the following key/values
     *                      \$field = [
     *                      \x27label\x27            => (required) what to display in the list
     *                      \x27formType\x27         => (required) name of the form type SERVICE for the field\x27s property column
     *                      \x27template\x27         => (required) template to use for the field\x27s HTML eg AcmeMyBundle:FormField:thefield.html.twig
     *                      \x27formTypeOptions\x27  => (optional) array of options to pass to formType
     *                      \x27formTheme\x27        => (optional) theme for custom form view
     *                      \x27valueFilter\x27      => (optional) the filter to use to clean the input as supported by InputHelper or a callback;
     *                      should accept arguments FormField \$field and \$filteredValue
     *                      \x27builderOptions\x27   => (optional) array of options
     *                      [
     *                      \x27addHelpMessage\x27     => (bool) show help message inputs
     *                      \x27addShowLabel\x27       => (bool) show label input
     *                      \x27addDefaultValue\x27    => (bool) show default value input
     *                      \x27addLabelAttributes\x27 => (bool) show label attribute input
     *                      \x27addInputAttributes\x27 => (bool) show input attribute input
     *                      \x27addIsRequired\x27      => (bool) show is required toggle
     *                      ]
     *                      ]
     *
     * @throws \\InvalidArgumentException
     * @throws BadConfigurationException
     */
    public function addFormField(\$key, array \$field): void
    {
        if (array_key_exists(\$key, \$this->fields)) {
            throw new \\InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another field. Please use a different key.\");
        }

        \$callbacks = [];

        // Only validate valueFilter if it\x27s not a InputHelper method
        if (isset(\$field[\x27valueFilter\x27])
            && (!is_string(\$field[\x27valueFilter\x27])
                || !is_callable(
                    [\\Mautic\\CoreBundle\\Helper\\InputHelper::class, \$field[\x27valueFilter\x27]]
                ))
        ) {
            \$callbacks = [\x27valueFilter\x27];
        }

        \$this->verifyComponent([\x27label\x27, \x27formType\x27, \x27template\x27], \$field, \$callbacks);

        \$this->fields[\$key] = \$field;
    }

    /**
     * Get form fields.
     *
     * @return mixed
     */
    public function getFormFields()
    {
        return \$this->fields;
    }

    /**
     * Add a field validator.
     *
     *                         \$validator = [
     *                         \x27eventName\x27 => (required) Event name to dispatch to validate the form; it will recieve a ValidationEvent object
     *                         \x27fieldType\x27 => (optional) Optional filter to validate only a specific type of field; otherwise every field
     *                         will be sent through the validation event
     *                         ]
     */
    public function addValidator(\$key, array \$validator): void
    {
        if (array_key_exists(\$key, \$this->fields)) {
            throw new \\InvalidArgumentException(\"The key, \x27\$key\x27 is already used by another validator. Please use a different key.\");
        }

        // check for required keys and that given functions are callable
        \$this->verifyComponent([\x27eventName\x27], \$validator);

        \$this->validators[\$key] = \$validator;
    }

    /**
     * @param FormInterface<object> \$form
     */
    public function addValidatorsToBuilder(FormInterface \$form): void
    {
        if (!empty(\$this->validators)) {
            \$validationData = \$form->getData()[\x27validation\x27] ?? [];
            foreach (\$this->validators as \$validator) {
                if (isset(\$validator[\x27formType\x27]) && isset(\$validator[\x27fieldType\x27]) && \$validator[\x27fieldType\x27] == \$form->getData()[\x27type\x27]) {
                    \$form->add(
                        \x27validation\x27,
                        \$validator[\x27formType\x27],
                        [
                            \x27label\x27 => false,
                            \x27data\x27  => \$validationData,
                        ]
                    );
                }
            }
        }
    }

    /**
     * Returns validators organized by [\x27form\x27 => [], \x27fieldType\x27 => [], ...
     */
    public function getValidators(): array
    {
        // Organize by field
        \$fieldValidators = [
            \x27form\x27 => [],
        ];

        foreach (\$this->validators as \$validator) {
            if (isset(\$validator[\x27fieldType\x27])) {
                if (!isset(\$fieldValidators[\$validator[\x27fieldType\x27]])) {
                    \$fieldValidators[\$validator[\x27fieldType\x27]] = [];
                }

                \$fieldValidators[\$validator[\x27fieldType\x27]] = \$validator[\x27eventName\x27];
            } else {
                \$fieldValidators[\x27form\x27] = \$validator[\x27eventName\x27];
            }
        }

        return \$fieldValidators;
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
        return "@bundles/FormBundle/Event/FormBuilderEvent.php";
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
        return new Source("", "@bundles/FormBundle/Event/FormBuilderEvent.php", "/var/www/html/mautic/app/bundles/FormBundle/Event/FormBuilderEvent.php");
    }
}
