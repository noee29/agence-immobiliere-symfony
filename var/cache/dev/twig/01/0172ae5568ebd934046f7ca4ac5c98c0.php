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

/* User/mon_compte.html.twig */
class __TwigTemplate_3a96e5e55579329a9012f970b0f5dcab extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "User/mon_compte.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "User/mon_compte.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "User/mon_compte.html.twig", 1);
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

        yield "Mon compte - ImmoLille";
        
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
        <h1>Mon compte</h1>

        <!-- Messages de succès -->
        ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 10, $this->source); })()), "flashes", ["success"], "method", false, false, false, 10));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 11
            yield "            <div class=\"alert alert-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        yield "
        <!-- Informations personnelles -->
        <div class=\"card mb-4\">
            <div class=\"card-header bg-dark text-white\">
                <h2>Mes informations</h2>
            </div>
            <div class=\"card-body\">
                <p><strong>Prénom :</strong> ";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 20, $this->source); })()), "prenom", [], "any", false, false, false, 20), "html", null, true);
        yield "</p>
                <p><strong>Nom :</strong> ";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 21, $this->source); })()), "nom", [], "any", false, false, false, 21), "html", null, true);
        yield "</p>
                <p><strong>Email :</strong> ";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 22, $this->source); })()), "email", [], "any", false, false, false, 22), "html", null, true);
        yield "</p>
                <p><strong>Rôle :</strong> ";
        // line 23
        yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 23, $this->source); })()), "role", [], "any", false, false, false, 23) == 1)) ? ("Administrateur") : ("Utilisateur"));
        yield "</p>
            </div>
        </div>

        <!-- Liste des favoris -->
        <div class=\"card\">
            <div class=\"card-header bg-dark text-white\">
                <h2>Mes favoris</h2>
            </div>
            <div class=\"card-body\">
                ";
        // line 33
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["favoris"]) || array_key_exists("favoris", $context) ? $context["favoris"] : (function () { throw new RuntimeError('Variable "favoris" does not exist.', 33, $this->source); })())) > 0)) {
            // line 34
            yield "                    <div class=\"row\">
                        ";
            // line 35
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["favoris"]) || array_key_exists("favoris", $context) ? $context["favoris"] : (function () { throw new RuntimeError('Variable "favoris" does not exist.', 35, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["favori"]) {
                // line 36
                yield "                            <div class=\"col-md-4 mb-3\">
                                <div class=\"card h-100\">
                                    <img src=\"";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((("uploads/biens/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "bien", [], "any", false, false, false, 38), "slug", [], "any", false, false, false, 38)) . ".jpg")), "html", null, true);
                yield "\" class=\"card-img-top\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "bien", [], "any", false, false, false, 38), "titre", [], "any", false, false, false, 38), "html", null, true);
                yield "\" style=\"height: 150px; object-fit: cover;\" onerror=\"this.src='https://via.placeholder.com/150';\">
                                    <div class=\"card-body\">
                                        <h5 class=\"card-title\">
                                            <a href=\"";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens.show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "bien", [], "any", false, false, false, 41), "id", [], "any", false, false, false, 41), "slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "bien", [], "any", false, false, false, 41), "slug", [], "any", false, false, false, 41)]), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "bien", [], "any", false, false, false, 41), "titre", [], "any", false, false, false, 41), "html", null, true);
                yield "</a>
                                        </h5>
                                        <form method=\"post\" action=\"";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mon_compte_supprimer_favori", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["favori"], "id", [], "any", false, false, false, 43)]), "html", null, true);
                yield "\" onsubmit=\"return confirm('Voulez-vous vraiment retirer ce bien de vos favoris ?');\">
                                            <button type=\"submit\" class=\"btn btn-sm btn-danger\">
                                                <i class=\"fas fa-trash\"></i> Retirer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['favori'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            yield "                    </div>
                ";
        } else {
            // line 54
            yield "                    <p>Vous n'avez aucun bien en favori pour le moment. <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens");
            yield "\">Parcourez nos biens</a> pour en ajouter !</p>
                ";
        }
        // line 56
        yield "            </div>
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
        return "User/mon_compte.html.twig";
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
        return array (  206 => 56,  200 => 54,  196 => 52,  181 => 43,  174 => 41,  166 => 38,  162 => 36,  158 => 35,  155 => 34,  153 => 33,  140 => 23,  136 => 22,  132 => 21,  128 => 20,  119 => 13,  110 => 11,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon compte - ImmoLille{% endblock %}

{% block body %}
    <div class=\"container mt-5\">
        <h1>Mon compte</h1>

        <!-- Messages de succès -->
        {% for message in app.flashes('success') %}
            <div class=\"alert alert-success\">{{ message }}</div>
        {% endfor %}

        <!-- Informations personnelles -->
        <div class=\"card mb-4\">
            <div class=\"card-header bg-dark text-white\">
                <h2>Mes informations</h2>
            </div>
            <div class=\"card-body\">
                <p><strong>Prénom :</strong> {{ user.prenom }}</p>
                <p><strong>Nom :</strong> {{ user.nom }}</p>
                <p><strong>Email :</strong> {{ user.email }}</p>
                <p><strong>Rôle :</strong> {{ user.role == 1 ? 'Administrateur' : 'Utilisateur' }}</p>
            </div>
        </div>

        <!-- Liste des favoris -->
        <div class=\"card\">
            <div class=\"card-header bg-dark text-white\">
                <h2>Mes favoris</h2>
            </div>
            <div class=\"card-body\">
                {% if favoris|length > 0 %}
                    <div class=\"row\">
                        {% for favori in favoris %}
                            <div class=\"col-md-4 mb-3\">
                                <div class=\"card h-100\">
                                    <img src=\"{{ asset('uploads/biens/' ~ favori.bien.slug ~ '.jpg') }}\" class=\"card-img-top\" alt=\"{{ favori.bien.titre }}\" style=\"height: 150px; object-fit: cover;\" onerror=\"this.src='https://via.placeholder.com/150';\">
                                    <div class=\"card-body\">
                                        <h5 class=\"card-title\">
                                            <a href=\"{{ path('biens.show', {'id': favori.bien.id, 'slug': favori.bien.slug}) }}\">{{ favori.bien.titre }}</a>
                                        </h5>
                                        <form method=\"post\" action=\"{{ path('mon_compte_supprimer_favori', {'id': favori.id}) }}\" onsubmit=\"return confirm('Voulez-vous vraiment retirer ce bien de vos favoris ?');\">
                                            <button type=\"submit\" class=\"btn btn-sm btn-danger\">
                                                <i class=\"fas fa-trash\"></i> Retirer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                    </div>
                {% else %}
                    <p>Vous n'avez aucun bien en favori pour le moment. <a href=\"{{ path('biens') }}\">Parcourez nos biens</a> pour en ajouter !</p>
                {% endif %}
            </div>
        </div>
    </div>
{% endblock %}", "User/mon_compte.html.twig", "C:\\laragon\\Developpement\\agence_immo\\templates\\User\\mon_compte.html.twig");
    }
}
