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

/* @bundles/CoreBundle/Entity/OptimisticLockTrait.php */
class __TwigTemplate_5f8a6be0ac56056bbfd0202a0b34f12a extends Template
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

/**
 * This trait provides default implementation of OptimisticLockInterface.
 */
trait OptimisticLockTrait
{
    private int \$version = OptimisticLockInterface::INITIAL_VERSION;

    private ?int \$currentVersion = null;

    private bool \$incrementVersion = false;

    public function getVersion(): int
    {
        return \$this->currentVersion ?? \$this->version;
    }

    public function setVersion(int \$version): void
    {
        \$this->currentVersion   = \$version;
        \$this->incrementVersion = false;
    }

    public function isMarkedForVersionIncrement(): bool
    {
        return \$this->incrementVersion;
    }

    public function markForVersionIncrement(): void
    {
        \$this->incrementVersion = true;
    }

    public function getVersionField(): string
    {
        return \x27version\x27;
    }

    private static function addVersionField(ClassMetadataBuilder \$builder): void
    {
        \$builder->createField(\x27version\x27, Types::INTEGER)
            ->columnName(\x27version\x27)
            ->option(\x27default\x27, OptimisticLockInterface::INITIAL_VERSION)
            ->option(\x27unsigned\x27, true)
            ->build();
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
        return "@bundles/CoreBundle/Entity/OptimisticLockTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/OptimisticLockTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/OptimisticLockTrait.php");
    }
}
