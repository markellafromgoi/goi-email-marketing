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

/* @bundles/EmailBundle/DataFixtures/ORM/LoadEmailData.php */
class __TwigTemplate_ea01a2716c07a9c9a9b1d22577ac1956 extends Template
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

namespace Mautic\\EmailBundle\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\Serializer;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Model\\EmailModel;

class LoadEmailData extends AbstractFixture implements OrderedFixtureInterface
{
    public function __construct(
        private EmailModel \$emailModel,
    ) {
    }

    public function load(ObjectManager \$manager): void
    {
        \$emails = CsvHelper::csv_to_array(__DIR__.\x27/fakeemaildata.csv\x27);

        foreach (\$emails as \$count => \$rows) {
            \$email = new Email();
            \$email->setDateAdded(new \\DateTime());
            \$key = \$count + 1;
            foreach (\$rows as \$col => \$val) {
                if (\x27NULL\x27 != \$val) {
                    \$setter = \x27set\x27.ucfirst(\$col);
                    if (in_array(\$col, [\x27content\x27, \x27variantSettings\x27])) {
                        \$val = Serializer::decode(stripslashes(\$val));
                    }
                    \$email->\$setter(\$val);
                }
            }
            \$email->addList(\$this->getReference(\x27lead-list\x27));

            \$this->emailModel->getRepository()->saveEntity(\$email);
            \$this->setReference(\x27email-\x27.\$key, \$email);
        }
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return 9;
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
        return "@bundles/EmailBundle/DataFixtures/ORM/LoadEmailData.php";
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
        return new Source("", "@bundles/EmailBundle/DataFixtures/ORM/LoadEmailData.php", "/var/www/html/mautic/app/bundles/EmailBundle/DataFixtures/ORM/LoadEmailData.php");
    }
}
