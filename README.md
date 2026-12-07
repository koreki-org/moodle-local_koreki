# Koreki für Moodle (`local_koreki`)

Moodle-Plugin, mit dem eine Lehrkraft abgegebene **Testversuche** direkt in ihr eigenes
[Koreki](https://koreki.org) holt — ohne Export-Datei — und später die bestätigten Punkte je Frage
zurückschreibt.

> Stand 0.5 (Alpha). Koreki liest Versuche und trägt die von der Lehrkraft bestätigten Bewertungen über
> `local_koreki_grade` ein. Anleitung für Lehrkräfte und Schul-IT: [hilfe.koreki.org](https://hilfe.koreki.org/korrigieren/moodle).
> Seit 0.4 liefert `get_attempts` Antworten des Fragetyps „Freehand drawing“ (`qtype_drawing`, ETH) als SVG im Feld
> `drawing` und erkennt von Hand bewertete Fragen auch am Verhalten (`manualgraded`), nicht nur am Fragetyp.
> Seit 0.5 bleiben Hoch- und Tiefstellung (`<sup>`, `<sub>`) in Antwort, Fragetext und Bewerter-Info erhalten: als
> kleine TeX-Formel wie aus dem Formeleditor, etwa `10\(^{2}\)` oder `R\(_{ges}\)`. Bis 0.4 kam `10²` als „102“ an.

## Was das Plugin kann

Webservice **„Koreki“** (Kurzname `local_koreki`, REST):

| Funktion | Zweck | Recht im Test |
|---|---|---|
| `local_koreki_list_quizzes` | Tests in meinen Kursen mit Zahl abgeschlossener und noch nicht fertig bewerteter Versuche | `mod/quiz:viewreports` |
| `local_koreki_get_attempts(cmid)` | Abgeschlossene Versuche: je Frage Fragetext, Fragetyp, automatisch bewertet ja/nein, Höchstpunkte, Antwort, „Informationen für Bewerter/innen“ | `mod/quiz:viewreports` |
| `local_koreki_grade(attemptid, slot, mark, comment)` | Punkte und Kommentar für eine Frage eintragen — derselbe Weg wie die Seite „Manuelle Bewertung“ | `mod/quiz:grade` |
| `core_webservice_get_site_info` | Verbindung testen | — |

Alle Funktionen verlangen zusätzlich das Systemrecht `local/koreki:use`.

- **Keine E-Mail, keine Kennungen:** Koreki erhält vom Versuch nur den Namen (zur Anzeige für die Lehrkraft), die
  Antworten und die Punkte. Zurück ordnet Koreki über Versuchs-ID und Fragenplatz zu.
- **Nichts wird in Moodle gespeichert** außer der Bewertung selbst. Moodle rechnet danach Summe, Testnote und
  Bewertungsübersicht neu (nicht „überschrieben“) und protokolliert „Frage manuell bewertet“.
- **Nie stumm:** Übernimmt Moodle eine Bewertung nicht, meldet `grade` einen Fehler.
- Ein leerer Kommentar lässt den bisherigen Kommentar stehen.

## Einrichtung (Schul-IT)

1. Dieses Repository in den Ordner `local/koreki` legen (Moodle 5: `public/local/koreki`), etwa mit
   `git clone https://github.com/koreki-org/moodle-local_koreki.git local/koreki`, und das Upgrade ausführen.
   Ab Moodle 4.5. Wer über *Plugins › Plugin installieren* ein ZIP hochlädt: Der Ordner im ZIP muss `koreki` heißen
   (das ZIP von GitHub enthält `moodle-local_koreki-main` und muss umbenannt werden).
2. *Website-Administration › Plugins › Lokale Plugins › Koreki* zeigt, ob Webservices, REST und der Dienst aktiv
   sind. Das Plugin legt die Systemrolle **„Koreki“** an.
3. Lehrkräften die Systemrolle „Koreki“ zuweisen (Link auf der Statusseite).
4. Die Lehrkraft erzeugt ihren Schlüssel selbst unter *Profil › Einstellungen › Sicherheitsschlüssel* (Dienst
   „Koreki“) und trägt ihn mit der Moodle-Adresse in Koreki ein.

Welche Tests eine Lehrkraft lesen und bewerten darf, entscheidet weiterhin ihre Rolle im Kurs.

## Lizenz

GNU GPL v3 oder neuer, siehe [LICENSE](LICENSE).
