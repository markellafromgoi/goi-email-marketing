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

/* @bundles/InstallBundle/InstallFixtures/ORM/RoleData.php */
class __TwigTemplate_102b95636dcdbd6fbe2c9d92ad10c621 extends Template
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
use Mautic\\UserBundle\\Entity\\Role;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class RoleData extends AbstractFixture implements OrderedFixtureInterface, FixtureGroupInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getGroups(): array
    {
        return [\x27group_install\x27, \x27group_mautic_install_data\x27];
    }

    public function load(ObjectManager \$manager): void
    {
        if (\$this->hasReference(\x27admin-role\x27)) {
            return;
        }

        \$role = new Role();
        \$role->setName(\$this->translator->trans(\x27mautic.user.role.admin.name\x27, [], \x27fixtures\x27));
        \$role->setDescription(\$this->translator->trans(\x27mautic.user.role.admin.description\x27, [], \x27fixtures\x27));
        \$role->setIsAdmin(1);
        \$manager->persist(\$role);
        \$manager->flush();

        \$this->addReference(\x27admin-role\x27, \$role);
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
        return "@bundles/InstallBundle/InstallFixtures/ORM/RoleData.php";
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
        return new Source("", "@bundles/InstallBundle/InstallFixtures/ORM/RoleData.php", "/var/www/html/mautic/app/bundles/InstallBundle/InstallFixtures/ORM/RoleData.php");
    }
}
