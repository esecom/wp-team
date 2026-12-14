=== [ESeCom] Team ===
Contributors: esecom
Tags: team, mitarbeiter, ansprechpartner, abteilung, block
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Mitarbeiter und Team verwalten und mit zwei Blöcken auf der Website zeigen.

== Description ==

* Eigener Inhaltstyp „Mitarbeiter“ mit übersichtlicher Pflegemaske: Anrede, Titel, Vor- und Nachname, Position, Zuständigkeiten, Sprachen, Telefon, Mobil, E-Mail, LinkedIn, XING, Foto mit wählbarem Bildausschnitt, ausführliche Beschreibung.
* Abteilungen und Standorte (auch mehrere je Person).
* Reihenfolge per Drag & Drop (Team → Reihenfolge).
* Block „Team-Übersicht“: alle oder ausgewählte Abteilungen/Standorte, Spalten, Sortierung, Filter-Schaltflächen, Suchfeld, Gruppierung nach Abteilung.
* Block „Mitarbeiter“: einzelner Ansprechpartner mit optionaler Überschrift und Beschreibung.
* Fünf Designs (Karte, Minimal, Nebeneinander, Overlay, Kompakte Liste) und fünf Foto-Formate (hochkant, quadratisch, quer, rund, ohne Foto), Akzentfarbe global und je Block.
* Optional Profilseiten je Mitarbeiter und vCard-Download.
* E-Mail-Adressen werden gegen einfache Spam-Sammler verschleiert. Personen ohne Foto bekommen einen Platzhalter mit Initialen.

== Installation ==

1. ZIP unter Plugins → Installieren → Plugin hochladen einspielen und aktivieren.
2. Unter Team → Abteilungen (und Standorte) anlegen, dann Mitarbeiter erfassen.
3. Auf einer Seite den Block „Team-Übersicht“ oder „Mitarbeiter“ einfügen (Kategorie „ES eCommerce“).
4. Einstellungen unter Team → Einstellungen (Akzentfarbe, Profilseiten, vCard).

== Entwicklung ==

* `npm install && npm run build` baut die Blöcke nach `build/`.
* `composer install && composer lint` prüft PHP nach den WordPress Coding Standards.
* `npm run plugin-zip` erzeugt das Installationspaket.

== Changelog ==

= 1.0.0 =
* Erste Version.

== Kontakt ==

Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
Support: support@esecom.de
