<?php

class UserPreferenceController
{
    public function show(): void
    {
        $preferences = (new UserPreferenceModel())->trouver($this->userId());
        render('preferences', [
            'titre' => t('preferences.title'),
            'language' => $preferences['language'],
            'notificationsEnabled' => (int) $preferences['notifications_enabled'] === 1,
            'errors' => [],
        ]);
    }

    public function update(): void
    {
        $language = $_POST['language'] ?? null;
        $notifications = $_POST['notifications_enabled'] ?? '0';
        $errors = [];

        if (!is_string($language) || !in_array($language, UserPreferenceModel::LANGUES, true)) {
            $errors['language'] = t('preferences.invalid_language');
        }
        if (!is_string($notifications) || !in_array($notifications, ['0', '1'], true)) {
            $errors['notifications'] = t('preferences.invalid_notifications');
        }

        if ($errors !== []) {
            render('preferences', [
                'titre' => t('preferences.title'),
                'language' => is_string($language) ? $language : 'fr',
                'notificationsEnabled' => $notifications === '1',
                'errors' => $errors,
            ], 422);
            return;
        }

        (new UserPreferenceModel())->enregistrer(
            $this->userId(),
            $language,
            $notifications === '1'
        );
        $_SESSION['locale'] = $language;
        $_SESSION['notifications_enabled'] = (int) ($notifications === '1');
        flash('succes', t('preferences.saved'));
        Flight::redirect('/preferences', 303);
    }

    private function userId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }
}
