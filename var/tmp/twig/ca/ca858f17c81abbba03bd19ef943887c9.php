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

/* @bundles/UserBundle/DataFixtures/ORM/LoadUserData.php */
class __TwigTemplate_7324e969eba86c490d19cf801fb500d9 extends Template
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
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasher;

class LoadUserData extends AbstractFixture implements OrderedFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return [\x27group_mautic_install_data\x27];
    }

    public function __construct(
        private UserPasswordHasher \$hasher,
    ) {
    }

    public function load(ObjectManager \$manager): void
    {
        \$user = new User();
        \$user->setFirstName(\x27Admin\x27);
        \$user->setLastName(\x27User\x27);
        \$user->setUsername(\x27admin\x27);
        \$user->setEmail(\x27admin@yoursite.com\x27);
        \$user->setPassword(\$this->hasher->hashPassword(\$user, \x27Maut1cR0cks!\x27));
        \$user->setRole(\$this->getReference(\x27admin-role\x27));
        \$manager->persist(\$user);
        \$manager->flush();

        \$this->addReference(\x27admin-user\x27, \$user);

        \$user = new User();
        \$user->setFirstName(\x27Sales\x27);
        \$user->setLastName(\x27User\x27);
        \$user->setUsername(\x27sales\x27);
        \$user->setEmail(\x27sales@yoursite.com\x27);
        \$user->setPassword(\$this->hasher->hashPassword(\$user, \x27Maut1cR0cks!\x27));
        \$user->setRole(\$this->getReference(\x27sales-role\x27));
        \$manager->persist(\$user);
        \$manager->flush();

        \$this->addReference(\x27sales-user\x27, \$user);
    }

    public function getOrder()
    {
        return 2;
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
        return "@bundles/UserBundle/DataFixtures/ORM/LoadUserData.php";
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
        return new Source("", "@bundles/UserBundle/DataFixtures/ORM/LoadUserData.php", "/var/www/html/mautic/app/bundles/UserBundle/DataFixtures/ORM/LoadUserData.php");
    }
}
