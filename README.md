# Rentalot Plus Multi-View – Content-Plugin für Joomla

Dieses Plugin bindet Ansichten der Ferienhaus-Komponente **Rentalot Plus** direkt in Joomla-Beiträge (und alle anderen Inhalte, die die Content-Plugins durchlaufen) ein: Belegungskalender, Preistabellen, Verfügbarkeitsprüfung, Anfrageformular, Objektbeschreibungen, Ausstattungsmerkmale, Karten u. v. m.

Ursprünglich entwickelt von **Les Arbres Design** (deren Website ist nicht mehr verfügbar). Weiterentwickelt im Rahmen von [Rentalotplus](https://github.com/SvenPausH/Rentalotplus).

---

## Voraussetzungen

| | |
|---|---|
| Joomla | 5.4 oder 6.x (ab Version 10.01) |
| PHP | wie von der Joomla-Version gefordert (Joomla 6: PHP 8.3+) |
| Komponente | [Rentalot Plus](https://github.com/SvenPausH/Rentalotplus) muss installiert sein; für `view=prices` ab 22.07, für `table_class` ab 22.08, für `heading_level` ab 22.09 |

Das Plugin enthält selbst kaum Logik. Die eigentliche Darstellung erledigt die Komponente in
`administrator/components/com_rentalotplus/helpers/article_plugin.php` (Klasse `LARP_article_plugin_helper`).
Neue Funktionen der Komponente stehen deshalb meist ohne Plugin-Update zur Verfügung.

## Installation

1. Aktuelle ZIP-Datei unter [Releases](../../releases) herunterladen.
2. In Joomla: *System → Erweiterungen installieren → Paketdatei hochladen*.
3. Das Plugin wird bei der Erstinstallation automatisch aktiviert. Kontrolle unter *System → Erweiterungen verwalten → Plugins*, Suche nach „Rentalot“.

**Update:** Neue Version einfach über die vorhandene installieren – Deinstallieren ist nicht nötig. Reihenfolge, Zugriffsebene und Aktivierung bleiben erhalten; überflüssige Dateien älterer Versionen entfernt Joomla automatisch.

## Verwendung

Im Beitragstext (Editor) einen Platzhalter einfügen:

```
{rentalot_plus view=daily unit_id=1}
```

Im Frontend wird der Platzhalter durch die gewählte Ansicht ersetzt. Mehrere Platzhalter pro Beitrag sind möglich.

**Schreibweise**

- Nach `{rentalot_plus` muss ein Leerzeichen folgen.
- Parameter als `name=wert`, getrennt durch Leerzeichen.
- Groß-/Kleinschreibung ist egal, Anführungszeichen werden ignoriert.
- Das Plugin arbeitet nur im Frontend und nur auf HTML-Seiten.
- Steht der Platzhalter allein in einem Absatz (`<p>{rentalot_plus …}</p>`, so legt ihn der Editor an), entfernt das Plugin diesen Absatz, sobald die Ausgabe ein Block ist (Tabelle, `<div>` …). Tabellen in einem `<p>` wären ungültiges HTML. Steht der Platzhalter mitten im Text oder ist die Ausgabe nur Text, bleibt der Absatz erhalten.

---

## Ansichten (`view=`)

| view | Darstellung |
|---|---|
| `classic` | **Standard.** Klassische Preis-/Verfügbarkeitstabelle |
| `prices` | Saison-Preistabelle: Saison, Zeitraum, Mindestnächte, Preis für den Mindestaufenthalt (optional inkl. Extras), Preis je weitere Nacht – siehe [Preistabelle](#preistabelle-viewprices) |
| `daily` | Belegungskalender mit einzelnen Tagen |
| `block` | Blockansicht (Zeiträume / Wochen) |
| `check` | Formular „Verfügbarkeit prüfen“ mit Datumsauswahl, Preisanzeige und Buttons |
| `search` | Suchformular über alle Objekte (Datum, Personenzahl, suchbare Merkmale). **Nur einmal pro Seite** – weitere `search`-Aufrufe werden ignoriert |
| `enquiry` | Vollständiges Anfrageformular (inkl. reCAPTCHA/hCaptcha, falls konfiguriert) |
| `extras` | Liste der buchbaren Extras |
| `unit` | Objekt mit Überschrift (Name, Personen, Merkmale) und langer Beschreibung |
| `unit_name` | Nur der Objektname (als reiner Text, z. B. im Fließtext) |
| `unit_short` | Kurzbeschreibung des Objekts |
| `unit_long` | Lange Beschreibung des Objekts |
| `unit_sleeps` | Maximale Personenzahl (Zahl) |
| `unit_attrib_1` | Ausstattungsmerkmale als Icons (Standarddarstellung) |
| `unit_attrib_2` | Liste (`<ul>`) der vorhandenen Merkmale mit Icon und Name |
| `unit_attrib_3` | Liste aller Merkmale; vorhandene mit Klasse `rp_attrib_y`, fehlende mit `rp_attrib_n` |
| `key` | Legende zum Belegungskalender |
| `buttons` | Nur die Buttons „Anfragen“ / „Buchen“ |
| `selectors` | Auswahlfelder für Objekt und Währung |
| `map` | Karte (Google Maps oder Mapbox) für ein Objekt, mit `unit_id=all` für alle Objekte mit Koordinaten |
| `nothing` | Entfernt den Platzhalter ohne Ausgabe (die Komponente läuft trotzdem, z. B. für Benachrichtigungen) |
| `stop` | Entfernt den Platzhalter; alle **folgenden** Platzhalter auf der Seite werden nicht mehr verarbeitet |

## Parameter

| Parameter | Werte | Standard | Wirkt bei |
|---|---|---|---|
| `view` | siehe oben | `classic` | alle |
| `unit_id` | Objekt-ID (Zahl); bei `map` auch `all` | aktuell gewähltes Objekt des Besuchers | alle objektbezogenen Ansichten |
| `date_from` | siehe [Datumsangaben](#datumsangaben) | heute | `classic`, `daily`, `block`, `prices` |
| `date_to` | siehe [Datumsangaben](#datumsangaben) | unbegrenzt | `classic`, `daily`, `block`, `prices` |
| `heading` | `yes` / `no` | `yes` | `check`, `search`, `unit`, `extras` |
| `show_selectors` | `yes` / `no` | `yes` | `classic`, `daily`, `block`, `check`, `prices` |
| `layout` | siehe unten | Konfiguration | `classic`, `daily`, `block` |
| `max_months` | Zahl | Konfiguration | `daily` |
| `show_key` | `yes` / `no` | Konfiguration | `daily` |
| `show_prices` | `yes` / `no` | Konfiguration | `daily` |
| `enquiry_link` | `yes` / `no` | Konfiguration | `classic`, `block` |
| `book_link` | `yes` / `no` | Konfiguration | `classic`, `block` |
| `enquiry_button` | `yes` / `no` | Konfiguration | `daily`, `check`, `buttons` |
| `book_button` | `yes` / `no` | Konfiguration | `daily`, `check`, `buttons` |
| `extra_id` | Extra-ID, mehrere mit `+` verbunden (z. B. `5+7`) | – | `prices` |
| `table_class` | eigene CSS-Klasse der Tabelle (Buchstaben, Ziffern, `-`, `_`) | `rpc_table` | `prices` |
| `heading_level` | `2` … `6` | `3` | `extras` (Ebene der Überschrift: `<h2>` … `<h6>`, damit die Überschriften der Seite in der richtigen Reihenfolge stehen) |

„Konfiguration“ bedeutet: Es gilt die Einstellung aus der Rentalot-Plus-Konfiguration. Die Parameter überschreiben sie nur für diesen einen Aufruf.

Wird eine `unit_id` angegeben, entfällt die Objektauswahl in den Selektoren. Der Buchen-Button erscheint nur bei Objekten, die online buchbar sind.

### Layouts (`layout=`)

| Ansicht | Werte |
|---|---|
| `daily` | `full` (alle Monate), `condensed` (Monatsauswahl), `scroll` (Slider mit Scrollen), `slider-1` … `slider-5` (Slider mit 1–5 Monaten) |
| `block` | `full`, `scroll` |
| `classic` | `noarrive` (ohne Spalte „Anreise“), `nodepart` (ohne Spalte „Abreise“) |

Der veraltete Parameter `num_columns` wird noch akzeptiert und intern auf `layout` umgesetzt.

### Datumsangaben

Feste Daten sind nicht möglich, nur relative Angaben:

| Wert | `date_from` | `date_to` |
|---|---|---|
| `0` oder leer | heute | unbegrenzt |
| `Y` | 1. Januar dieses Jahres | 31. Dezember dieses Jahres |
| `Y+1` (bis `Y+9`) | 1. Januar in x Jahren | 31. Dezember in x Jahren |
| `+6` | heute + 6 Monate | heute + 6 Monate |
| `-3` | heute − 3 Monate | – (nicht möglich) |

### Preistabelle (`view=prices`)

```
{rentalot_plus view=prices unit_id=1 extra_id=5 show_selectors=no}
```

Die Tabelle wird bei jedem Seitenaufruf aus den Preisen der Komponente berechnet:

- **Saison:** aufeinanderfolgende veröffentlichte Preistage mit gleichem Preis pro Nacht **und** gleichem Kommentar. Der Kommentar wird als Saisonname angezeigt. Ist bei keinem Preis ein Kommentar gesetzt, entfällt die Spalte. Tage ohne Preis (oder mit Preis 0) beenden eine Saison.
- **Zeitraum:** erster gültiger Anreisetag bis letzte Nacht der Saison. Vergangene Tage werden nicht angezeigt. Eine Saison erscheint nur, solange ein Aufenthalt mit der Mindestnächtezahl noch komplett in die Saison passt. Beispiel: Saison bis 29.01., 3 Mindestnächte → letzte Anzeige am 27.01.
- **Min. Nächte:** *Mindestbuchung (Tage)* des Objekts bzw. der abweichende Wert aus *Mindesttage, Höchsttage und Kaution für bestimmte Zeiträume*. Diese Zeiträume gelten jedes Jahr am gleichen Tag und Monat und passen deshalb oft nicht genau zur Saison; angezeigt wird der Wert, der für die meisten Anreisetage der Saison gilt (bei Gleichstand der größere).
- **Preis Mindestaufenthalt:** Preis pro Nacht × Mindestnächte + die mit `extra_id` angegebenen Extras (z. B. Endreinigung). Die Extras werden wie bei einer Buchung berechnet (bei Preisen pro Person für 1 Erwachsenen). Die Spaltenüberschrift lautet dann „inkl. *Name des Extras*“.
- **Je weitere Nacht:** Preis pro Nacht der Saison.

Preise werden in der vom Besucher gewählten Währung und im Format der Währungseinstellungen angezeigt.

**Aussehen:** Ohne `table_class` trägt die Tabelle die Klasse `rpc_table` und sieht aus wie die klassische Tabelle. Mit `table_class=meine-klasse` wird stattdessen diese Klasse gesetzt, z. B. die Klasse einer bereits vorhandenen, von Hand gepflegten Tabelle im Template-CSS. Die Tabelle steckt in `div.table-responsive`, jede Zelle hat ein `data-label` mit ihrer Spaltenüberschrift (für eine Kartenansicht auf dem Handy), die eigenen Klassen beginnen mit `rpp_`. Die Spaltenüberschriften lassen sich über Joomla-Sprachoverrides ändern (`COM_RENTALOTPLUS_PRICES_…`).

---

## Beispiele

Belegungskalender für Objekt 1 als Slider mit 3 Monaten, darunter das Anfrageformular:

```
{rentalot_plus view=daily unit_id=1 layout=slider-3}
{rentalot_plus view=enquiry}
```

Preistabelle für das laufende Jahr ohne Auswahlfelder:

```
{rentalot_plus view=classic unit_id=1 date_from=Y date_to=Y show_selectors=no}
```

Objektname im Fließtext:

```
Willkommen im {rentalot_plus view=unit_name unit_id=1}! Platz für bis zu {rentalot_plus view=unit_sleeps unit_id=1} Personen.
```

Verfügbarkeitsprüfung nur mit Anfrage-Button:

```
{rentalot_plus view=check unit_id=1 book_button=no enquiry_button=yes}
```

Karte mit allen Objekten:

```
{rentalot_plus view=map unit_id=all}
```

---

## Fehlermeldungen

Fehler erscheinen fett an der Stelle des Platzhalters:

| Meldung | Ursache |
|---|---|
| `Rentalot Plus component is not installed or is the wrong version` | Komponente fehlt oder `article_plugin.php` nicht vorhanden |
| `the Rentalot Plus component installed is the wrong version` | Komponente zu alt (vor Version 9.00) |
| `Failed to get config data` | Konfiguration der Komponente nicht lesbar |
| `No Units found` | Keine veröffentlichten Objekte vorhanden |
| `Unit X not found` | `unit_id` existiert nicht oder ist nicht veröffentlicht |
| `Unsupported view: …` | Tippfehler beim `view`-Namen |
| `Invalid unit_id=…` / `layout=…` / `max_months=…` | Ungültiger Parameterwert |
| `Please enter a … API key` / `… map coordinates` | Karte: API-Schlüssel oder Koordinaten in der Konfiguration fehlen |

Ist in der Komponente „Zugriff nur für registrierte Benutzer“ eingestellt, sehen Gäste statt der Ansicht einen Hinweis „keine Berechtigung“.

Für die Fehlersuche kann in der Komponente die Trace-Funktion eingeschaltet werden – jeder Plugin-Aufruf wird dann mit allen Parametern protokolliert.

---

## Änderungen

Alle Versionen und Änderungen stehen in der [CHANGELOG.md](CHANGELOG.md).

## Lizenz

GNU General Public License, Version 2 ([LICENSE](LICENSE)). Das ursprüngliche Plugin von Les Arbres Design steht unter der GPL v2; die Änderungen und Erweiterungen in diesem Repository stehen unter der GPL v2 oder (nach Wahl) einer späteren Version.
Original © Les Arbres Design 2009–2023, Weiterentwicklung © SvenPausH.
