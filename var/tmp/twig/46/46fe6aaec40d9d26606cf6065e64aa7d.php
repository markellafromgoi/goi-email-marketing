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

/* @bundles/ProjectBundle/Assets/js/project-select-box.js */
class __TwigTemplate_fcf502200d44055eb63aae4df8c33720 extends Template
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
        yield "class ProjectSelectBox {
    constructor(selectElement) {
        this.\$projectSelect = mQuery(selectElement);
        this.init();
    }

    init() {
        this.\$projectSelect.on(\x27chosen:no_results\x27, this.attachKeydownListener.bind(this));
    }

    attachKeydownListener(event) {
        const \$input = mQuery(event.target).next(\x27.chosen-container\x27).find(\x27.chosen-search-input\x27);

        \$input.off(\x27keydown\x27).on(\x27keydown\x27, (e) => {
            if (e.key === \x27Enter\x27) {
                e.preventDefault();
                const newValue = \$input.val().trim();

                if (newValue) {
                    // Add the new value to the select element as an option
                    const \$newOption = mQuery(\x27<option>\x27).val(\x27project_to_create\x27).text(newValue).prop(\x27selected\x27, true);
                    this.\$projectSelect.append(\$newOption).trigger(\x27chosen:updated\x27);

                    this.createProjects(event.target);
                }
            }
        });
    }

    createProjects(el) {
        const newProjectNames = [];
        const existingProjectIds = [];
        const \$projectSelect = mQuery(el);
        mQuery(\x27#\x27 + \$projectSelect.attr(\x27id\x27) + \x27 :selected\x27).each(function(i, selected) {
            const \$option = mQuery(selected);
            const selectedId = \$option.val();

            if (\x27project_to_create\x27 === selectedId) {
                newProjectNames.push(\$option.text());
            } else {
                existingProjectIds.push(selectedId);
            }
        });

        if (!newProjectNames.length) {
            return;
        }

        Mautic.activateLabelLoadingIndicator(\$projectSelect.attr(\x27id\x27));

        Mautic.ajaxActionRequest(\x27project:addProjects\x27, {newProjectNames: JSON.stringify(newProjectNames), existingProjectIds: JSON.stringify(existingProjectIds)}, function(response) {
            if (response.projects) {
                mQuery(\x27#\x27 + \$projectSelect.attr(\x27id\x27)).html(response.projects).trigger(\x27chosen:updated\x27);
            }

            Mautic.removeLabelLoadingIndicator();
        });
    }
}

// Listen for the \x27chosen:no_results\x27 event on all select elements
mQuery(document).on(\x27chosen:no_results\x27, \x27select\x27, function (event) {
    const \$select = mQuery(event.target);

    // Check if the select element has the desired attribute
    if (\$select.data(\x27action\x27) === \x27createProject\x27) {
        new ProjectSelectBox(\$select);
    }
});

// Handle entity selection modal opening for project details
mQuery(document).on(\x27change\x27, \x27#project-entity-selector, #entity-type-selector\x27, function(event) {
    const \$select = mQuery(this);
    const \$selectedOption = \$select.find(\x27option:selected\x27);
    
    if (\$selectedOption.val() && \$selectedOption.data(\x27href\x27)) {
        // Get the URL and header from data attributes
        const url = \$selectedOption.data(\x27href\x27);
        const header = \$selectedOption.data(\x27header\x27);
        
        // Use Mautic\x27s loadAjaxModal function
        Mautic.loadAjaxModal(\x27#MauticSharedModal\x27, url, \x27GET\x27, header);
        
        // Reset the select to placeholder after opening modal
        \$select.val(\x27\x27);
        
        // Update chosen if it\x27s a chosen select
        if (\$select.hasClass(\x27chosen-select\x27)) {
            \$select.trigger(\x27chosen:updated\x27);
        }
    }
});
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ProjectBundle/Assets/js/project-select-box.js";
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
        return new Source("", "@bundles/ProjectBundle/Assets/js/project-select-box.js", "/var/www/html/mautic/app/bundles/ProjectBundle/Assets/js/project-select-box.js");
    }
}
