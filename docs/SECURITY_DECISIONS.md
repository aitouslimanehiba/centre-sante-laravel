# Décisions de sécurité — Centre de Santé (Laravel 12)

## Périmètre et cadre
- **Référentiel :** OWASP ASVS 5.0 (focus **V6** Authentification, **V8** Autorisation, **V16** Journalisation).
- **Stack :** Laravel 12, MySQL (`centre_sante`), Blade + CSS/JS natifs.
- **Branche de fondation :** `feat/db-security-foundation` (fusion via Pull Request avec revue).

## Modèle d'accès (RBAC + ABAC / appartenance)
- **Refus par défaut (Deny by default) :** toute route métier exige l'authentification ; toute lecture/écriture sur une ressource passe par une Policy Laravel (pas de vérification uniquement côté vue ou contrôleur).
- **Rôles (RBAC) :**
  - `admin` : gestion des comptes/rôles et consultation des journaux d'audit (sans modification rétroactive).
  - `doctor` : accès uniquement aux rendez-vous et dossiers médicaux qui lui sont rattachés.
  - `nurse` : accès périmétré aux patients/actes du `service_id` auquel l'infirmier est affecté.
  - `receptionist` : gestion des créneaux/rendez-vous selon les règles définies par l'équipe, sans accès complet aux notes cliniques sensibles.
  - `patient` : accès uniquement à son propre profil et à ses propres rendez-vous.
- **Prévention IDOR (ABAC) :** les identifiants dans les URLs (`{record}`, `{appointment}`) sont résolus via route-model binding et vérifiés contre l'acteur courant (`user_id`, `doctor_id`, `service_id`). En cas de refus (`403`), l'événement est journalisé en `outcome = denied`.

## Données sensibles et secrets
- Aucun mot de passe, hash, jeton de session ou clé API ne doit figurer dans `audit_logs`, les logs applicatifs ou les fichiers versionnés.
- `.env` reste local et ignoré par Git ; `.env.example` ne contient que des valeurs neutres.
- `APP_DEBUG=false` en démonstration / revue sécurité ; les erreurs retournées aux utilisateurs restent génériques.

## Évolutions à valider avec l'équipe
- Politique de rétention et d'export des `audit_logs`.
- Règles exactes de `softDeletes` vs archivage sur les dossiers médicaux.