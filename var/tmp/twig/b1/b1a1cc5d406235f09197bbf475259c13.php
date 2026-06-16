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

/* @bundles/FormBundle/DataFixtures/ORM/LoadFormData.php */
class __TwigTemplate_ff6bdd4b8742f06fd13df906d8aa553a extends Template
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

namespace Mautic\\FormBundle\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\CoreBundle\\Doctrine\\Common\\DataFixtures\\Event\\PreExecuteEvent;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\Serializer;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\ActionModel;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class LoadFormData extends AbstractFixture implements OrderedFixtureInterface
{
    public const FORM_PREFIX = \x27form-\x27;

    /**
     * @var array<int, Form>
     */
    private array \$formEntities = [];

    /**
     * @var array<int, Field>
     */
    private array \$fieldEntities = [];

    /**
     * @var array<int, Action>
     */
    private array \$actionEntities = [];

    public function __construct(
        private FormModel \$formModel,
        private FieldModel \$formFieldModel,
        private ActionModel \$actionModel,
        EventDispatcherInterface \$eventDispatcher,
    ) {
        // this will load the data before fixtures are loaded
        \$eventDispatcher->addListener(PreExecuteEvent::class, function (PreExecuteEvent \$event): void {
            \$formEntities = \$this->getFormEntities();
            \$this->getFieldEntities();
            \$this->getActionEntities();
            \$firstId = 0;

            // create the tables passed in LoadFormData fixture.
            foreach (\$formEntities as \$form) {
                \$this->formModel->generateHtml(\$form);

                if (\$form->getId() < 1) {
                    // Method above saves the form entity. If this exception is thrown all you need to do is to save an entity.
                    throw new \\RuntimeException(\x27Form must have an ID set.\x27);
                }

                if (0 === \$firstId) {
                    \$firstId = \$form->getId();
                }

                \$this->formModel->createTableSchema(\$form, true, true);
            }

            if (\$event->isTruncate()) {
                return;
            }

            // need to delete created form entities, because executor will wrap DELETE query into transaction and
            // will insert form entries with new autoincrement.
            foreach (\$formEntities as \$formEntity) {
                \$this->formModel->deleteEntity(\$formEntity);
            }

            // because form table data will be deleted we must have same autoincrement as before the insertion
            // to have the form_results table to match the form id in table name e.g. form_results_69_kaleidosco
            \$formTableName = \$this->formModel->getRepository()->getTableName();
            \$event->getEntityManager()->getConnection()->executeStatement(
                \x27ALTER TABLE \x27.\$formTableName.\x27 AUTO_INCREMENT=\x27.\$firstId
            );
        });
    }

    public function load(ObjectManager \$manager): void
    {
        \$this->getFormEntities();
        \$this->getFieldEntities();
        \$this->getActionEntities();

        foreach (\$this->formEntities as \$key => \$formEntity) {
            \$this->formModel->getRepository()->saveEntity(\$formEntity);
            \$this->setReference(self::FORM_PREFIX.\$key, \$formEntity);
        }

        foreach (\$this->fieldEntities as \$field) {
            \$this->formFieldModel->getRepository()->saveEntity(\$field);
        }

        foreach (\$this->actionEntities as \$action) {
            \$this->actionModel->getRepository()->saveEntity(\$action);
        }
    }

    public function getOrder(): int
    {
        return 8;
    }

    /**
     * @return array<int, Form>
     */
    private function getFormEntities(): array
    {
        \$forms              = CsvHelper::csv_to_array(__DIR__.\x27/fakeformdata.csv\x27);
        \$this->formEntities = [];
        foreach (\$forms as \$count => \$rows) {
            \$form = new Form();
            \$key  = \$count + 1;
            foreach (\$rows as \$col => \$val) {
                if (\x27NULL\x27 !== \$val) {
                    \$setter = \x27set\x27.ucfirst(\$col);

                    if (\x27dateAdded\x27 === \$col) {
                        \$form->setDateAdded(new \\DateTime(\$val));
                    } elseif (\x27cachedHtml\x27 === \$col) {
                        \$val = stripslashes(\$val);
                        \$form->setCachedHtml(\$val);
                    } else {
                        \$form->\$setter(\$val);
                    }
                }
            }
            \$this->formEntities[\$key] = \$form;
        }

        return \$this->formEntities;
    }

    private function getFieldEntities(): void
    {
        if (0 === count(\$this->formEntities)) {
            throw new \\RuntimeException(\x27This method must be called after getFormEntities.\x27);
        }

        \$this->fieldEntities = [];
        \$fields              = CsvHelper::csv_to_array(__DIR__.\x27/fakefielddata.csv\x27);
        foreach (\$fields as \$count => \$rows) {
            \$field = new Field();
            foreach (\$rows as \$col => \$val) {
                if (\x27NULL\x27 !== \$val) {
                    \$setter = \x27set\x27.ucfirst(\$col);

                    if (\x27form\x27 === \$col) {
                        \$form = \$this->formEntities[\$val];
                        \$field->setForm(\$form);
                        \$form->addField(\$count, \$field);
                    } elseif (in_array(\$col, [\x27customParameters\x27, \x27properties\x27], true)) {
                        \$val = Serializer::decode(stripslashes(\$val));
                        \$field->\$setter(\$val);
                    } else {
                        \$field->\$setter(\$val);
                    }
                }
            }
            \$this->fieldEntities[\$count] = \$field;
        }
    }

    private function getActionEntities(): void
    {
        if (0 === count(\$this->formEntities)) {
            throw new \\RuntimeException(\x27This method must be called after getFormEntities.\x27);
        }

        \$this->actionEntities = [];
        \$actions              = CsvHelper::csv_to_array(__DIR__.\x27/fakeactiondata.csv\x27);
        foreach (\$actions as \$rows) {
            \$action = new Action();
            foreach (\$rows as \$col => \$val) {
                if (\x27NULL\x27 !== \$val) {
                    \$setter = \x27set\x27.ucfirst(\$col);

                    if (\x27form\x27 === \$col) {
                        \$action->setForm(\$this->formEntities[\$val]);
                    } elseif (\x27properties\x27 === \$col) {
                        \$val = Serializer::decode(stripslashes(\$val));
                        \$action->setProperties(\$val);
                    } else {
                        \$action->\$setter(\$val);
                    }
                }
            }

            \$this->actionEntities[] = \$action;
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
        return "@bundles/FormBundle/DataFixtures/ORM/LoadFormData.php";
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
        return new Source("", "@bundles/FormBundle/DataFixtures/ORM/LoadFormData.php", "/var/www/html/mautic/app/bundles/FormBundle/DataFixtures/ORM/LoadFormData.php");
    }
}
