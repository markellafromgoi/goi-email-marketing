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

/* @bundles/ProjectBundle/Translations/en_US/flashes.ini */
class __TwigTemplate_328174ee8c3b8e907b5299fed7357aaf extends Template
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
        yield "mautic.project.error.notfound=\"No project with an id of %id% was found!\"
mautic.project.notice.batch_deleted=\"Successfully deleted %count% projects!\"
mautic.project.error.cannotbedeleted=\"Only projects without any contacts can be deleted.\"
mautic.project.already.exists=\"<a href=\x27%url%\x27 data-toggle=\x27ajax\x27 data-menu-link=\x27%menu_link%\x27><strong>%name%</strong></a> already exists!\"
mautic.project.notice.entities_added=\"%count% item(s) have been added to project \x27%project%\x27\"
mautic.project.notice.no_entities_added=\"No new items were added to the project\"
mautic.project.notice.item_removed=\"\x27%name%\x27 has been removed from project \x27%project%\x27\"
mautic.project.error.invalid_entity_type=\"Invalid entity type \x27%type%\x27\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ProjectBundle/Translations/en_US/flashes.ini";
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
        return new Source("", "@bundles/ProjectBundle/Translations/en_US/flashes.ini", "/var/www/html/mautic/app/bundles/ProjectBundle/Translations/en_US/flashes.ini");
    }
}
