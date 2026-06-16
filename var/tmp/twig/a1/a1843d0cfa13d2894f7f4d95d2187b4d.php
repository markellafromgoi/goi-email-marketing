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

/* @bundles/LeadBundle/Validator/LeadFieldMinimumLengthValidator.php */
class __TwigTemplate_0532577e6adb56178837a78346b363e8 extends Template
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

namespace Mautic\\LeadBundle\\Validator;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Exception\\InvalidFieldNameException;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class LeadFieldMinimumLengthValidator extends ConstraintValidator
{
    public function __construct(private Connection \$connection)
    {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$value instanceof LeadField) {
            throw new UnexpectedTypeException(\$value, LeadField::class);
        }

        if (!\$constraint instanceof LeadFieldMinimumLength) {
            throw new UnexpectedTypeException(\$constraint, LeadFieldMinimumLength::class);
        }

        if (\$value->isNew() || !\$value->supportsLength() || !\$value->getCharLengthLimit()) {
            return;
        }

        \$maxCharacterLengthInUse = \$this->getMaxCharacterLengthInUse(\$value);

        if (\$value->getCharLengthLimit() >= \$maxCharacterLengthInUse) {
            return;
        }

        \$this->context->buildViolation(\$constraint->message, [\x27%length%\x27 => \$maxCharacterLengthInUse])
            ->atPath(\x27charLengthLimit\x27)
            ->addViolation();
    }

    private function getMaxCharacterLengthInUse(LeadField \$leadField): int
    {
        try {
            return (int) \$this->connection->createQueryBuilder()
                ->select(\x27MAX(CHAR_LENGTH(\x27.\$leadField->getAlias().\x27))\x27)
                ->from(MAUTIC_TABLE_PREFIX.\$leadField->getCustomFieldObject())
                ->executeQuery()
                ->fetchOne();
        } catch (InvalidFieldNameException) {
            return 0;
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
        return "@bundles/LeadBundle/Validator/LeadFieldMinimumLengthValidator.php";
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
        return new Source("", "@bundles/LeadBundle/Validator/LeadFieldMinimumLengthValidator.php", "/var/www/html/mautic/app/bundles/LeadBundle/Validator/LeadFieldMinimumLengthValidator.php");
    }
}
