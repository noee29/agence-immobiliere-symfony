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

/* security/register.html.twig */
class __TwigTemplate_88d0cd854a46c605688c7d1c61722455 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/register.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "security/register.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Inscription";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <div class=\"container mt-5\">
        <div class=\"row justify-content-center\">
            <div class=\"col-md-6\">
                <div class=\"card shadow-sm\">
                    <div class=\"card-header bg-success text-white text-center\">
                        <h2>Inscription</h2>
                    </div>
                    <div class=\"card-body\">
                        <form method=\"post\" action=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("register");
        yield "\">
                            <div class=\"mb-3\">
                                <label for=\"prenom\" class=\"form-label\">Prénom</label>
                                <input type=\"text\" class=\"form-control\" id=\"prenom\" name=\"prenom\" placeholder=\"Entrez votre prénom\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"nom\" class=\"form-label\">Nom</label>
                                <input type=\"text\" class=\"form-control\" id=\"nom\" name=\"nom\" placeholder=\"Entrez votre nom\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"email\" class=\"form-label\">Adresse email</label>
                                <input type=\"email\" class=\"form-control\" id=\"email\" name=\"email\" placeholder=\"Entrez votre email\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"password\" class=\"form-label\">Mot de passe</label>
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\" placeholder=\"Choisissez un mot de passe\" required>
                            </div>
                            <div class=\"d-grid\">
                                <button type=\"submit\" class=\"btn btn-success\">S'inscrire</button>
                            </div>
                        </form>
                        <p class=\"text-center mt-3\">
                            Déjà un compte ? <a href=\"";
        // line 36
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
        yield "\">Connectez-vous ici</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "security/register.html.twig";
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
        return array (  135 => 36,  110 => 14,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Inscription{% endblock %}

{% block body %}
    <div class=\"container mt-5\">
        <div class=\"row justify-content-center\">
            <div class=\"col-md-6\">
                <div class=\"card shadow-sm\">
                    <div class=\"card-header bg-success text-white text-center\">
                        <h2>Inscription</h2>
                    </div>
                    <div class=\"card-body\">
                        <form method=\"post\" action=\"{{ path('register') }}\">
                            <div class=\"mb-3\">
                                <label for=\"prenom\" class=\"form-label\">Prénom</label>
                                <input type=\"text\" class=\"form-control\" id=\"prenom\" name=\"prenom\" placeholder=\"Entrez votre prénom\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"nom\" class=\"form-label\">Nom</label>
                                <input type=\"text\" class=\"form-control\" id=\"nom\" name=\"nom\" placeholder=\"Entrez votre nom\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"email\" class=\"form-label\">Adresse email</label>
                                <input type=\"email\" class=\"form-control\" id=\"email\" name=\"email\" placeholder=\"Entrez votre email\" required>
                            </div>
                            <div class=\"mb-3\">
                                <label for=\"password\" class=\"form-label\">Mot de passe</label>
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\" placeholder=\"Choisissez un mot de passe\" required>
                            </div>
                            <div class=\"d-grid\">
                                <button type=\"submit\" class=\"btn btn-success\">S'inscrire</button>
                            </div>
                        </form>
                        <p class=\"text-center mt-3\">
                            Déjà un compte ? <a href=\"{{ path('login') }}\">Connectez-vous ici</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
{% endblock %}", "security/register.html.twig", "C:\\laragon\\Developpement\\agence_immo\\templates\\security\\register.html.twig");
    }
}
