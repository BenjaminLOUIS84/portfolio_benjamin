<?php
require_once __DIR__ . '/config.php';

?>
<!DOCTYPE html>
<html lang="fr" style="height: auto !important; overflow-y: auto !important;">
<head>
    <meta charset="utf-8">
    <title>Solution E-commerce Clé en Main — 990€ HT | Benjamin Louis</title>
    <meta name="description" content="Obtenez votre boutique en ligne professionnelle clé en main pour 990€ HT. Déploiement rapide et paiement sécurisé.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="style.css">-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="canonical" href="https://benjaminlouis.eu/solution.php">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
        "@type": "Service",
        "name": "Création de Boutique E-commerce Clé en Main",
        "provider": {
            "@type": "Organization",
            "@id": "https://benjaminlouis.eu/#business",
            "name": "Benjamin Louis - Développeur Web & E-Commerce",
            "url": "https://benjaminlouis.eu/solution.php"
        },
        "logo": "https://benjaminlouis.eu/images/logoBenjaminLouis.png",
      "image": "https://benjaminlouis.eu/images/logoBenjaminLouis.png",
      "description": "Création de boutiques en ligne clé en main et sites vitrines sur-mesure sans abonnement.",
      
      "founder": {
        "@type": "Person",
        "name": "Benjamin Louis",
        "sameAs": [
          "https://www.linkedin.com/in/benjamin-louis-a7965519b",
          "https://github.com/BenjaminLOUIS84"
        ]
      },
        "offers": {
            "@type": "Offer",
            "price": "990.00",
            "priceCurrency": "EUR"
        }
        }
    
      ]
    }
    </script>
    <!-- Open Graph -->
    <meta property="og:title" content="Solution E-commerce Clé en Main – 990€ HT | Benjamin Louis">
    <meta property="og:description" content="Obtenez votre boutique en ligne professionnelle clé en main, sans abonnement, avec paiement sécurisé et gestion simplifiée.">
    <meta property="og:url" content="https://benjaminlouis.eu/solution.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Benjamin Louis">
    <meta property="og:image" content="https://benjaminlouis.eu/images/logoBenjaminLouis.png">
    <meta property="og:image:alt" content="Solution E-commerce Clé en Main – 990€ HT par Benjamin Louis">
    <meta property="og:locale" content="fr_FR">
       
</head>

<body style="height: auto !important; overflow-y: auto !important; background-color: #f4f6f9 !important; color: #1a202c !important; font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 0;">

<div style="max-width: 1200px; margin: 0 auto; padding: 15px;">

    <!-- En-tête -->
    <header style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
        
        <div class="lang-switch">
            <button id="lang-btn" onclick="toggleLanguage()">🇬🇧 EN</button>
        </div>
        
        <nav>
            <a href="https://benjaminlouis.eu/index.html" style="color: #2b6cb0; text-decoration: none; font-weight: bold; margin-right: 15px;" data-fr="Accueil" data-en="Home">Accueil</a>
            <a href="https://benjaminlouis.eu/a-propos.html" style="color: #2b6cb0; text-decoration: none; font-weight: bold; margin-right: 15px;"  data-fr="A propos" data-en="About">À propos</a>
            <a href="https://benjaminlouis.eu/portfolio.html" style="color: #2b6cb0; text-decoration: none; font-weight: bold; margin-right: 15px;" data-fr="Portfolio" data-en="Portfolio">Portfolio</a>
        </nav>
    </header>

    <!-- Titre -->
    <main style="padding: 20px 0;">
        <section style="text-align: center; margin-bottom: 30px;">
            <h1 data-fr="Votre Boutique E-commerce Clé en Main" data-en="Your turnkey e-commerce store" style="color: #1a202c !important; font-size: 1.8rem; margin-bottom: 10px;">Votre Boutique E-commerce Clé en Main</h1>
            <p data-fr="Une solution complète et prête à vendre pour 990 € HT" data-en="A complete, ready-to-sell solution for 990 € HT" style="color: #4a5568 !important; font-size: 1.1rem; margin: 0;">
                Une solution complète et prête à vendre pour <strong>990 € HT</strong>.
            </p>
        </section>

        <!-- Formulaire isolé -->
        <section style="max-width: 500px; margin: 0 auto; background: #ffffff !important; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
            <h2 data-fr="Commander votre solution" data-en="Order your solution" style="color: #1a202c !important; text-align: center; margin-top: 0; margin-bottom: 20px; font-size: 1.3rem;">Commander votre solution</h2>
           
            <form action="checkout.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <label data-fr="Nom complet ou Société *" data-en="Full Name or Company *" for="client_nom" style="display: block; color: #2d3748 !important; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px;">Nom complet ou Société *</label>
                    <input type="text" id="client_nom" name="client_nom" required placeholder="Ex: Jean Dupont" style="width: 100%; padding: 10px; background: #fff !important; color: #000 !important; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 0.95rem;">
                </div>

                <div>
                    <label data-fr="Adresse E-mail *" data-en="Email Address *" for="client_email" style="display: block; color: #2d3748 !important; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px;">Adresse E-mail *</label>
                    <input type="email" id="client_email" name="client_email" required placeholder="jean@exemple.fr" style="width: 100%; padding: 10px; background: #fff !important; color: #000 !important; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 0.95rem;">
                </div>

                <div>
                    <label data-fr="Nom de domaine souhaité" data-en="Desired Domain Name *" for="domaine_souhaite" style="display: block; color: #2d3748 !important; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px;">Nom de domaine souhaité</label>
                    <input type="text" id="domaine_souhaite" name="domaine_souhaite" style="width: 100%; padding: 10px; background: #fff !important; color: #000 !important; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 0.95rem;">
                

                <!-- Option Multilingue (Upsell) -->
                <div style="background: #f7fafc; margin-top:10px; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; flex-start cursor: pointer; font-weight: bold; color: #2d3748;">
                        <input type="checkbox" id="opt_multilingue" name="opt_multilingue" value="1" onchange="updateTotal()" value="1" style="margin-right: 10px; transform: scale(1.2);">
                        <span data-fr="Ajouter l'option Pack International (Boutique multilingue FR/EN)" data-en="Add the International Pack option (Multilingual store FR/EN)">
                            Ajouter l'option Pack International (Boutique multilingue FR/EN)
                            
                        </span>
                    </label>
                    <p data-fr="Configuration complète d'une seconde langue pour toucher des clients à l'international (+290 € HT)." data-en="Full setup of a second language to reach international clients (+€290 excl. tax)." style="margin: 5px 0 0 28px; font-size: 0.88rem; color: #718096;">
                        Configuration complète d'une seconde langue pour toucher des clients à l'international (+290 € HT).
                    </p>
                </div>

                <div style="margin-top: 5px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; color: #4a5568 !important; font-size: 0.85rem; line-height: 1.4; cursor: pointer;">
                        <input type="checkbox" name="cgv_acceptees" value="1" required style="margin-top: 3px; width: 16px; height: 16px;">
                        <span data-fr="J'accepte les et je demande l'exécution immédiate du service, renonçant expressément à mon droit de rétractation." data-en="I accept the terms and conditions and request immediate performance of the service, expressly waiving my right of withdrawal.">
                            J'accepte les <a href="cgv.php" data-fr="Conditions Générales de Vente" data-en="General Terms and Conditions" target="_blank" style="color: #3182ce;">Conditions Générales de Vente</a> et je demande l'exécution immédiate du service, renonçant expressément à mon droit de rétractation.
                        </span>
                    </label>
                </div>

                <button type="submit" id="submit-btn" data-fr="Procéder au paiement (990 € HT / 1188 € TTC)" data-en="Proceed with payment (990 € HT / 1188 € TTC)" style="width: 100%; padding: 12px; background: #3182ce; color: #ffffff; font-weight: bold; font-size: 1rem; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
                    Procéder au paiement (990 € HT / 1188 € TTC)
                </button>
            </form>

            <div style="background: #f7fafc; margin-top: 15px; padding: 18px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px; text-align: left; font-size: 14px; line-height: 1.5; color: #4a5568;">
                <h4 style="margin-top: 0; margin-bottom: 8px; color: #2d3748; font-size: 15px; font-weight: 600;"
                    data-fr="Informations importantes – Prestations et frais annexes"
                    data-en="Important information – Services and additional fees">
                    Informations importantes – Prestations et frais annexes
                </h4>

                <p style="margin-bottom: 10px;"
                data-fr="Le montant de 990,00 € HT couvre l'intégralité de la licence du logiciel, du paramétrage, de l'intégration de la solution de paiement Stripe et de la mise en service. Afin de vous garantir la pleine propriété de vos outils, certains frais de fonctionnement restent à la charge directe du Client :"
                data-en="The amount of €990.00 (excl. tax) covers the full software license, system configuration, integration of the Stripe payment solution, and the launch. To ensure you maintain full ownership, certain operating costs remain the direct responsibility of the Client:">
                Le montant de 990,00 € HT couvre l'intégralité de la licence du logiciel, du paramétrage, de l'intégration de la solution de paiement Stripe et de la mise en service. Afin de vous garantir la pleine propriété de vos outils, certains frais de fonctionnement restent à la charge directe du Client :
                </p>

                <ul style="margin: 0; padding-left: 20px;">
                    <li style="margin-bottom: 6px;"
                        data-fr="Nom de domaine et Hébergement Web : Souscription annuelle obligatoire de votre nom de domaine (coût estimé : entre 8 € et 15 € HT / an). L'hébergement web est entièrement inclus et géré sur nos serveurs en France."
                        data-en="Mandatory annual subscription for your domain name (estimated cost: between €8 and €15 excl. tax per year). Web hosting is fully included and managed on our servers in France.">
                        <strong>Nom de domaine et Hébergement Web :</strong> Souscription annuelle obligatoire de votre nom de domaine (coût estimé : entre 8 € et 15 € HT / an). L'hébergement web est entièrement inclus et géré sur nos serveurs en France.
                    </li>
                    <li style="margin-bottom: 6px;"
                        data-fr="Médiation de la consommation : En application des articles L.612-1 et suivants du Code de la consommation, l'adhésion à un dispositif de médiation agréé est obligatoire pour toute vente aux particuliers (coût estimé : à partir de 30 € HT / an)."
                        data-en="Consumer Mediation: In accordance with Articles L.612-1 et seq. of the French Consumer Code, subscription to an approved consumer mediation service is mandatory for B2C sales (estimated cost: from €30 excl. tax per year).">
                        <strong>Médiation de la consommation :</strong> En application des articles L.612-1 et suivants du Code de la consommation, l'adhésion à un dispositif de médiation agréé est obligatoire pour toute vente aux particuliers (coût estimé : à partir de 30 € HT / an).
                    </li>
                    <li style="margin-bottom: 0;"
                        data-fr="Frais de transaction Stripe : Commissions de traitement prélevées directement par la plateforme de paiement selon ses tarifs en vigueur."
                        data-en="Stripe Transaction Fees: Processing commissions charged directly by the payment platform, in accordance with its current fee schedule.">
                        <strong>Frais de transaction Stripe :</strong> Commissions de traitement prélevées directement par la plateforme de paiement selon ses tarifs en vigueur.
                    </li>
                </ul>

            </div>

        </section>
        <br><a href="https://benjaminlouis.eu/index.html" data-fr="Retour" data-en="Back" class="badge"><strong>Retour</strong></a><br>
    </main>

    <!-- Pied de page -->
    <footer style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; font-size: 0.85rem; color: #718096;">
        <!--<div style="margin-bottom: 10px;">
            <a href="#" style="color: #4a5568; margin: 0 5px;"><i class="fab fa-facebook"></i></a>
            <a href="#" style="color: #4a5568; margin: 0 5px;"><i class="fab fa-youtube"></i></a>
        </div>-->
        <div>
            <a href="https://benjaminlouis.eu/mentions.php" data-fr="Mentions légales"
                data-en="Legal notices" style="color: #4a5568; text-decoration: none; margin: 0 5px;">Mentions Légales</a> |
            <a href="https://benjaminlouis.eu/cgv.php" data-fr="Conditions Générales de Ventes" data-en="General Terms and Conditions" style="color: #4a5568; text-decoration: none; margin: 0 5px;">Conditions Générales de Vente</a>
        </div>
    </footer>
    <div id="info">
        <div class="pied">
          <figure>
            <a href="https://benjaminlouis.eu/index.html"><img class="size" src="images/logoBenjaminLouis.png"
                alt="Logo Benjamin Louis"></a>
          </figure>
          <div class="reseaux">
            <a href="https://www.linkedin.com/in/benjamin-louis-a7965519b" target="_blank"
              rel="noopener noreferrer"><img class="ico" src="images/linkedin.jpg" alt="LinkedIn"></a>
            <a href="https://www.github.com/BenjaminLOUIS84" target="_blank" rel="noopener noreferrer"><img class="ico"
                src="images/github.jpg" alt="GitHub"></a>
          </div>
        </div>
      </div>

</div>
<script>
    let currentLang = localStorage.getItem('lang') || 'fr';

    function applyLanguage(lang) {
      currentLang = lang;
      localStorage.setItem('lang', lang);
      document.documentElement.lang = lang;

      const langBtn = document.getElementById('lang-btn');
      if (langBtn) {
        langBtn.textContent = lang === 'fr' ? '🇬🇧 EN' : '🇫🇷 FR';
      }

      document.querySelectorAll('[data-fr][data-en]').forEach((el) => {
        el.textContent = el.getAttribute(`data-${lang}`);
      });
    }

    function toggleLanguage() {
      applyLanguage(currentLang === 'fr' ? 'en' : 'fr');
    }

    document.addEventListener('DOMContentLoaded', () => {
      applyLanguage(currentLang);
    });
  </script>
  <script src="https://benjaminlouis.eu/js/script.js"></script>
<script>
    function updateTotal() {
        var chk = document.getElementById('opt_multilingue');
        var btn = document.getElementById('submit-btn');
    
        if (!btn) return;

        if (chk && chk.checked) {
            btn.innerHTML = 'Procéder au paiement (1280 € HT / 1536 € TTC)';
        } else {
            btn.innerHTML = 'Procéder au paiement (990 € HT / 1188 € TTC)';
        }
    }

    // Lancer au chargement pour synchroniser
    document.addEventListener('DOMContentLoaded', updateTotal);
</script>

</body>
</html>