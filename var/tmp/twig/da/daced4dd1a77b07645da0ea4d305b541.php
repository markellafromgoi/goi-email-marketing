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

/* @bundles/UserBundle/DataFixtures/ORM/LoadRoleData.php */
class __TwigTemplate_e2ea8b9c4e4cb6dc9c473538e2d4b700 extends Template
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

namespace Mautic\\UserBundle\\DataFixtures\\ORM;

use Doctrine\\Bundle\\FixturesBundle\\FixtureGroupInterface;
use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\UserBundle\\Entity\\Role;
use Mautic\\UserBundle\\Model\\RoleModel;

class LoadRoleData extends AbstractFixture implements OrderedFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return [\x27group_mautic_install_data\x27];
    }

    public function __construct(
        private RoleModel \$roleModel,
    ) {
    }

    public function load(ObjectManager \$manager): void
    {
        if (!\$this->hasReference(\x27admin-role\x27)) {
            \$role = new Role();
            \$role->setName(\x27Administrators\x27);
            \$role->setDescription(\x27Has access to everything.\x27);
            \$role->setIsAdmin(1);
            \$manager->persist(\$role);
            \$manager->flush();

            \$this->addReference(\x27admin-role\x27, \$role);
        }

        \$role = new Role();
        \$role->setName(\x27Sales Team\x27);
        \$role->setDescription(\x27Has access to sales\x27);
        \$role->setIsAdmin(0);

        \$permissions = [
            \x27user:profile\x27 => [\x27editname\x27],
            \x27lead:leads\x27   => [\x27full\x27],
        ];
        \$this->roleModel->setRolePermissions(\$role, \$permissions);

        \$manager->persist(\$role);
        \$manager->flush();

        \$this->addReference(\x27sales-role\x27, \$role);
    }

    public function getOrder()
    {
        return 1;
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
        return "@bundles/UserBundle/DataFixtures/ORM/LoadRoleData.php";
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
        return new Source("", "@bundles/UserBundle/DataFixtures/ORM/LoadRoleData.php", "/var/www/html/mautic/app/bundles/UserBundle/DataFixtures/ORM/LoadRoleData.php");
    }
}
