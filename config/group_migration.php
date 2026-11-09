<?php

return [

    // Délai (en secondes) entre deux emails, pour ne pas saturer le SMTP.
    'delay_seconds' => 2,

    // Clé = valeur de group_registrations.group_type (groupes MS2030 d'origine).
    'groups' => [

        'human_capital' => [
            'old_group' => 'Jeunesse, Éducation et Emploi',
            'new_group' => 'Capital Humain et Travail',
            'new_group_en' => 'Human Capital & Work',
            'scope' => 'l’éducation et la formation, l’acquisition des compétences, l’employabilité et les transitions vers l’emploi, l’inclusion des NEETs (Not in Education, Employment & Training) et l’impulsion de la nouvelle génération des néo-NEETs (New Entrepreneurs, Educators & Transformers), l’entrepreneuriat et l’économie informelle',
        ],

        'gender_inclusion' => [
            'old_group' => 'Femmes, Travail Invisible et Sécurité Sociale',
            'new_group' => 'Genre, Inclusion et Capacités Diverses',
            'new_group_en' => 'Gender, Inclusion & Diverse Abilities',
            'scope' => 'l’autonomisation des femmes, l’inclusion des personnes en situation de handicap, la protection des travailleurs vulnérables, la reconnaissance du travail invisible et du travail de soin, et la justice intergénérationnelle',
        ],

        'health_social_protection' => [
            'old_group' => 'Vieillissement, Santé et Transitions Démographiques',
            'new_group' => 'Santé, Protection Sociale et Transitions Démographiques',
            'new_group_en' => 'Health, Social Protection & Demographic Transitions',
            'scope' => 'la santé publique, les systèmes de protection sociale, les dynamiques démographiques, le vieillissement, l’infertilité et la fécondité, et en anticipation, l’impact sur le bien-être des populations',
        ],

        'governance_democracy' => [
            'old_group' => 'Pacte National, Territoires et Engagement Citoyen',
            'new_group' => 'Gouvernance, Démocratie et Contrat Social',
            'new_group_en' => 'Governance, Democracy & the Social Contract',
            'scope' => 'la confiance dans les institutions et leur qualité, la participation démocratique et la redevabilité, le dialogue entre l’État et les citoyens, l’engagement civique et le volontariat des jeunes',
        ],

    ],

];