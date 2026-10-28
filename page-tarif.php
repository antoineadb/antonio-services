<?php
/**
 * Template Name: Page Tarifs
 * Description: Page des tarifs d'Antonio — Services & Compagnie.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>


<main class="tarifs-page">
    <section class="tarifs-hero">
        <div class="tarifs-container">
            <p class="tarifs-eyebrow">Antonio — Services &amp; Compagnie</p>
            <h1>Des tarifs clairs, adaptés à vos besoins</h1>
            <p>Assistance informatique, dépannage, création de site web : chaque demande est étudiée simplement, avec un tarif annoncé avant le début de la prestation.</p>
        </div>
    </section>

    <section class="tarifs-section">
        <div class="tarifs-container">
            <h2>Assistance informatique</h2>
            <p class="tarifs-intro">Pour vous aider à utiliser, configurer, améliorer ou dépanner votre matériel informatique.</p>

            <div class="tarifs-grid">
                <article class="tarifs-card">
                    <h3>Intervention à l’heure</h3>
                    <p class="tarifs-price">50 € <small>/ heure</small></p>
                    <ul>
                        <li>Aide et conseils informatiques</li>
                        <li>Installation et configuration de logiciels ou périphériques</li>
                        <li>Diagnostic et dépannage logiciel</li>
                        <li>Accompagnement pour les usages numériques et les achats en ligne</li>
                    </ul>
                    <p class="tarifs-note">La durée estimée vous est indiquée avant l’intervention, dans la mesure du possible.</p>
                </article>

                <article class="tarifs-card">
                    <h3>Forfait matériel et système</h3>
                    <p class="tarifs-price">150 € <small>/ forfait indicatif</small></p>
                    <ul>
                        <li>Remplacement d’un disque dur ou SSD</li>
                        <li>Clonage du système lorsque cela est possible</li>
                        <li>Ajout de mémoire vive (RAM)</li>
                    </ul>
                    <p class="tarifs-note">Le forfait exact est confirmé après vérification de la configuration et du travail nécessaire. Le prix des pièces et composants n’est pas inclus.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="tarifs-section tarifs-section--soft">
        <div class="tarifs-container">
            <h2>Création de site web</h2>
            <p class="tarifs-intro">Un site conçu selon votre activité, vos objectifs et les fonctionnalités dont vous avez réellement besoin.</p>

            <div class="tarifs-grid">
                <article class="tarifs-card tarifs-single">
                    <h3>Site web personnalisé</h3>
                    <p class="tarifs-price">Tarif personnalisé</p>
                    <p>Chaque projet est différent. Le tarif est défini selon vos besoins, les fonctionnalités souhaitées et la complexité du site.</p>
                    <p>Nous prenons le temps d’échanger afin de trouver ensemble une solution adaptée à votre projet et à votre budget.</p>
                    <ul>
                        <li>Échange préalable sur votre projet</li>
                        <li>Définition du périmètre et des fonctionnalités</li>
                        <li>Proposition d’un devis détaillé avant le démarrage</li>
                    </ul>
                    <p class="tarifs-note">L’hébergement, le nom de domaine, les licences et services tiers éventuels sont précisés dans le devis selon le projet.</p>
                </article>

                <article class="tarifs-card">
                    <h3>Votre projet est particulier ?</h3>
                    <p>Vous avez besoin d’une évolution sur un site existant, d’une fonctionnalité spécifique ou vous ne savez pas encore quelle solution choisir ?</p>
                    <p>Parlons-en : je vous aiderai à définir une solution adaptée à votre besoin et à votre budget.</p>
                    <p class="tarifs-note">Aucun travail n’est engagé sans accord préalable sur la prestation et son prix.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="tarifs-section">
        <div class="tarifs-container">
            <h2>Compagnie, accompagnement et aide au quotidien</h2>
            <div class="tarifs-callout">
                <p>Une présence conviviale et une aide personnalisée pour vous simplifier la vie : sorties, promenades, courses, rendez-vous ou accompagnement dans vos activités quotidiennes.</p>
                <p class="tarifs-price">40 € <small>/ heure jusqu’à 2 heures incluses</small></p>
                <p class="tarifs-price">30 € <small>/ heure pour toute prestation de plus de 2 heures</small></p>
                <p class="tarifs-note">Pour toute prestation de plus de 2 heures, le tarif de 30 € par heure s’applique à l’ensemble de la prestation. Toute heure commencée est due.</p>
                <p class="tarifs-note">Les modalités de l’accompagnement et le tarif sont convenus ensemble avant la prestation. Les éventuels frais de déplacement ou dépenses liés aux sorties sont précisés à l’avance.</p>
            </div>
        </div>
    </section>

    <section class="tarifs-cta">
        <div class="tarifs-container">
            <h2>Parlons de votre besoin</h2>
            <p>Décrivez-moi votre projet ou votre problème. Je vous répondrai pour préciser la prestation, le délai et le tarif avant toute intervention.</p>
            <a class="button" href="<?php echo esc_url(home_url('/contact/')); ?>">Me contacter</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
