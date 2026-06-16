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

/* @bundles/LeadBundle/Helper/DncFormatterHelper.php */
class __TwigTemplate_097f6acedcaaac0fd0f7887b018583e4 extends Template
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

use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class DncFormatterHelper
{
    /**
     * @var array<int, string>|null
     */
    private ?array \$dncReasons = null;

    public function __construct(
        private TranslatorInterface \$translator,
        private ChannelListHelper \$channelListHelper,
    ) {
    }

    /**
     * Returns all available DNC reasons.
     *
     * @return array<int, string>
     */
    public function getDncReasons(): array
    {
        if (null === \$this->dncReasons) {
            \$this->dncReasons = [
                DoNotContact::IS_CONTACTABLE => \$this->translator->trans(\x27mautic.lead.report.dnc_contactable\x27),
                DoNotContact::UNSUBSCRIBED   => \$this->translator->trans(\x27mautic.lead.report.dnc_unsubscribed\x27),
                DoNotContact::BOUNCED        => \$this->translator->trans(\x27mautic.lead.report.dnc_bounced\x27),
                DoNotContact::MANUAL         => \$this->translator->trans(\x27mautic.lead.report.dnc_manual\x27),
            ];
        }

        return \$this->dncReasons;
    }

    /**
     * Gets the label for a specific DNC reason.
     *
     * @throws \\InvalidArgumentException if the reason ID is invalid
     */
    public function getDncReasonLabel(int \$reasonId): string
    {
        \$reasons = \$this->getDncReasons();

        if (!isset(\$reasons[\$reasonId])) {
            throw new \\InvalidArgumentException(sprintf(\x27Invalid DNC reason ID: %d\x27, \$reasonId));
        }

        return \$reasons[\$reasonId];
    }

    public function printReasonWithChannel(int \$reason, string \$channel): string
    {
        return \$this->getDncReasonLabel(\$reason).\x27: \x27.\$this->channelListHelper->getChannelLabel(\$channel);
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
        return "@bundles/LeadBundle/Helper/DncFormatterHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/DncFormatterHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/DncFormatterHelper.php");
    }
}
