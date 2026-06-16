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

/* @bundles/CoreBundle/Entity/UuidTrait.php */
class __TwigTemplate_2c2c678fc2105f95efb4b3830e88aa2e extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

trait UuidTrait
{
    #[Groups([\x27category:read\x27, \x27category:write\x27, \x27notification:read\x27, \x27notification:write\x27, \x27company:read\x27, \x27company:write\x27, \x27leadfield:read\x27, \x27leadfield:write\x27, \x27page:read\x27, \x27page:write\x27, \x27campaign:read\x27, \x27campaign:write\x27, \x27point:read\x27, \x27point:write\x27, \x27trigger:read\x27, \x27trigger:write\x27, \x27message:read\x27, \x27message:write\x27, \x27focus:read\x27, \x27focus:write\x27, \x27sms:read\x27, \x27sms:write\x27, \x27asset:read\x27, \x27asset:write\x27, \x27dynamicContent:read\x27, \x27dynamicContent:write\x27, \x27form:read\x27, \x27form:write\x27, \x27stage:read\x27, \x27stage:write\x27, \x27segment:read\x27, \x27segment:write\x27, \x27email:read\x27, \x27email:write\x27, \x27trigger_event:read\x27, \x27trigger_event:write\x27, \x27event:read\x27, \x27event:write\x27, \x27field:read\x27, \x27field:write\x27, \x27action:read\x27, \x27action:write\x27, \x27download:read\x27, \x27download:write\x27, \x27channel:read\x27, \x27channel:write\x27, \x27trigger:read\x27, \x27trigger:write\x27, \x27monitoring:read\x27, \x27monitoring:write\x27, \x27report:read\x27, \x27report:write\x27, \x27role:read\x27, \x27role:write\x27, \x27permission:read\x27, \x27permission:write\x27])]
    private ?string \$uuid = null;

    public static function addUuidField(ClassMetadataBuilder \$builder): void
    {
        \$builder->createField(\x27uuid\x27, Types::GUID)
            ->nullable()
            ->build();
    }

    public function getUuid(): ?string
    {
        return \$this->uuid;
    }

    public function setUuid(?string \$uuid): void
    {
        \$this->uuid = \$uuid;
    }

    /**
     * @deprecated Since Mautic 7.0, use UuidHelper::isValidUuid() instead. Calling static trait methods directly is deprecated in PHP 8.4+
     * @see \\Mautic\\CoreBundle\\Helper\\UuidHelper::isValidUuid()
     */
    public static function isValidUuid(string \$uuid): bool
    {
        return 1 === preg_match(
            \x27/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\$/i\x27,
            \$uuid
        );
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
        return "@bundles/CoreBundle/Entity/UuidTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/UuidTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/UuidTrait.php");
    }
}
