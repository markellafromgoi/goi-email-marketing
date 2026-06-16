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

/* @bundles/ProjectBundle/Validator/Constraints/UniqueNameValidator.php */
class __TwigTemplate_2752e26ee9be3923e1d2f5b699e3f812 extends Template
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

namespace Mautic\\ProjectBundle\\Validator\\Constraints;

use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Entity\\ProjectRepository;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class UniqueNameValidator extends ConstraintValidator
{
    public function __construct(
        private ProjectRepository \$projectRepository,
    ) {
    }

    public function validate(mixed \$project, Constraint \$constraint): void
    {
        if (!\$project instanceof Project) {
            throw new UnexpectedTypeException(\$project, Project::class);
        }

        if (!\$constraint instanceof UniqueName) {
            throw new UnexpectedTypeException(\$constraint, UniqueName::class);
        }

        \$projectName = \$project->getName();

        if (!\$projectName) {
            return;
        }

        \$ignoredId = \$project->isNew() ? null : \$project->getId();

        if (\$this->projectRepository->checkProjectNameExists(\$projectName, \$ignoredId)) {
            \$this->context->buildViolation(\$constraint->message)
                ->atPath(\x27name\x27)
                ->addViolation();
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
        return "@bundles/ProjectBundle/Validator/Constraints/UniqueNameValidator.php";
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
        return new Source("", "@bundles/ProjectBundle/Validator/Constraints/UniqueNameValidator.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Validator/Constraints/UniqueNameValidator.php");
    }
}
