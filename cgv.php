<?php
$lang = $_GET['lang'] ?? 'fr';
$lang = in_array($lang, ['fr', 'en']) ? $lang : 'fr';

$texts = [
    'fr' => [
        'title' => 'Conditions Générales de Vente — Benjamin Louis',
        'h1' => 'Conditions Générales de Vente (CGV)',
        'switch_lang' => 'English version',
        'switch_link' => '?lang=en',
        's1_title' => '1. Objet et champ d\'application :',
        's1_text' => 'Les présentes CGV régissent les ventes de prestations de services de création et configuration technique de sites e-commerce réalisées par Benjamin Louis (EI) auprès de clients professionnels (B2B). Toute commande implique l\'acceptation sans réserve des présentes conditions.',
        's2_title' => '2. Prestations et Options :',
        's2_text' => 'La prestation de base comprend la livraison d\'une solution e-commerce clé en main en version mono-langue (français) au tarif de 990 € HT (1 188 € TTC). Des options complémentaires, notamment la configuration multilingue, peuvent être souscrites lors de la commande ou ultérieurement.',
        's3_title' => '3. Tarifs et Modalités de paiement :',
        's3_text' => 'Les prix sont indiqués en Euros HT et TTC. Le paiement s\'effectue au comptant lors de la commande par carte bancaire via la plateforme sécurisée Stripe ou par virement bancaire. L\'exécution de la prestation débute dès la validation du paiement.',
        's4_title' => '4. Droit de rétractation et Exécution immédiate :',
        's4_text' => 'Conformément aux dispositions du Code de la consommation applicables entre professionnels (B2B), et compte tenu du démarrage immédiat de la prestation à la demande expresse du client lors de la validation du formulaire, le client renonce expressément à son droit de rétractation.',
        's5_title' => '5. Obligations du client et Livraison :',
        's5_text' => 'Le client s\'engage à fournir l\'ensemble des éléments nécessaires à la réalisation du projet (textes, logos, visuels, accès nom de domaine) dans un délai raisonnable. Benjamin Louis s\'engage à contacter le client sous 24h ouvrées suivant la commande pour initier le déploiement.',
        's6_title' => '6. Responsabilité et Propriété :',
        's6_text' => 'Benjamin Louis est tenu à une obligation de moyens. La propriété des livrables et des accès est transférée au client à compter du paiement intégral de la commande.',
        's7_title' => '7. Clause de responsabilité du contenu :',
        's7_text' => 'Le Client est seul responsable de son contenu (textes, images, produits, tarifs, marques) publié sur sa boutique. La SARL Louis agit en qualité de simple prestataire technique et ne saurait être tenu responsable des contenus publiés par le Client.',
        's8_title' => '8. Légalité des produits et activités :',
        's8_text' => 'Le Client doit utliser la solution uniquement pour la vente de produits conformes à la réglementation en vigueur. Il est strictement interdit de vendre des produits illicites, contrefaits ou soumis à des restrictions spécifiques sans autorisation. En cas de signalement ou de relance administratif/judiciaire, la SARL Louis se réserve le droit de suspendre la boutique du client sans préavis ni indemnité.',
        's9_title' => '9. Obligations fiscales et légales du Client :',
        's9_text' => 'Le Client est seul responsable de la rédaction et de la conformité de ses propres mentions légales, CGV, politique de confidentialité, ainsi que de sa gestion comptable et fiscale (TVA, déclarations).',
        's10_title' => '10. Disponibilité du service (Limitation de responsabilité technique) :',
        's10_text' => 'La SARL Louis met en œuvre tous les moyens raisonnables pour assurer un accès au service (obligation de moyens). Sa responsabilité ne saurait être engagée en cas de maintenance, de force majeure ou de dysfonctionnement du réseau Internet.',
        's11_title' => '11. Droit applicable et Juridiction :',
        's11_text' => 'Les présentes CGV sont soumises au droit français. Tout litige relatif à leur interprétation ou leur exécution sera de la compétence exclusive des tribunaux du siège social de l\'éditeur.',
        's12_title' => '12. Titularité du Code Source :',
        's12_text' => 'Le Prestataire demeure le propriétaire exclusif  des droits de propriété intellectuelle relatifs à la plateforme logicielle, à son code source, son architecture technique et ses fonctionnalités.',
        's13_title' => '13. Concession de Licence :',
        's13_text' => 'La fourniture de la plateforme à 990 € HT octroie au Client une licence personnelle, non exclusive, non cessible et pour son propre compte. Le Client ne doit pas reproduire, reverse engineering ou revendre la plateforme logicielle sous sa forme originale.',
        's14_title' => '14. Propriété des Données Client :',
        's14_text' => 'Le Client conserve la pleine et entière propriété de ses données (fichiers produits, catalogue, base de données clients et données de commande).',
        's15_title' => '15. Frais Infrastructure et Obligations Légales Exclus :',
        's15_text' => 'Ne sont pas inclus dans le tarif de la prestation et restent à la charge exclusive du Client :
        - La souscription et le renouvellement du nom de domaine et du service hébergement.
        - Adhésion obligatoire à un organisme de médiation de la consommation (dans le cadre de la vente B2C).
        - Les frais de commission de transaction prélevés par la solution de paiement Stripe.',
        'back' => '← Retour au site'
    ],
    'en' => [
        'title' => 'General Terms of Sale — Benjamin Louis',
        'h1' => 'General Terms of Sale (CGV)',
        'switch_lang' => 'Version française',
        'switch_link' => '?lang=fr',
        's1_title' => '1. Purpose and Scope :',
        's1_text' => 'These General Terms govern the sale of e-commerce creation and technical setup services provided by Benjamin Louis (EI) to professional clients (B2B). Ordering implies unreserved acceptance of these terms.',
        's2_title' => '2. Services and Options :',
        's2_text' => 'The base service includes the delivery of a turn-key single-language (French) e-commerce solution at €990 excl. VAT (€1,188 incl. VAT). Additional options, including multi-language configuration, can be purchased during checkout or later.',
        's3_title' => '3. Pricing and Payment Terms :',
        's3_text' => 'Prices are stated in Euros (excl. and incl. VAT). Payment is due in full at checkout via credit card through the secure Stripe platform or by bank transfer. Service execution starts immediately upon payment validation.',
        's4_title' => '4. Right of Withdrawal and Immediate Execution :',
        's4_text' => 'In accordance with consumer and commercial laws applicable to B2B transactions, and given that service execution begins immediately upon the client\'s express request at checkout, the client expressly waives any right of withdrawal.',
        's5_title' => '5. Client Obligations and Delivery :',
        's5_text' => 'The client agrees to provide all necessary assets (texts, logos, images, domain access) in a timely manner. Benjamin Louis commits to contacting the client within 24 business hours following the order to initiate deployment.',
        's6_title' => '6. Liability and Ownership :',
        's6_text' => 'Benjamin Louis operates under an obligation of means. Ownership of deliverables and credentials is transferred to the client upon full payment.',
        's7_title' => '7. Content Liability Clause :',
        's7_text' => 'The Client is solely responsible for the content (text, images, products, pricing, trademarks) published on their store. SARL Louis acts merely as a technical service provider and cannot be held liable for content published by the Client.',
        's8_title' => '8. Legality of Products and Activities :',
        's8_text' => 'The Client must use the solution exclusively for the sale of products that comply with applicable regulations. It is strictly prohibited to sell illicit or counterfeit goods, or products subject to specific restrictions without proper authorization. In the event of a report or administrative/legal inquiry, SARL Louis reserves the right to suspend the Client’s store without prior notice or compensation.',
        's9_title' => '9. Client’s Tax and Legal Obligations :',
        's9_text' => 'The Client is solely responsible for drafting and ensuring the compliance of their own legal notices, terms and conditions of sale (T&Cs), and privacy policy, as well as for managing their own accounting and tax obligations (VAT, tax filings).',
        's10_title' => '10. Service Availability (Limitation of Technical Liability) :',
        's10_text' => 'SARL Louis employs all reasonable means to ensure access to the service (an "obligation of means"). It shall not be held liable in the event of maintenance, *force majeure*, or malfunctions within the Internet network.','s11_title' => '11. Applicable Law and Jurisdiction',
        's11_title' => '11. Applicable Law and Jurisdiction :',
        's11_text' => 'These terms are governed by French law. Any dispute shall fall under the exclusive jurisdiction of the competent courts of the publisher\'s registered address.',
        's12_title' => '12. Ownership of Source Code :',
        's12_text' => 'The Service Provider remains the exclusive owner of the intellectual property rights relating to the software platform, its source code, its technical architecture, and its functionalities.',
        's13_title' => '13. Grant of License :',
        's13_text' => 'The provision of the platform for €990 (excl. tax) grants the Client a personal, non-exclusive, non-transferable license for their own use. The Client may not reproduce, reverse engineer, or resell the software platform in its original form.',
        's14_title' => '14. Ownership of Client Data :',
        's14_text' => 'The Client retains full and complete ownership of their data (product files, catalog, customer database, and order data).',
        's15_title' => '15. Infrastructure Costs and Legal Obligations Excluded :',
        's15_text' => 'The following are not included in the service fee and remain the sole responsibility of the Client:
        - Subscription to and renewal of the domain name and hosting service. 
        - Mandatory membership in a consumer mediation body (in the context of B2C sales). 
        - Transaction commission fees charged by the payment solution provider, Stripe.',
        'back' => '← Back to website'
    ]
];

$t = $texts[$lang];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['title'] ?></title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; line-height: 1.6; color: #2d3748; max-width: 900px; margin: 0 auto; padding: 40px 20px; }
        .lang-switch { text-align: right; margin-bottom: 20px; }
        .lang-switch a { background: #edf2f7; padding: 6px 12px; border-radius: 6px; font-size: 0.9rem; font-weight: bold; color: #2b6cb0; text-decoration: none; }
        h1 { color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        h2 { color: #2b6cb0; margin-top: 30px; }
        a { color: #2b6cb0; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="lang-switch">
        <a href="<?= $t['switch_link'] ?>"><?= $t['switch_lang'] ?></a>
    </div>

    <h1><?= $t['h1'] ?></h1>

    <h2><?= $t['s1_title'] ?></h2>
    <p><?= $t['s1_text'] ?></p>

    <h2><?= $t['s2_title'] ?></h2>
    <p><?= $t['s2_text'] ?></p>

    <h2><?= $t['s3_title'] ?></h2>
    <p><?= $t['s3_text'] ?></p>

    <h2><?= $t['s4_title'] ?></h2>
    <p><?= $t['s4_text'] ?></p>

    <h2><?= $t['s5_title'] ?></h2>
    <p><?= $t['s5_text'] ?></p>

    <h2><?= $t['s6_title'] ?></h2>
    <p><?= $t['s6_text'] ?></p>

    <h2><?= $t['s7_title'] ?></h2>
    <p><?= $t['s7_text'] ?></p>

    <h2><?= $t['s8_title'] ?></h2>
    <p><?= $t['s8_text'] ?></p>

    <h2><?= $t['s9_title'] ?></h2>
    <p><?= $t['s9_text'] ?></p>
    
    <h2><?= $t['s10_title'] ?></h2>
    <p><?= $t['s10_text'] ?></p>

    <h2><?= $t['s11_title'] ?></h2>
    <p><?= $t['s11_text'] ?></p>

    <h2><?= $t['s12_title'] ?></h2>
    <p><?= $t['s12_text'] ?></p>

    <h2><?= $t['s13_title'] ?></h2>
    <p><?= $t['s13_text'] ?></p>

    <h2><?= $t['s14_title'] ?></h2>
    <p><?= $t['s14_text'] ?></p>

    <h2><?= $t['s15_title'] ?></h2>
    <p><?= $t['s15_text'] ?></p>

    <p style="margin-top: 40px;"><a href="index.html"><?= $t['back'] ?></a></p>

</body>
</html>