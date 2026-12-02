# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).

## [2.0.12] - 2026-12-02

### Fixed

- Deutsche Übersetzungen vollständig: fehlende Texte ergänzt, Deutsch (Schweiz) und Deutsch (Österreich) vollständig.

## [2.0.11] - 2026-11-25

### Behoben
- Sicherheit verbessert.

## [2.0.10] - 2026-11-25

### Behoben
- PDF-Betrachter: Seitenzahl und Zoomauswahl sind sichtbar beschriftet („Seite“, „Zoom“).
- PDF-Betrachter: Der Fokusring der Dokumentfläche erscheint sofort und ganz innerhalb des Rahmens.

## [2.0.9] - 2026-11-25

### Behoben
- PDF-Betrachter: Der Fokusring in den Werkzeugleisten liegt innen und wird am Rand des Rahmens nicht mehr abgeschnitten (oben bei jedem Knopf, an den Enden auch seitlich), auch an der Zoomauswahl.

## [2.0.8] - 2026-11-25

### Behoben
- PDF-Betrachter: Die Zoomauswahl zeigt beim Tabben einen Fokusring; vorher lag er unsichtbar außerhalb ihres Kastens. Im Werkzeugmenü liegt der Ring innen und wird an den Seiten nicht mehr abgeschnitten.

## [2.0.7] - 2026-11-13

### Behoben
- PDF-Betrachter: ein einheitlicher Fokusring wie im Rest von owncloud.online (vorher zwei verschiedene Blautöne), im dunklen Modus weiß.

## [2.0.6] - 2026-11-13

### Behoben
- Link auf eine einzelne PDF: Die verdeckte Karte ist per Tab nicht mehr erreichbar.
- Link auf eine einzelne PDF: Dateiname und „Herunterladen“ stehen in der Kopfleiste, die Fußzeile mit Impressum und Datenschutz bleibt sichtbar.

## [2.0.5] - 2026-11-04

### Geändert
- Setzt owncloud.online 11.1 voraus.

## [2.0.4] - 2026-11-03

### Fixed

- Tastatur im Betrachter: Tab hält nur an sichtbaren Bedienelementen. Die
  Dialoge von pdf.js (Passwortabfrage, Dokumenteigenschaften) nehmen den
  Fokus auf und halten ihn; stand er in Dialog, Werkzeugmenü oder Suchleiste,
  steht er nach dem Schließen sichtbar auf dem Knopf, der sie geöffnet hat.
  Escape schließt bei offenem Werkzeugmenü oder offener Suchleiste nur diese,
  nicht den Betrachter. „Werkzeuge“ führt per Tab zuerst in das offene Menü,
  die Suchoptionen zeigen den Fokus.
- Download-Recht: Die Prüfung gilt für angemeldete Personen auch mit
  Basic-Auth oder App-Passwort, Linkfreigaben prüfen über ihr Token. Ohne
  Anmeldung antwortet sie mit 401, eine fehlende Datei mit 404. Schlägt sie
  aus einem anderen Grund fehl, erscheint eine Fehlermeldung statt des
  Betrachters.
- Der Hinweis „kein Download-Recht“ bleibt stehen, bis er geschlossen wird,
  und erscheint auch bei mehreren Klicks nur einmal; ar und gl übersetzt.

## [2.0.3] - 2026-10-29

### Fixed

- Der Betrachter über der Dateiliste ist ein modaler Dialog: Fokus im
  Dokument, die verdeckte Seite ist nicht erreichbar, Escape schließt ihn
  auch mit dem Fokus im Dokument, danach steht der Fokus wieder auf der Datei.
- Rahmen benannt (Dateiname), Sprache des Betrachters gesetzt, Zoomen auf
  Telefonen erlaubt, Fokus der Dokumentfläche sichtbar, „Nicht gefunden“ der
  Suche lesbar.
- Kein „Datei öffnen“ für lokale Dateien im eingebetteten Betrachter.

## [2.0.2] - 2026-10-07

### Fixed

- Anrede: Die Meldung beim Öffnen einer PDF aus einer Freigabe ohne Download-Recht siezte im Du-Katalog (de) und war sinnverkehrt („um die Berechtigung zu erteilen“). de duzt jetzt, de_DE siezt, beide „um die Berechtigung zu erhalten“ und „Betrachter“ statt „Viewer“.
- Aus main 1.1.2 übernommen: Die Blob-Erkennung liest den Parameter `file` wie pdf.js (Rahmenprüfung ließ sich mit `?file=/pfad&x=file=blob` überlisten).

## [2.0.0] - 2026-09-22

Redesign-Linie (owncloud.online Redesign 11.1). Nur im Zweig `redesign`.
Im Redesign-Kern Ende zu Ende geprüft (tests/visual/pruefe-pdfviewer.js,
27/27) – Öffnen aus der Dateiliste und aus Favoriten und "Per Link geteilt"
(direkt und nach Ansichtswechsel), Blättern, Vergrößern, Suche,
Herunterladen, Drucken, Schließen per Knopf und Escape, Ansichtswechsel bei
offenem Betrachter, öffentlicher Link auf Datei und Ordner mit Größenmessung,
Freigabe ohne Download-Recht (Hinweis statt Betrachter), 400 px, Schutz gegen
CVE-2024-4367 aktiv.

### Fixed

- Außerhalb von "Alle Dateien" öffnete der Betrachter nicht (Favoriten,
  Geteilt, Links, Tags): Er arbeitete mit dem globalen `FileList`, das im
  Redesign nach einem Ansichtswechsel `null` ist und beim direkten Einstieg
  über `?view=…` der DOM-Konstruktor des Browsers. Jetzt die Dateiliste aus
  dem Kontext der Dateiaktion.
- Öffentliche Links: Der Betrachter schrumpfte in der Vorschau-Karte auf
  70 px (Ordner) bzw. 638×270 px (Datei). Er liegt jetzt fest unter der
  Kopfleiste und nutzt die ganze Fläche.
- Ansichtswechsel bei offenem Betrachter: Er blieb über der neuen Ansicht
  liegen, das Schließen warf einen TypeError. Jetzt schließt er beim Wechsel;
  Tastatur-, Verlaufs- und Navigationshandler räumen sich ab, statt sich bei
  jedem Öffnen anzusammeln.

### Changed

- Keine Links mehr auf Upstream-Domains; tote Upstream-CI (SonarCloud,
  Transifex) entfernt, Paketbau ohne fremde wiederverwendbare Workflows.

## [1.1.2] - 2026-09-24

### Security

- Schutz gegen CVE-2024-4367 (Skriptausführung über präparierte Schriftarten in pdf.js 2.10.0) greift jetzt zuverlässig. js/workersrc.js setzte isEvalSupported=false und enableScripting erst am Ende eines try-Blocks, hinter getSanitizedCurrentLocale(). Diese Funktion greift auf parent.OC zu und wirft außerhalb des Anwendungsrahmens; der leere catch verschluckte damit genau die beiden Schutzvorgaben, pdf.js blieb bei seinem Standard true. Die Schutzvorgaben stehen jetzt zuerst, die Sprachermittlung ist wurffest (Rückfall auf die Browsersprache).
- Rahmenschutz ließ sich umgehen: Er prüfte location.href auf „?file=blob“, ein Anhängsel „#?file=blob“ öffnete den Betrachter deshalb auf oberster Ebene. Geprüft wird jetzt der Abfrageparameter „file“ so, wie pdf.js ihn liest (Schlüssel kleingeschrieben, bei mehrfachem Vorkommen zählt der letzte Wert). Eine bloße Suche nach „file=blob“ im Abfrageteil ließ sich mit „?file=/pfad/zur.pdf&x=file=blob“ weiter überlisten. Der Rahmenschutz ist keine Sicherheitsgrenze: Die Schutzvorgaben gegen CVE-2024-4367 gelten in jeder Ansicht, auch auf oberster Ebene; er sorgt nur dafür, dass der Betrachter innerhalb der Anwendung läuft.
- Im Browser gegen den unveränderten Betrachter geprüft: Mit 1.1.1 lieferten die Blob-Ansicht und die oberste Ebene mit „#?file=blob“ isEvalSupported=true (im zweiten Fall wurde das PDF geladen). Mit 1.1.2 ist der Wert in Rahmen und Blob-Ansicht false, die oberste Ebene leitet auf / um; im Rahmen werden PDFs weiter vollständig angezeigt.
- Offen: pdf.js 2.10.0 selbst bleibt verwundbar; der Schutz hängt allein an dieser Option. Der Wechsel auf eine gepatchte pdf.js-Fassung ist ein eigener Auftrag.

## [1.1.1] - 2026-08-13

### Changed

- Produktname, Beschreibung und übersetzte Zeichenketten nennen owncloud.online;
  Verweise auf Fehlerbereich, Repository und Dokumentation zeigen auf das eigene
  Repository. Screenshots aus fremden Repositories entfernt.

## [2.0.1] - 2026-09-22

### Fixed

- Redesign: Der PDF-Rahmen deckt wie der Media Viewer das ganze Fenster ab. Vorher blieben Kopfleiste und die klebende Ordner-Kopfzeile der Dateiliste über dem Dokument stehen.

## [Unreleased] 

-

## [1.0.2] - 2024-01-16

### Fixes

- Upstream #331 - fix: hardening pdf processing by disabling scripting in pdf viewer


## [1.0.1] - 2021-10-05

### Fixes

- Links doesnt come up in new Tab or Window - Upstream #296
- [Android] links don't work in pdf_viewer v1.0.0rc1 - Upstream #298
- Menu bar is not translated - Upstream #305


## [1.0.0] - 2021-08-05

### Changed
- Update mozilla/pdfj.js lib to 2.9 (support digital signatues) - Upstream #288
- Dropped support for IE11 and (old) non-chromium-based Edge

## [0.12.2] - 2021-07-20

### Fixed

- fix close l10n - Upstream #285
- provide translations in app release - Upstream #280
- Fix typo - Upstream #271
- Added PublicPage and NoCSRFRequired to allow canDownload for users without a session (public share) - Upstream #269

## [0.12.1] - 2021-04-12

### Fixed

- Fix PDF files not viewable in shared folders via a public link - Upstream #266

## [0.12.0] - 2021-04-08

### Changed

- Update pdfjs to 2.5 - Upstream #228
- Add transifex - Upstream #248

### Fixed

- Show Notification if downloading pdf is forbidden - Upstream #234
- Enhance canDownload notification text - Upstream #237
- CSS fix close button - Upstream #262
- Fix wrong locale - Upstream #247


## [0.11.2] - 2020-08-04

### Fixed

- Fix load of character maps to allow proper rendering of some fonts - Upstream #217

### Changed

- Update libraries

## [0.11.1] - 2019-12-06

### Changed

- Drop PHP 7.0 - Upstream #198
- Allow opening pdf attachements - Upstream #196

### Fixed

- Fix close button for attachments - Upstream #205

## [0.11.0] - 2019-04-12

### Changed

- Update pdfjs to 1.10 - Upstream #177

## [0.10.0] - 2018-11-30

### Added

- add PHP 7.2 to stable10 branch - Upstream #159

### Changed

- set max version to 10 because core platform switches to Semver


## [0.9.0] - 2018-07-19

### Added
- Apply current locale to PDF viewer - Upstream #149

### Changed
- Update pdfjs to the most recent stable 1.9.426 - Upstream #146, #152

### Removed
- Removed IE8 support - Upstream #149
- Removed "Open document" from within the viewer - Upstream #149

### Fixed
- Fix missing tool buttons - Upstream #116
- Fix closing of PDF viewer - Upstream #142

## 0.8.2
### Changed
- First marketplace release
