<?php

class DashboardController
{
    private const PERIODES = [7, 30, 90, 365];

    public function index(): void
    {
        $periodeBrute = $_GET['periode'] ?? '30';
        $periode = is_string($periodeBrute) && ctype_digit($periodeBrute)
            ? (int) $periodeBrute
            : 30;
        if (!in_array($periode, self::PERIODES, true)) {
            $periode = 30;
        }

        $fuseau = new DateTimeZone('Indian/Antananarivo');
        $utc = new DateTimeZone('UTC');
        $aujourdhui = new DateTimeImmutable('today', $fuseau);
        $demain = $aujourdhui->modify('+1 day');

        if ($periode === 365) {
            $debut = $aujourdhui->modify('first day of this month')->modify('-11 months');
            $fin = $demain->modify('first day of next month');
            $formatPeriode = 'mois';
        } else {
            $debut = $aujourdhui->modify('-' . ($periode - 1) . ' days');
            $fin = $demain;
            $formatPeriode = 'jour';
        }

        $debutJourUtc = $aujourdhui->setTimezone($utc)->format('Y-m-d H:i:s');
        $debutDemainUtc = $demain->setTimezone($utc)->format('Y-m-d H:i:s');
        $debutPeriodeUtc = $debut->setTimezone($utc)->format('Y-m-d H:i:s');
        $finPeriodeUtc = $fin->setTimezone($utc)->format('Y-m-d H:i:s');

        // SQLite stocke les dates UTC; ce décalage regroupe les données selon le fuseau local.
        $decalageMinutes = (int) ($fuseau->getOffset($aujourdhui) / 60);
        $decalageSql = sprintf('%+d minutes', $decalageMinutes);

        $userId = currentRole() === 'admin' ? null : (int) $_SESSION['user']['id'];
        $modele = new DashboardModel();
        $biens = $modele->statistiquesBiens($userId, $debutJourUtc, $debutDemainUtc);
        $locations = $modele->statistiquesLocations($debutJourUtc, $debutDemainUtc);
        $alertes = $modele->alertes();

        $seriesBiens = $modele->creationsParPeriode(
            'biens', $userId, $debutPeriodeUtc, $finPeriodeUtc, $formatPeriode, $decalageSql
        );
        $seriesLocations = $modele->creationsParPeriode(
            'produit', null, $debutPeriodeUtc, $finPeriodeUtc, $formatPeriode, $decalageSql
        );

        $points = [];
        if ($formatPeriode === 'mois') {
            $curseur = $debut;
            while ($curseur < $fin) {
                $cle = $curseur->format('Y-m');
                $points[] = [
                    'cle' => $cle,
                    'libelle' => $curseur->format('m/Y'),
                    'biens' => $seriesBiens[$cle] ?? 0,
                    'locations' => $seriesLocations[$cle] ?? 0,
                ];
                $curseur = $curseur->modify('first day of next month');
            }
        } else {
            $curseur = $debut;
            while ($curseur < $fin) {
                $cle = $curseur->format('Y-m-d');
                $points[] = [
                    'cle' => $cle,
                    'libelle' => $curseur->format('d/m'),
                    'biens' => $seriesBiens[$cle] ?? 0,
                    'locations' => $seriesLocations[$cle] ?? 0,
                ];
                $curseur = $curseur->modify('+1 day');
            }
        }

        render('tableau_de_bord', [
            'titre' => t('dashboard.title'),
            'periode' => $periode,
            'biens' => $biens,
            'locations' => $locations,
            'alertes' => $alertes,
            'notificationsEnabled' => (int) ($_SESSION['notifications_enabled'] ?? 1) === 1,
            'points' => $points,
            'porteeBiens' => $userId === null ? 'tous les agents' : 'vos biens',
        ]);
    }
}
