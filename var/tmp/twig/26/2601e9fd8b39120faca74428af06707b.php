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

/* @bundles/AssetBundle/EventListener/FormSubscriber.php */
class __TwigTemplate_628ac067b076a6d06d147daad01c1599 extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Doctrine\\ORM\\NonUniqueResultException;
use Doctrine\\ORM\\NoResultException;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Form\\Type\\FormSubmitActionDownloadFileType;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\FormEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FormSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AssetModel \$assetModel,
        protected TranslatorInterface \$translator,
        private AnalyticsHelper \$analyticsHelper,
        private AssetsHelper \$assetsHelper,
        private ThemeHelperInterface \$themeHelper,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_ON_BUILD                 => [\x27onFormBuilder\x27, 0],
            FormEvents::ON_EXECUTE_SUBMIT_ACTION      => [
                [\x27onFormSubmitActionAssetDownload\x27, 0],
                [\x27onFormSubmitActionDownloadFile\x27, 0],
            ],
        ];
    }

    /**
     * Add a lead generation action to available form submit actions.
     */
    public function onFormBuilder(FormBuilderEvent \$event): void
    {
        \$event->addSubmitAction(\x27asset.download\x27, [
            \x27group\x27              => \x27mautic.asset.actions\x27,
            \x27label\x27              => \x27mautic.asset.asset.submitaction.downloadfile\x27,
            \x27description\x27        => \x27mautic.asset.asset.submitaction.downloadfile_descr\x27,
            \x27formType\x27           => FormSubmitActionDownloadFileType::class,
            \x27formTypeCleanMasks\x27 => [\x27message\x27 => \x27html\x27],
            \x27eventName\x27          => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27           => \x27@MauticAsset/Action/asset.html.twig\x27,
        ]);
    }

    public function onFormSubmitActionAssetDownload(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27asset.download\x27)) {
            return;
        }

        \$properties = \$event->getAction()->getProperties();
        \$assetId    = \$properties[\x27asset\x27];
        \$categoryId = \$properties[\x27category\x27] ?? null;
        \$asset      = null;

        if (null !== \$assetId) {
            \$asset = \$this->assetModel->getEntity(\$assetId);
        } elseif (null !== \$categoryId) {
            try {
                \$asset = \$this->assetModel->getRepository()->getLatestAssetForCategory(\$categoryId);
            } catch (NoResultException|NonUniqueResultException) {
                \$asset = null;
            }
        }

        if (\$asset instanceof Asset && \$asset->isPublished()) {
            \$event->setPostSubmitCallback(\x27asset.download_file\x27, [
                \x27eventName\x27 => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
                \x27form\x27      => \$event->getAction()->getForm(),
                \x27asset\x27     => \$asset,
                \x27message\x27   => \$properties[\x27message\x27] ?? \x27\x27,
            ]);
        }
    }

    public function onFormSubmitActionDownloadFile(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27asset.download_file\x27)) {
            return;
        }

        /*
         * No further actions can run after this, as we need to send the
         * download response to the client.
         */
        \$event->stopPropagation();

        /**
         * @var Form   \$form
         * @var Asset  \$asset
         * @var string \$message
         * @var bool   \$messengerMode
         */
        [
            \x27form\x27          => \$form,
            \x27asset\x27         => \$asset,
            \x27message\x27       => \$message,
            \x27messengerMode\x27 => \$messengerMode,
        ]    = \$event->getPostSubmitCallback(\x27asset.download_file\x27);

        \$url = \$this->assetModel->generateUrl(\$asset, true, [
            \x27lead\x27    => \$event->getLead() ? \$event->getLead()->getId() : null,
            \x27channel\x27 => [\x27form\x27 => \$form->getId()],
        ]).\x27&stream=0\x27;

        if (\$messengerMode) {
            \$event->setPostSubmitResponse([\x27download\x27 => \$url]);

            return;
        }

        \$msg = \$message.\$this->translator->trans(\x27mautic.asset.asset.submitaction.downloadfile.msg\x27, [
            \x27%url%\x27 => \$url,
        ]);

        \$analytics = \$this->analyticsHelper->getCode();

        if (!empty(\$analytics)) {
            \$this->assetsHelper->addCustomDeclaration(\$analytics);
        }

        \$event->setPostSubmitResponse(new Response(
            \$this->themeHelper->renderThemeTemplate(
                \$this->themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$this->coreParametersHelper->get(\x27theme\x27).\x27/html/message.html.twig\x27),
                [
                    \x27message\x27  => \$msg,
                    \x27type\x27     => \x27notice\x27,
                    \x27template\x27 => \$this->coreParametersHelper->get(\x27theme\x27),
                ]
            )
        ));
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
        return "@bundles/AssetBundle/EventListener/FormSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/FormSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/FormSubscriber.php");
    }
}
