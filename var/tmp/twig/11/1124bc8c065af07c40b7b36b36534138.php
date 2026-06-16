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

/* @bundles/LeadBundle/Controller/LeadAccessTrait.php */
class __TwigTemplate_fad9e2c7a1f1dedc7d85c96219afc958 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\HttpFoundation\\Response;

trait LeadAccessTrait
{
    /**
     * Determines if the user has access to the lead the note is for.
     *
     * @param bool \$isPlugin
     *
     * @return Response|Lead
     */
    protected function checkLeadAccess(\$leadId, \$action, \$isPlugin = false, \$integration = \x27\x27)
    {
        if (!\$leadId instanceof Lead) {
            // make sure the user has view access to this lead
            \$leadModel = \$this->getModel(\x27lead\x27);
            \$lead      = \$leadModel->getEntity((int) \$leadId);
        } else {
            \$lead   = \$leadId;
            \$leadId = \$lead->getId();
        }

        if (null === \$lead || !\$lead->getId()) {
            if (method_exists(\$this, \x27postActionRedirect\x27)) {
                // set the return URL
                \$page      = \$this->getCurrentRequest()->getSession()->get(\$isPlugin ? \x27mautic.\x27.\$integration.\x27.page\x27 : \x27mautic.lead.page\x27, 1);
                \$returnUrl = \$this->generateUrl(\$isPlugin ? \x27mautic_plugin_timeline_index\x27 : \x27mautic_contact_index\x27, [\x27page\x27 => \$page]);

                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => [\x27page\x27 => \$page],
                        \x27contentTemplate\x27 => \$isPlugin ? \x27Mautic\\LeadBundle\\Controller\\LeadController::pluginIndexAction\x27 : \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \$isPlugin ? \x27#mautic_plugin_timeline_index\x27 : \x27#mautic_contact_index\x27,
                            \x27mauticContent\x27 => \x27leadTimeline\x27,
                        ],
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$leadId],
                            ],
                        ],
                    ]
                );
            }

            return \$this->notFound(\x27mautic.contact.error.notfound\x27);
        } elseif (!\$this->security->hasEntityAccess(
            \x27lead:leads:\x27.\$action.\x27own\x27,
            \x27lead:leads:\x27.\$action.\x27other\x27,
            \$lead->getPermissionUser()
        )
        ) {
            return \$this->accessDenied();
        }

        return \$lead;
    }

    /**
     * Returns leads the user has access to.
     *
     * @return array|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    protected function checkAllAccess(\$action, \$limit)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);

        // make sure the user has view access to leads
        \$repo = \$model->getRepository();

        // order by lastactive, filter
        \$leads = \$repo->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27l.date_identified\x27,
                            \x27expr\x27   => \x27isNotNull\x27,
                        ],
                    ],
                ],
                \x27oderBy\x27         => \x27r.last_active\x27,
                \x27orderByDir\x27     => \x27DESC\x27,
                \x27limit\x27          => \$limit,
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
            ]);

        if (null === \$leads) {
            return \$this->accessDenied();
        }

        foreach (\$leads as \$lead) {
            if (!\$this->security->hasEntityAccess(
                \x27lead:leads:\x27.\$action.\x27own\x27,
                \x27lead:leads:\x27.\$action.\x27other\x27,
                \$lead->getOwner()
            )
            ) {
                unset(\$lead);
            }
        }

        return \$leads;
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
        return "@bundles/LeadBundle/Controller/LeadAccessTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/LeadAccessTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/LeadAccessTrait.php");
    }
}
