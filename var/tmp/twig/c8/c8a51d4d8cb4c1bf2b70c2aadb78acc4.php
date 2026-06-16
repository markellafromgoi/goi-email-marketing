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

/* @bundles/LeadBundle/Command/DeleteLeadListsCommand.php */
class __TwigTemplate_f139e173f5394c4e6a62621f0db0b215 extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Helper\\ExitCode;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

class DeleteLeadListsCommand extends Command
{
    public const COMMAND_NAME = \x27mautic:segment:delete\x27;

    public function __construct(
        private ListModel \$listModel,
        private LeadListRepository \$leadListRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this->setName(self::COMMAND_NAME)
            ->setDescription(\x27Hard-delete segment(s) and all its references.\x27)
            ->addArgument(
                \x27list-id\x27,
                InputArgument::OPTIONAL,
                \x27Segment id to delete.\x27
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$listId   = (int) \$input->getArgument(\x27list-id\x27);

        // single entity
        if (!empty(\$listId)) {
            if (\$list = \$this->listModel->getSoftDeletedEntity(\$listId)) {
                \$this->deleteLeadList(\$list);
                \$output->writeln(\"<info>segment {\$listId} has been deleted.</info>\");

                return ExitCode::SUCCESS;
            }
            \$output->writeln(\"<info>segment {\$listId} couldn\x27t be deleted as it was not found.</info>\");

            return ExitCode::FAILURE;
        }
        // All soft deleted segments
        \$prefix = \$this->leadListRepository->getTableAlias();

        /** @var \\Doctrine\\ORM\\Internal\\Hydration\\IterableResult \$leadLists */
        \$leadLists = \$this->leadListRepository->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \$prefix.\x27.deleted\x27,
                        \x27expr\x27   => \x27isNotNull\x27,
                    ],
                ],
            ],
            \x27ignore_paginator\x27  => true,
            \x27iterable_mode\x27     => true,
        ]);
        foreach (\$leadLists as \$list) {
            \$listId = \$list->getId();
            \$this->deleteLeadList(\$list);
            \$output->writeln(\"<info>segment {\$listId} has been deleted.</info>\");
        }

        return ExitCode::SUCCESS;
    }

    private function deleteLeadList(LeadList \$list): void
    {
        \$this->listModel->removeLeadsByListId(\$list->getId());
        \$this->listModel->hardDeleteEntity(\$list);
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
        return "@bundles/LeadBundle/Command/DeleteLeadListsCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/DeleteLeadListsCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/DeleteLeadListsCommand.php");
    }
}
