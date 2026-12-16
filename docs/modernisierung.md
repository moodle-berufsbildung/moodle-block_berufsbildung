# Modernisierung von block_berufsbildung

Stand: 13. Dezember 2026, geprüft gegen Moodle 5.3.2+ und PHP 8.4.

Die Massnahmen M1 bis M7, die für die ganze Sammlung gelten, beschreibt
`docs/modernisierung.md` in local_berufsbildung. Dieser Plan nennt, was sie
für den Block bedeuten.

Der Block ist klein und entspricht bereits den Empfehlungen: Ausgabe nur
über Templates, Hooks für die Aktualisierung (`faelligkeiten_geaendert`),
Cache mit gezielter Invalidierung, Datenschutz als `null_provider` (er
speichert keine personenbezogenen Daten). M6 und M7 entfallen.

## Die gemeinsamen Massnahmen im Block

| Massnahme | Was hier zu tun ist |
|---|---|
| M1 Hooks | **Erledigt am 14.12.2026.** `berufsbildung_hilfe` in `lib.php` durch einen Callback auf `hilfe_sammeln` in `db/hooks.php` ersetzen; `lib.php` fällt danach ganz weg; verlangt local_berufsbildung 3.0.0 |
| M2 PHPUnit-Attribute | **Erledigt am 14.12.2026.** 3 doppelte `@covers` entfernt, Attribute mit `use` |
| M3 CI | **Erledigt am 14.12.2026.** `ci.yml` ruft den gemeinsamen Workflow auf; Code-Checker und PHPDoc-Checker waren schon ohne Warnung |
| M4 Uhr | **Erledigt am 16.12.2026** (0.7.0). Die Standardzeit in `dashboard_daten` und `output\inhalt` kommt von `\core\clock`; die Tests mit angehaltener Uhr |
| M5 Klassennamen | **Erledigt am 16.12.2026** (0.8.0). Mit `scripts/klassennamen.sh` der Entwicklungsumgebung in 5 Dateien |

## Plugin-eigener Punkt

### B1 – Reife auf Stabil (Priorität 3)

Der Block ist als `MATURITY_BETA` markiert, die übrigen Plugins als
`MATURITY_STABLE`. Nach der Umstellung auf die Hooks und einem Semester im
Einsatz ohne Fehler: `MATURITY_STABLE`, README-Statuszeile anpassen.

**Erledigt am 16.12.2026** (1.0.0), auf Wunsch schon vor dem Semester im
Einsatz.

## Reihenfolge und Aufwand

M3 und M2 mit der ganzen Sammlung, M1 nach local_berufsbildung 3.0.0,
danach M4, M5 und B1. Zusammen etwa ein halber Tag.

Stand 16.12.2026: alles erledigt.
