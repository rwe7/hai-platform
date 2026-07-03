<?php

namespace humhub\modules\activities\data;

use humhub\modules\activities\models\Activity;
use Yii;

/**
 * Provides demo activity data for development and testing.
 */
class DemoActivities
{
    /**
     * @return Activity[]
     */
    public static function getAll(): array
    {
        return [
            new Activity(
                Yii::t('ActivitiesModule.base', 'Workshop: Gewaltfreie Kommunikation'),
                Yii::t('ActivitiesModule.base', 'Ein praxisorientierter Workshop zur Einführung in die Gewaltfreie Kommunikation nach Marshall Rosenberg.'),
                '2026-07-12',
                'fa-hands-helping',
            ),
            new Activity(
                Yii::t('ActivitiesModule.base', 'Sharing Circle'),
                Yii::t('ActivitiesModule.base', 'Offener Austausch in vertrauensvoller Runde. Wir teilen, was uns gerade bewegt.'),
                '2026-07-15',
                'fa-circle-notch',
            ),
            new Activity(
                Yii::t('ActivitiesModule.base', 'HAI-Lokal Köln'),
                Yii::t('ActivitiesModule.base', 'Regionaler Stammtisch für HAI-Interessierte und Erfahrene in Köln.'),
                '2026-07-19',
                'fa-map-marker-alt',
            ),
            new Activity(
                Yii::t('ActivitiesModule.base', 'Retreat: Lebendige Beziehungen'),
                Yii::t('ActivitiesModule.base', 'Einwöchiges Retreat zu Intimität, Verletzlichkeit und authentischer Begegnung.'),
                '2026-08-02',
                'fa-campground',
            ),
            new Activity(
                Yii::t('ActivitiesModule.base', 'Teamtreffen Orga-Kreis'),
                Yii::t('ActivitiesModule.base', 'Internes Planungstreffen des Organisationskreises für die Herbst-Saison.'),
                '2026-08-10',
                'fa-users',
            ),
        ];
    }
}
