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

/* @bundles/FormBundle/Model/FieldModel.php */
class __TwigTemplate_e713f788dacc16e07688ee4b1493b527 extends Template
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

namespace Mautic\\FormBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Doctrine\\Helper\\ColumnSchemaHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Event\\FormFieldEvent;
use Mautic\\FormBundle\\Form\\Type\\FieldType;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\LeadBundle\\Model\\FieldModel as LeadFieldModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Session\\SessionInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends CommonFormModel<Field>
 */
class FieldModel extends CommonFormModel
{
    public function __construct(
        protected LeadFieldModel \$leadFieldModel,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
        private RequestStack \$requestStack,
        private ColumnSchemaHelper \$columnSchemaHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    private function getSession(): SessionInterface
    {
        return \$this->requestStack->getSession();
    }

    /**
     * @param object|array<mixed> \$entity
     * @param string|null         \$action
     * @param array               \$options
     *
     * @return \\Symfony\\Component\\Form\\FormInterface<mixed>
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (\$action) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(FieldType::class, \$entity, \$options);
    }

    /**
     * @return \\Mautic\\FormBundle\\Entity\\FieldRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Field::class);
    }

    public function getPermissionBase(): string
    {
        return \x27form:forms\x27;
    }

    public function getEntity(\$id = null): ?Field
    {
        if (null === \$id) {
            return new Field();
        }

        return parent::getEntity(\$id);
    }

    /**
     * Get the fields saved in session.
     */
    public function getSessionFields(\$formId): array
    {
        \$fields = \$this->getSession()->get(\x27mautic.form.\x27.\$formId.\x27.fields.modified\x27, []);
        \$remove = \$this->getSession()->get(\x27mautic.form.\x27.\$formId.\x27.fields.deleted\x27, []);

        return array_diff_key(\$fields, array_flip(\$remove));
    }

    /**
     * @param string[] \$aliases
     */
    public function generateAlias(string \$label, array &\$aliases): string
    {
        \$alias = \$this->cleanAlias(\$label, \x27f_\x27, 25);

        // make sure alias is not already taken
        \$testAlias = \$alias;

        \$count    = (int) in_array(\$alias, \$aliases);
        \$aliasTag = \$count;

        while (\$count) {
            \$testAlias = \$alias.\$aliasTag;
            \$count     = (int) in_array(\$testAlias, \$aliases);
            ++\$aliasTag;
        }

        // Prevent internally used identifiers in the form HTML from colliding with the generated field\x27s ID
        \$internalUse = [\x27message\x27, \x27error\x27, \x27id\x27, \x27return\x27, \x27name\x27, \x27messenger\x27];
        if (in_array(\$testAlias, \$internalUse)) {
            \$testAlias = \x27f_\x27.\$testAlias;
        }

        \$aliases[] = \$testAlias;

        return \$testAlias;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Field) {
            throw new MethodNotAllowedHttpException([\x27Form\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = FormEvents::FIELD_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = FormEvents::FIELD_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = FormEvents::FIELD_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = FormEvents::FIELD_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new FormFieldEvent(\$entity, \$isNew);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Updates the table structure for form results.
     */
    public function removeFieldColumn(Field \$field): void
    {
        \$form = \$field->getForm();

        \$name = \x27form_results_\x27.\$form->getId().\x27_\x27.\$form->getAlias();

        \$schemaHelper = \$this->columnSchemaHelper->setName(\$name);
        \$schemaHelper->dropColumn(\$field->getAlias());
        \$schemaHelper->executeChanges();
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
        return "@bundles/FormBundle/Model/FieldModel.php";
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
        return new Source("", "@bundles/FormBundle/Model/FieldModel.php", "/var/www/html/mautic/app/bundles/FormBundle/Model/FieldModel.php");
    }
}
