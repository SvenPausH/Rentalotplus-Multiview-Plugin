# Changelog

Alle wichtigen Änderungen am Plugin Rentalot Plus Multi-View. Die Versionsnummer entspricht dem Git-Tag (Version 10.05 = Tag `v10.05`).

Die Darstellung der Ansichten erledigt die Komponente [Rentalot Plus](https://github.com/SvenPausH/Rentalotplus). Neue Ansichten und Parameter brauchen deshalb oft eine bestimmte Version der Komponente; sie ist jeweils angegeben.

## 10.05 – 16.12.2026

- Dokumentation: neuer Parameter `heading_level` für `view=extras` (Ebene der Überschrift, `2` bis `6`). Benötigt Rentalot Plus 22.09.

## 10.04 – 16.12.2026

- Steht ein Aufruf allein in einem Absatz (`<p>{rentalot_plus …}</p>`, so legt ihn der Editor an), entfernt das Plugin diesen Absatz, wenn die Ausgabe ein Block ist (Tabelle, `<div>` …). Tabellen und Blöcke stehen dadurch nicht mehr in einem `<p>`, das HTML ist gültig und es entstehen keine leeren Absätze.
- Steht der Aufruf mitten im Text oder ist die Ausgabe nur Text (z. B. eine Fehlermeldung), bleibt der Absatz mit seinen Attributen erhalten.

## 10.03 – 16.12.2026

- Dokumentation: Parameter `table_class` für `view=prices` (eigene CSS-Klasse der Tabelle), Kartenansicht auf dem Handy über `data-label`, Regel für die angezeigten Mindestnächte. Benötigt Rentalot Plus 22.08.

## 10.02 – 15.12.2026

- Dokumentation: neue Ansicht `view=prices` (Saison-Preistabelle) mit dem Parameter `extra_id`. Benötigt Rentalot Plus 22.07.
- README mit vollständiger Beschreibung aller Ansichten, Parameter, Layouts, Datumsangaben und Fehlermeldungen.

## 10.01 – 14.12.2026

- Umbau auf Joomla 5.4 und 6: Namespace, Service-Provider, Event-Subscriber.
- Der nicht mehr erreichbare Update-Server des ursprünglichen Entwicklers wurde entfernt.

## 10.00 – 14.12.2026

- Erste Version in diesem Repository, auf Basis des ursprünglichen Plugins von Les Arbres Design.
- Releases werden per GitHub-Workflow gebaut.
