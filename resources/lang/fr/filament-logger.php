<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Paramètres',
    'nav.log.label' => 'Journal d\'activités',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'nav.export_presets.label' => 'Préréglages d\'export',
    'resource.label.export_preset' => 'Préréglage d\'export',
    'resource.label.export_presets' => 'Préréglages d\'export',
    'resource.label.log' => 'Journal d\'activité',
    'resource.label.logs' => 'Journal d\'activités',
    'resource.label.user' => 'Utilisateur',
    'resource.label.subject' => 'Sujet',
    'resource.label.subject_type' => 'Type de sujet',
    'resource.label.description' => 'Description',
    'resource.label.type' => 'Type',
    'resource.label.event' => 'Événement',
    'resource.label.logged_at' => 'Enregistré à',
    'resource.label.search' => 'Recherche',
    'resource.placeholder.search' => 'Rechercher par description, sujet, utilisateur ou tags',
    'resource.label.properties' => 'Propriétés',
    'resource.label.old' => 'Ancien',
    'resource.label.new' => 'Nouveau',
    'resource.label.old_value' => 'Ancienne valeur',
    'resource.label.new_value' => 'Nouvelle valeur',
    'resource.label.properties_hint' => 'Peut être une clé ou une valeur',
    'resource.label.old_attributes' => 'Ancien attribut ou ancienne valeur : ',
    'resource.label.new_attributes' => 'Nouvel attribut ou nouvelle valeur : ',
    'resource.label.changes' => 'Modifications',
    'resource.label.risk' => 'Risque',
    'resource.label.date_preset' => 'Période prédéfinie',

    /*
    |--------------------------------------------------------------------------
    | Change Details
    |--------------------------------------------------------------------------
    */

    'diff.identical' => 'Valeur identique avant et après : :count',
    'diff.omitted' => 'Champs non affichés : :count',

    /*
    |--------------------------------------------------------------------------
    | Risk Levels
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Élevé',
    'risk.medium' => 'Moyen',
    'risk.low' => 'Faible',

    /*
    |--------------------------------------------------------------------------
    | Review Actions
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Guides d\'analyse',
    'action.export' => 'Exporter',
    'action.export_csv' => 'Exporter en CSV',
    'action.export_json' => 'Exporter en JSON',
    'action.export_csv_preset' => 'Exporter en CSV (préréglage)',
    'action.export_json_preset' => 'Exporter en JSON (préréglage)',
    'action.save_export_preset' => 'Enregistrer le préréglage d\'export',

    /*
    |--------------------------------------------------------------------------
    | Shared Field Labels
    |--------------------------------------------------------------------------
    */

    'field.preset' => 'Préréglage',
    'field.key' => 'Clé',
    'field.label' => 'Libellé',
    'field.icon' => 'Icône',
    'field.columns' => 'Colonnes',
    'field.created' => 'Créé le',

    /*
    |--------------------------------------------------------------------------
    | Queued Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export mis en file d\'attente',
    'export.queued_body' => 'Votre export est en cours de génération. Vous serez averti lorsqu\'il sera prêt.',
    'export.ready_title' => 'Votre export d\'activité est prêt',
    'export.ready_body' => 'Lignes exportées : :rows.',
    'export.failed_title' => 'Échec de l\'export d\'activité',
    'export.failed_body' => 'L\'export n\'a pas pu être généré. Consultez le journal de l\'application pour plus de détails.',
    'export.download' => 'Télécharger',

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Aperçu de l\'activité',
    'widget.overview.total' => 'Activité totale',
    'widget.overview.total_description' => ':days derniers jours',
    'widget.overview.high_risk' => 'Risque élevé',
    'widget.overview.high_risk_description' => 'Actions à haut risque détectées',
    'widget.overview.failed_logins' => 'Connexions échouées',
    'widget.overview.failed_logins_description' => 'Échecs d\'authentification',
    'widget.overview.unique_actors' => 'Acteurs uniques',
    'widget.overview.unique_actors_description' => 'Nombre d\'auteurs distincts enregistrés',
    'widget.trend.heading' => 'Tendance de l\'activité',
    'widget.high_risk.heading' => 'Actions à haut risque',
    'widget.top_events.heading' => 'Événements les plus fréquents',
    'widget.top_users.heading' => 'Utilisateurs les plus actifs',
];
