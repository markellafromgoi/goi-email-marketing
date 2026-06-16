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

/* @bundles/InstallBundle/InstallFixtures/ORM/LeadFieldData.php */
class __TwigTemplate_915af949dc18e6e15b618986d50b73ba extends Template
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

namespace Mautic\\InstallBundle\\InstallFixtures\\ORM;

use Doctrine\\Bundle\\FixturesBundle\\FixtureGroupInterface;
use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadFieldData extends AbstractFixture implements OrderedFixtureInterface, FixtureGroupInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getGroups(): array
    {
        return [\x27group_install\x27, \x27group_mautic_install_data\x27];
    }

    /**
     * @throws \\Doctrine\\DBAL\\Schema\\SchemaException
     */
    public function load(ObjectManager \$manager): void
    {
        \$fieldGroups[\x27lead\x27]    = FieldModel::\$coreFields;
        \$fieldGroups[\x27company\x27] = FieldModel::\$coreCompanyFields;

        foreach (\$fieldGroups as \$fields) {
            \$order = 1;
            foreach (\$fields as \$alias => \$field) {
                \$type = \$field[\x27type\x27] ?? \x27text\x27;

                \$entity = new LeadField();
                \$entity->setLabel(\$this->translator->trans(\x27mautic.lead.field.\x27.\$alias, [], \x27fixtures\x27));
                \$entity->setGroup(\$field[\x27group\x27] ?? \x27core\x27);
                \$entity->setOrder(\$order);
                \$entity->setAlias(\$alias);
                \$entity->setIsRequired(\$field[\x27required\x27] ?? false);
                \$entity->setType(\$type);
                \$entity->setObject(\$field[\x27object\x27]);
                \$entity->setIsUniqueIdentifer(!empty(\$field[\x27unique\x27]));
                \$entity->setProperties(\$field[\x27properties\x27] ?? []);
                \$entity->setIsFixed(!empty(\$field[\x27fixed\x27]));
                \$entity->setIsListable(!empty(\$field[\x27listable\x27]));
                \$entity->setIsShortVisible(!empty(\$field[\x27short\x27]));

                if (isset(\$field[\x27default\x27])) {
                    \$entity->setDefaultValue(\$field[\x27default\x27]);
                }

                \$manager->persist(\$entity);
                \$manager->flush();

                if (!\$this->hasReference(\x27leadfield-\x27.\$alias)) {
                    \$this->addReference(\x27leadfield-\x27.\$alias, \$entity);
                }
                ++\$order;
            }
        }
    }

    public function getOrder()
    {
        return 4;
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
        return "@bundles/InstallBundle/InstallFixtures/ORM/LeadFieldData.php";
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
        return new Source("", "@bundles/InstallBundle/InstallFixtures/ORM/LeadFieldData.php", "/var/www/html/mautic/app/bundles/InstallBundle/InstallFixtures/ORM/LeadFieldData.php");
    }
}
