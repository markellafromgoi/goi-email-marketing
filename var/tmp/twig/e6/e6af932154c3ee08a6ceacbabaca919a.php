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

/* @bundles/LeadBundle/Helper/FakeContactHelper.php */
class __TwigTemplate_d32d872e2f3eb7ad536581db7ba2f7c2 extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Helper;

use Mautic\\LeadBundle\\Field\\FieldList;

class FakeContactHelper
{
    public function __construct(
        private readonly FieldList \$fieldList,
    ) {
    }

    /**
     * @return array<int|string, int|string|array<int|string, mixed>|null>
     */
    public function prepareFakeContactWithPrimaryCompany(): array
    {
        \$contact = \$this->prepareFakeEntity(\x27lead\x27);

        \$company = \$this->prepareFakeEntity(\x27company\x27);

        \$company[\x27is_primary\x27] = 1;

        \$contact[\x27companies\x27][] = \$company;

        return \$contact;
    }

    /**
     * @return array<int|string, int|string|array<int|string, mixed>|null>
     */
    private function prepareFakeEntity(string \$object): array
    {
        \$fields = \$this->fieldList->getFieldList(false, false, [
            \x27isPublished\x27 => true,
            \x27object\x27      => \$object,
        ]);

        array_walk(\$fields, function (&\$field): void {
            \$field = \"[\$field]\";
        });

        \$fields[\x27id\x27] = 0;

        return \$fields;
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
        return "@bundles/LeadBundle/Helper/FakeContactHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/FakeContactHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/FakeContactHelper.php");
    }
}
