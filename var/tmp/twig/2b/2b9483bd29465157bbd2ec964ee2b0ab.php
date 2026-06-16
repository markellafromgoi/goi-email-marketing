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

/* @bundles/PageBundle/Assets/js/page.js */
class __TwigTemplate_d9ed32ac1172a6a9e088dd10abba3f50 extends Template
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
        yield "//PageBundle
Mautic.pageOnLoad = function (container, response) {
    if (mQuery(container + \x27 #list-search\x27).length) {
        Mautic.activateSearchAutocomplete(\x27list-search\x27, \x27page.page\x27);
    }

    if (mQuery(container + \x27 #page_template\x27).length) {
        Mautic.toggleBuilderButton(mQuery(\x27#page_template\x27).val() == \x27\x27);

        // Preload tokens for code mode builder
        Mautic.getTokens(Mautic.getBuilderTokensMethod(), function(){});
        Mautic.initSelectTheme(mQuery(\x27#page_template\x27));
    }

    // Open the builder directly when saved from the builder
    if (response && response.inBuilder) {
        Mautic.launchBuilder(\x27page\x27);
        Mautic.processBuilderErrors(response);
    }
};

Mautic.getPageAbTestWinnerForm = function(abKey) {
    if (abKey && mQuery(abKey).val() && mQuery(abKey).closest(\x27.form-group\x27).hasClass(\x27has-error\x27)) {
        mQuery(abKey).closest(\x27.form-group\x27).removeClass(\x27has-error\x27);
        if (mQuery(abKey).next().hasClass(\x27help-block\x27)) {
            mQuery(abKey).next().remove();
        }
    }

    Mautic.activateLabelLoadingIndicator(\x27page_variantSettings_winnerCriteria\x27);

    var pageId = mQuery(\x27#page_sessionId\x27).val();
    var query  = \"action=page:getAbTestForm&abKey=\" + mQuery(abKey).val() + \"&pageId=\" + pageId;

    mQuery.ajax({
        url: mauticAjaxUrl,
        type: \"POST\",
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (typeof response.html != \x27undefined\x27) {
                if (mQuery(\x27#page_variantSettings_properties\x27).length) {
                    mQuery(\x27#page_variantSettings_properties\x27).replaceWith(response.html);
                } else {
                    mQuery(\x27#page_variantSettings\x27).append(response.html);
                }

                if (response.html != \x27\x27) {
                    Mautic.onPageLoad(\x27#page_variantSettings_properties\x27, response);
                }
            }

            Mautic.removeLabelLoadingIndicator();

        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
            spinner.remove();
        },
        complete: function () {
            Mautic.removeLabelLoadingIndicator();
        }
    });
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PageBundle/Assets/js/page.js";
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
        return new Source("", "@bundles/PageBundle/Assets/js/page.js", "/var/www/html/mautic/app/bundles/PageBundle/Assets/js/page.js");
    }
}
