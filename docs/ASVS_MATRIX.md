# Matrice de suivi ASVS 5.0

Légende statuts : `TODO` | `IN_PROGRESS` | `DONE` | `VERIFIED`

| Chapitre | Exigence / Contrôle visé | Règle projet | Statut | Preuve prévue |
| :--- | :--- | :--- | :--- | :--- |
| **V6** | Hachage robuste des mots de passe & politique de session | `BCRYPT_ROUNDS=12`, session DB, cookies sécurisés | `IN_PROGRESS` | `.env.example`, config auth, test connexion |
| **V6** | Protection anti-énumération & gestion des échecs auth | Messages génériques, journalisation des échecs | `TODO` | Contrôleur auth, entrée `audit_logs` |
| **V8** | Contrôle d'accès systématique & refus par défaut | Routes protégées + Policies sur chaque ressource | `IN_PROGRESS` | `MedicalRecordPolicy`, `AppointmentPolicy` |
| **V8** | Prévention IDOR / périmètre objet & service | Vérification propriétaire (`patient`/`doctor`) et `service_id` | `TODO` | Feature tests `403` inter-comptes |
| **V16** | Journalisation des accès, refus et actions critiques | Table `audit_logs` (`allowed` / `denied`, IP, UA, cible) | `IN_PROGRESS` | Migration `audit_logs`, `AuditLogger` |
| **V16** | Absence de secrets & messages d'erreur sûrs | `APP_DEBUG=false`, métadonnées filtrées | `IN_PROGRESS` | Revue PR, tests de non-fuite |