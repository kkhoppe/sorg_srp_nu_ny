# Arkitekturplan for SRP-søgning

## Formål og afgrænsning

Dette dokument planlægger forbedringer af systemets PHP-, database- og
JavaScript-struktur og holder styr på status og afslutning af delopgaver.

Styling og visuelle ændringer er ikke med i planen. Sikkerhedsarbejdet, herunder
applikationslogin og brugerroller, føres i [SIKKERHEDSPLAN.md](./SIKKERHEDSPLAN.md).
Arkitekturarbejdet skal understøtte den plan, men erstatter den ikke.

## Principper

- Behold PHP, MySQL og almindelig JavaScript; ingen framework-omskrivning er
  planlagt.
- Foretag små, trinvise ændringer, og bevar eksisterende funktionalitet.
- Adskil forespørgselshåndtering, dataadgang og præsentation tydeligere.
- Fjern kun kode, når det er afklaret, at den ikke er i brug.
- Ingen kodeændringer må implementeres, før brugeren udtrykkeligt har givet
  tilladelse.

## Opgaver og status

Status: **Ikke påbegyndt**, **I gang**, **Afventer** eller **Gennemført**.
En opgave markeres først gennemført, når ændringen er implementeret og
afslutningskontrollen er udført. Registrér dato og resultat i ændringsloggen.

| # | Delopgave | Status | Afslutningskontrol |
|---|---|---|---|
| 1 | Kortlæg aktive PHP-sider, formularer, AJAX-kald og endpoints | **Ikke påbegyndt** | Alle aktive brugerflows og deres data-/endpoint-afhængigheder er dokumenteret. |
| 2 | Gør autoloading uafhængig af domæne og URL | **Ikke påbegyndt** | Klasser indlæses via stabile filsystemstier, også fra direkte endpoints. |
| 3 | Genbrug databaseforbindelsen inden for hver HTTP-forespørgsel | **Ikke påbegyndt** | Gentagne databasekald i samme forespørgsel opretter ikke hver sin PDO-forbindelse. |
| 4 | Saml gentagne opslag og fjern unødvendige databasekald | **Ikke påbegyndt** | Dropdowns og resultatlister henter nødvendige relaterede data uden opslag pr. række/fag. |
| 5 | Afgræns PHP-ansvar for request-håndtering, dataadgang og visning | **Ikke påbegyndt** | SQL og POST-behandling ligger ikke i visningslaget; HTML-/JSON-svar har klare indgange. |
| 6 | Afgræns JavaScript til SRP-funktionerne | **Ikke påbegyndt** | SRP-sider indlæser ikke urelaterede funktioner fra andre systemer; ubrugt kode fjernes først efter kortlægning. |
| 7 | Gør søgeflowet i JavaScript mere robust | **Ikke påbegyndt** | Søgetekst kodes korrekt; hurtige indtastninger giver ikke forældede resultater; HTTP-fejl og tomme svar håndteres tydeligt. |
| 8 | Ryd op i dubleret og forældet kode | **Ikke påbegyndt** | Ubrugte SQL-strenge, dublerede funktioner og gamle kopier er gennemgået og håndteret uden at fjerne aktiv funktionalitet. |
| 9 | Tilføj unit tests og enkle brugertests af rollerne | **Ikke påbegyndt** | Ændret logik dækkes af unit tests; centrale brugerflows testes med elev- og lærerlogin. |
| 10 | Planlæg databaseændringer særskilt fra kodeudrulning | **Ikke påbegyndt** | SQL-ændringer, backup og tilbagerulning er beskrevet særskilt; GitHub-brancher ruller ikke databasen tilbage. |

## Foreslået rækkefølge

1. Kortlæg aktive sider og endpoints, så oprydning ikke fjerner funktioner, der
   stadig bruges.
2. Ret den URL-afhængige autoloading, og etabler en tydelig fælles opstart for
   PHP-forespørgsler.
3. Genbrug én PDO-forbindelse pr. forespørgsel, og reducer opslag pr. række.
4. Adskil request-håndtering, databaseadgang og præsentation trinvist, uden at
   omskrive hele systemet.
5. Isolér SRP-JavaScript fra urelateret kode, og gør søgeflowet mere robust.
6. Tilføj eller tilpas tests og kontrollér, at eksisterende søge- og
   registreringsflows stadig virker.

Rækkefølgen kan justeres, når kortlægningen viser afhængigheder. Arbejde med
brugerroller og adgangskontrol koordineres med sikkerhedsplanen.

## Drift, data og testforudsætninger

- Masseoprettelse af opgaver foretages manuelt direkte i databasen; automatisk
  import er ikke planlagt.
- Databasen sikkerhedskopieres årligt i forbindelse med masseoprettelsen.
- Serverfiler udrulles fra GitHub. Der bruges branches ved opdateringer, så
  kode kan rulles tilbage til en tidligere branch.
- PHP-versionen er oplyst som 8.4. Databaseversionen er oplyst som 10.6;
  databaseprodukt og præcis versionsstreng bør bekræftes, før
  versionsafhængige funktioner vælges.
- Under implementeringen laves unit tests. Brugertest holdes enkel og udføres
  med både elev- og lærerrollen.
- Tilbagerulning af en GitHub-branch ændrer ikke databaseskema eller
  databaseindhold. Før en ændring af databasen skal det derfor afklares, om der
  kræves en særskilt SQL-procedure, backup eller tilbagerulningsplan.

## Kendte observationer fra den indledende gennemgang

- Autoloaderen vælger klassesti ud fra `HTTP_HOST` og `REQUEST_URI`.
- `SrpView` arver fra databaseklassen og udskriver HTML direkte.
- Flere visningsforløb udfører ekstra databaseopslag pr. fag eller række.
- `main.js` er fælles for siderne og indeholder også funktioner, der ser ud til
  at høre til et andet system.
- Søgningens JavaScript har overlappende fetch-funktioner og opdaterer
  resultater ved hvert tastetryk.
- Der ligger dublerede eller gamle filer i arbejdsområdet; de skal undersøges,
  før de fjernes eller flyttes.

## Afslutningskriterier for planen

- Alle delopgaver, der er valgt til implementering, er gennemført og verificeret.
- Centrale brugerflows fungerer fortsat efter ændringerne.
- Styling er ikke ændret som del af dette arbejde.
- Ændringsloggen beskriver udførte delopgaver og eventuelle beslutninger.

## Ændringslog

| Dato | Ændring eller aftale |
|---|---|
| 2026-12-12 | Indledende read-only arkitekturgennemgang gennemført. Ingen kode ændret. |
| 2026-12-12 | Arkitekturplan oprettet; styling er uden for scope, og implementering afventer brugerens udtrykkelige tilladelse. |
| 2026-12-12 | Driftsforudsætninger registreret: manuel masseoprettelse, årlig databasebackup, GitHub-brancher til kodeudrulning og tilbagerulning samt PHP 8.4/databaseversion 10.6. Unit tests suppleres med enkle elev- og lærertests. |
