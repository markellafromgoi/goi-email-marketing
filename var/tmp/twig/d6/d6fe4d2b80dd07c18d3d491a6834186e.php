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

/* @bundles/CoreBundle/Translations/en_US/validators.ini */
class __TwigTemplate_9d0d8e5dd66683bada7631f9f2878f24 extends Template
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
        yield "mautic.core.ab_test.winner_criteria.not_blank=\"Select a winning criteria.\"
mautic.core.email.required=\"A valid email is required.\"
mautic.core.segment.circular_dependency_exists=\"Update cannot be completed as the current filters are conflicting with the filters of another segment. Make sure your segment filters are not creating impossible or contradictory conditions (e.g. Segment A must be a member of Segment B while Segment B must be a member of Segment A).\"
mautic.core.name.required=\"A name is required.\"
mautic.core.title.required=\"A title is required.\"
mautic.core.heading.required=\"A heading is required.\"
mautic.core.message.required=\"A message is required.\"
mautic.core.type.required=\"A type is required\"
mautic.core.value.required=\"A value is required.\"
mautic.core.subject.required=\"A subject is required.\"
mautic.core.variant_weights_invalid=\"The sum of weights between all variants cannot be more than 100%\"
mautic.form.lists.count=\"At least one list value is required.\"
mautic.form.lists.notblank=\"List values cannot be blank.\"
mautic.core.theme.missing.files=\"The theme you tried to install is missing the following required files and thus could not be installed: %files%\"
mautic.core.theme.default.cannot.overwrite=\"%name% is the default theme and therefore cannot be overwritten.\"
mautic.core.valid_url_required=\"A valid URL is required.\"
mautic.core.theme.upload.empty=\"The file was not selected. Select a ZIP file to upload.\"
mautic.core.invalid_file_type=\"Invalid file type ";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 18, $this->source); })()), "html", null, true);
        yield ". Use a file that matches one of the following mime types: ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["types"]) || array_key_exists("types", $context) ? $context["types"] : (function () { throw new RuntimeError('Variable "types" does not exist.', 18, $this->source); })()), "html", null, true);
        yield ".\"
mautic.core.invalid_file_encoding=\"The file is not encoded correctly into UTF-8.\"
mautic.core.not.allowed.file.extension=\"%extension% is not an allowed file extension\"
mautic.core.regex.invalid=\"The regex syntax is invalid.\"
mautic.form.date_time_range.invalid_range=\"Please set the stop sending date to be after the start sending date.\"
mautic.core.config.form.image.path.invalid=\"The image path is invalid.\"
mautic.core.config.form.image.path.invalid.not.media=\"The image path is invalid. It must begin with media/.\"
mautic.core.config.form.image.path.invalid.folder.not.exists=\"The image path is invalid. The folder does not exist.\"
mautic.core.remote_url_not_allowed=\"The remote domain in the URL is not allowed due to security reasons. To allow the given domain, add that to the list located at \\\"Configuration\\\" -> \\\"System Settings\\\" -> \\\"Miscellaneous Settings\\\" -> \\\"Allowed remote domains\\\".\"
mautic.core.config.form.trusted_hosts.invalid.regexp=\"The trusted hosts field contains invalid regexp.\"
mautic.core.config.form.trusted_hosts.invalid.domain=\"The trusted hosts field contains invalid domain.\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Translations/en_US/validators.ini";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  61 => 18,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Translations/en_US/validators.ini", "/var/www/html/mautic/app/bundles/CoreBundle/Translations/en_US/validators.ini");
    }
}
