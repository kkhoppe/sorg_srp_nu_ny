# Stylingplan for SRP-søgning

## Formål og afgrænsning

Dette dokument planlægger forbedringer af systemets CSS og den markup, der er
nødvendig for at anvende stylingen korrekt. Det holder styr på opgaver, status
og afslutningskontroller.

Planen handler om præsentation og brugervenlighed. Sikkerhedsarbejde og
arkitekturarbejde føres i henholdsvis [SIKKERHEDSPLAN.md](./SIKKERHEDSPLAN.md)
og [ARKITEKTURPLAN.md](./ARKITEKTURPLAN.md).

## Principper

- Bevar eksisterende funktioner og visuel identitet, medmindre et nyt udtryk
  aftales særskilt.
- Prioritér læsbarhed, responsivitet, tastaturbetjening og ensartede kontroller.
- Foretag styling og nødvendige markupjusteringer trinvist.
- Ingen kodeændringer må implementeres, før brugeren udtrykkeligt har givet
  tilladelse.

## Opgaver og status

Status: **Ikke påbegyndt**, **I gang**, **Afventer** eller **Gennemført**.
En opgave markeres først gennemført, når ændringen er implementeret og
afslutningskontrollen er udført. Registrér dato og resultat i ændringsloggen.

| # | Delopgave | Status | Afslutningskontrol |
|---|---|---|---|
| 1 | Gennemgå siderne ved relevante skærmstørrelser | **Ikke påbegyndt** | Søgning, fagsøgning og indtastning er kontrolleret på mobil og desktop. |
| 2 | Fjerne uhensigtsmæssig fast højde og indre scrolling | **Ikke påbegyndt** | Indhold kan læses uden utilsigtede indre scrollområder eller afklipning. |
| 3 | Forbedre responsivt layout for kolonner og søgeformularer | **Ikke påbegyndt** | Kolonner og formularfelter tilpasser sig små skærme uden vandret overflow. |
| 4 | Begrænse brede CSS-regler til relevante komponenter | **Ikke påbegyndt** | Tabeller, lister og navigation påvirker ikke utilsigtet hinandens udseende. |
| 5 | Ensrette formularfelter, knapper og tastaturfokus | **Ikke påbegyndt** | Felter og knapper har ensartede tilstande; fokus er tydeligt ved tastaturbrug. |
| 6 | Forbedre læsbarhed af lange opgaveformuleringer og tabeller | **Ikke påbegyndt** | Lange tekster kan læses på små skærme uden at gøre resten af siden svær at bruge. |
| 7 | Rydde op i CSS-regler, der ikke længere anvendes | **Ikke påbegyndt** | Kandidater til fjernelse er kontrolleret mod aktive sider og JavaScript. |
| 8 | Kontrollere kontrast, zoom og tværbrowservisning | **Ikke påbegyndt** | Tekst og kontroller er læsbare ved zoom og i de aftalte browsere/skærmstørrelser. |

## Foreslået rækkefølge

1. Kontrollér de aktive sider i browseren på mobil- og desktopbredder, og
   registrér konkrete problemer før ændringer.
2. Ret layoutets højde, scrolling og responsivitet.
3. Afgræns brede selectors, og ret nødvendige markupproblemer, eksempelvis
   ugyldige eller dublerede ID'er.
4. Ensret formularer, knapper, hover- og tastaturfokustilstande.
5. Gennemgå lange tekster, tabeller, kontrast og zoom.
6. Fjern kun CSS, der er bekræftet ubrugt, og gentest siderne.

## Kendte observationer fra kildegennemgangen

- `.card` bruger fast højde og indre scrolling.
- Kolonnerne bruger floats, og søgeformularens flex-layout har ingen aktiv
  ombrydning.
- Globale regler for blandt andet tabeller og lister kan påvirke flere områder.
- Formularfelter og knapper har ikke helt ensartet styling; tastaturfokus bør
  fremhæves tydeligere.
- Søgefeltet på fritekstsiden ser ud til at have to `id`-attributter.
- Stylesheetet indeholder selectors, der muligvis ikke bruges af aktive sider.

## Afslutningskriterier for planen

- De valgte stylingopgaver er gennemført og kontrolleret på relevante skærme.
- Eksisterende funktionalitet virker fortsat.
- Tastaturbrug og læsbarhed er kontrolleret.
- Ændringsloggen beskriver udførte delopgaver og eventuelle aftaler.

## Ændringslog

| Dato | Ændring eller aftale |
|---|---|
| 2026-12-12 | Indledende kildegennemgang af CSS og markup gennemført. Ingen styling ændret. |
| 2026-12-12 | Stylingplan oprettet; implementering afventer brugerens udtrykkelige tilladelse. |
