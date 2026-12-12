# Sikkerhedsplan for SRP-søgning

## Formål og afgrænsning

Dette dokument holder styr på den aftalte sikkerhedsplan for SRP-systemet,
beslutninger undervejs og status på delopgaver. Systemet er en PHP/MySQL-side
til søgning og registrering af SRP-titler og opgavebeskrivelser.

Fokus er sikkerhed. Arkitektur og styling behandles senere.

## Mål

- Beskytte systemet mod uvedkommende adgang.
- Give lærere adgang til at se, oprette og slette opgaver.
- Give elever adgang til titler og fag, men ikke opgavebeskrivelser.
- Håndhæve adgangsrettigheder på serveren, ikke kun i brugerfladen.

## Aftaler og beslutninger

- `.htaccess`-adgangskodebeskyttelse er sat op og virker ifølge brugeren.
- Brugeren har præciseret, at `.htpasswd` ligger ét niveau over webroden, og
  at alle endpoints viser adgangskodeprompten. Brugeren oplever nu, at
  korrekte loginoplysninger afvises på domænet; det er endnu ikke løst.
- Ved kontrol af `srp.kh-u.dk` blev HTTP viderestillet til HTTPS, og HTTPS
  svarede med en Basic Auth-udfordring. Gyldigt login er ikke testet her.
- Basic Auth er den nuværende, midlertidige adgangsbarriere. Den giver ikke
  særskilte elev- og lærerrettigheder.
- `.htpasswd` bør placeres uden for webroden, og `AuthUserFile` skal pege på
  filens absolutte serversti.
- Elever skal kun kunne se titler og fag. Opgavebeskrivelser skal kræve
  læreradgang.
- Adgang kræver applikationslogin; kataloget skal ikke være tilgængeligt for
  hele verden uden login.
- Applikationslogin er valgt, og adgangskoder skal gemmes som sikre hashes,
  aldrig i klartekst.
- Elever deler ét login og må kun søge skrivebeskyttet i titler og fag.
- Lærere har individuelle logins, men samme lærerrolle. De må søge og se alle
  opgaveformuleringer samt indsætte nye.
- Lærere må kun slette opgaveformuleringer, der er indtastet samme dag, som
  sletningen forsøges.
- Elevloginets adgangskode skal være stærk og ikke en forudsigelig værdi som
  `elev2026`. Da kontoen deles, kan enkelte elever ikke tilbagekaldes separat;
  adgangskoden skal kunne udskiftes, hvis den deles uden for målgruppen.
- En administrator opretter brugere og ændrer adgangskoder direkte i databasen
  i første version. Der skal ikke være brugeradministration i applikationen nu.
- En administratorrolle kan tilføjes senere, men indgår ikke i den første
  implementering.
- En særskilt funktion til at gendanne fejlslettede opgaver er ikke et krav i
  denne plan.
- Databasen sikkerhedskopieres årligt i forbindelse med masseoprettelsen.
- Implementeringen skal suppleres med unit tests og enkle brugertests med
  elev- og lærerrollen.
- Ændringer i arkitektur og styling er uden for denne plans nuværende scope.
- Ingen kodeændringer må implementeres, før brugeren udtrykkeligt har givet
  tilladelse til implementering.

## Plan og status

Status: **Gennemført**, **Ikke påbegyndt**, **Afventer verifikation** eller
**Afventer fejlsøgning**.
En delopgave markeres først gennemført, når ændringen er implementeret og den
tilhørende kontrol eller test er udført. Registrér dato og resultat i
ændringsloggen.

| # | Delopgave | Status | Afslutningskontrol |
|---|---|---|---|
| 1 | Aktivere adgangskodeprompt via `.htaccess` | **Gennemført (rapporteret)** | Brugeren bekræfter, at prompten vises. |
| 2 | Få gyldigt login accepteret med `.htpasswd` på det aktuelle domæne | **Afventer fejlsøgning** | Brugeren rapporterer, at de forventede loginoplysninger afvises. |
| 3 | Kontrollere at alle endpoints kræver `.htaccess`-adgangskode | **Gennemført (prompt testet)** | Brugeren har testet og bekræftet, at alle endpoints viser prompten. |
| 4 | Kontrollere at HTTPS virker | **Gennemført** | Kontrolleret: HTTP viderestiller til HTTPS, og HTTPS svarer med Basic Auth-udfordring. |
| 5 | Indføre serverbaseret elev-/læreradskillelse | **Ikke påbegyndt** | Elever kan kun hente titler og fag; lærerfunktioner kræver lærerlogin. |
| 6 | Begrænse opgavebeskrivelser til lærere | **Ikke påbegyndt** | Kontrollér, at elevsider og elev-endpoints ikke returnerer opgavebeskrivelser. |
| 7 | Fjerne SQL-injektion ved konsekvent at bruge parameteriserede forespørgsler | **Ikke påbegyndt** | Gennemgå søgninger og alle forespørgsler med brugerinput. |
| 8 | Forebygge XSS ved at escape databaseindhold før HTML-output | **Ikke påbegyndt** | Kontrollér titler, fag og opgavebeskrivelser i servergenereret HTML. |
| 9 | Validere input og beskytte oprettelse/sletning mod CSRF | **Ikke påbegyndt** | Test ugyldige værdier og at ændringer kræver gyldig CSRF-beskyttelse. |
| 10 | Begrænse databasekontoens rettigheder og beskytte konfigurationen | **Ikke påbegyndt** | Bekræft mindst mulige DB-rettigheder og at hemmeligheder ikke ligger i webroden eller Git. |
| 11 | Gennemgå fejlhåndtering, cache og produktionsfiler | **Ikke påbegyndt** | Fejl vises ikke til besøgende; beskyttede sider caches ikke; backupfiler er ikke offentligt tilgængelige. |

## Detaljeret plan for punkt 5: elev-/læreradskillelse

**Planstatus:** Planlagt, ikke implementeret.  
**Tilladelse til implementering:** Afventer brugerens udtrykkelige godkendelse.

### Foreslåede rettigheder

| Rolle | Må se | Må ændre |
|---|---|---|
| Ikke logget ind | Login-side; ingen katalogdata | Intet |
| Elev (fælles login) | Søge i opgavetitler og fag | Intet |
| Lærer (individuelt login; én fælles rolle) | Søge og se alle opgaveformuleringer | Indsætte opgaver; slette opgaver indtastet samme dag |
| Administrator | Ikke aktiveret i første omgang | Fastlægges, hvis rollen indføres senere |

Adgangsreglerne skal håndhæves på serveren for hver side og hvert data-endpoint.
Det er ikke tilstrækkeligt at skjule links, knapper eller data i browseren.

### Login og kontosikkerhed

- Brug applikationslogin med adgangskoder gemt som sikre hashes, aldrig i
  klartekst eller i kildekoden.
- I første version oprettes og vedligeholdes elev- og lærerkonti direkte i
  databasen af en administrator. Kun hashværdier må indsættes eller ændres.
- Udbyg eventuelt med brugeradministration i applikationen, hvis antallet af
  brugere vokser.
- Elevkontoen er fælles og har kun elevrettigheder. Brug en lang, tilfældig
  adgangskode frem for eksemplet `elev2026`, og skift den ved mistanke om
  deling uden for målgruppen.
- Lærerkonti er individuelle, så en lærers adgang kan fjernes uden at ændre
  andre læreres login. Alle lærerkonti får samme lærerrolle.
- Forbered rollemodellen, så en separat administratorrolle kan tilføjes senere;
  administratorrettigheder gives ikke til lærere automatisk.
- Beskyt login med HTTPS, sikre sessionscookies, sessionsfornyelse ved login
  og begrænsning af gentagne loginforsøg.
- Behold den nuværende `.htaccess`-beskyttelse, indtil applikationslogin og
  adgangskontrol for alle endpoints er implementeret og testet. Fjern først
  den globale Basic Auth-barriere ved en kontrolleret overgang, så elevlogin
  ikke blokeres, og ubeskyttede endpoints ikke åbnes.

### Foreslået rækkefølge

1. **Planlæg login og konti:** Opret et fælles elevlogin og individuelle
   lærerkonti med samme lærerrolle. Konti administreres direkte i databasen i
   første version. Sørg for, at modellen kan udvides med en særskilt
   administratorrolle senere.
2. **Kortlæg adgangspunkter:** Gennemgå sider, formularer og direkte PHP-/AJAX-
   endpoints for søgning, visning af opgavebeskrivelser, oprettelse og sletning.
3. **Fastlæg rolle- og adgangskontrol:** Planlæg en ensartet serverkontrol, der
   afviser manglende eller utilstrækkelige rettigheder på hvert endpoint.
4. **Adskil data efter rolle:** Elevsvar skal kun indeholde titler og fag.
   Elevsøgning må kun søge i synlige felter, så skjulte beskrivelser ikke kan
   udledes gennem søgeresultater. Lærersvar må indeholde opgavebeskrivelser.
5. **Beskyt lærerfunktioner:** Kræv lærerrolle for visning af beskrivelser,
   oprettelse og sletning — også ved direkte kald uden om brugerfladen.
   Begræns sletning på serversiden til opgaver, der er indtastet samme dag;
   det må ikke alene afhænge af, hvilke sletteknapper brugerfladen viser.
6. **Test rettighedsmatricen:** Test elev, lærer og ikke-logget-ind på alle
   relevante sider og endpoints. Kontrollér både tilladte og afviste svar samt,
   at elevsvar ikke indeholder opgavebeskrivelser.
7. **Planlæg idriftsættelse:** Afprøv ændringerne uden for produktion, og
   kontrollér at læreradgang fortsat virker, før elevadgang åbnes.

### Senere afklaring

- Hvilke konkrete funktioner skal en fremtidig administratorrolle have?
- Skal brugeroprettelse og ændring af adgangskoder flyttes ind i applikationen,
  hvis antallet af brugere vokser?

### Acceptkriterier før punkt 5 kan afsluttes

- Brugere uden login kan ikke hente katalogdata eller opgavebeskrivelser.
- Elever kan kun hente titler og fag, heller ikke opgavebeskrivelser fra HTML,
  JSON eller direkte endpoint-kald.
- Elever kan ikke oprette eller slette opgaver.
- Alle lærere kan efter login søge og se alle opgaveformuleringer samt
  indsætte nye.
- En lærer kan kun slette en opgaveformulering, der er indtastet samme dag;
  ældre opgaver afvises også ved direkte endpoint-kald.
- Uautoriserede og ikke-loggede kald afvises på serversiden.
- Adgangstests dækker alle relevante endpoints og roller.

### Berørte eksisterende filer

- `.htaccess` — HTTPS-viderestilling og Basic Auth.
- `classes/SrpDB.class.php` — databaseforespørgsler og søgninger.
- `classes/SrpView.class.php` — HTML-output fra databaseværdier.
- `includes/hentOpgaveID.inc.php` — endpoint, der henter en opgave.
- `includes/indsaetOpgaveForm.inc.php` — oprettelse af opgaver.
- `includes/sletOpgave.inc.php` — sletning af opgaver.
- `README.md` — vejledning om databasekonfiguration uden for webroden.

## Ændringslog

| Dato | Ændring eller aftale |
|---|---|
| 2026-12-12 | Brugeren bekræftede, at adgangskodebeskyttelsen via `.htaccess` er sat op og virker. |
| 2026-12-12 | Brugeren bekræftede, at `.htpasswd` ligger ét niveau over webroden, og at alle endpoints viser adgangskodeprompten. |
| 2026-12-12 | Brugeren rapporterede, at korrekte loginoplysninger afvises på domænet; fejlsøgning af login er åben. |
| 2026-12-12 | Domænet blev præciseret til `srp.kh-u.dk`. Kontrol bekræftede HTTP-viderestilling til HTTPS og en Basic Auth-udfordring på HTTPS. |
| 2026-12-12 | Aftalt mål for fremtidig elevadgang: Elever ser titler og fag, men ikke opgavebeskrivelser. Lærerfunktioner skal være beskyttet. |
| 2026-12-12 | Tidligere model: offentlig, skrivebeskyttet søgning i titler og fag. Den blev senere erstattet af login for alle brugere. |
| 2026-12-12 | Aftalt én lærerrolle: Alle lærere kan søge og se alle opgaveformuleringer samt indsætte nye; sletning er kun tilladt samme dag, som opgaven blev indtastet. Gendannelse af fejlsletninger er ikke et krav. |
| 2026-12-12 | Godkendt loginmodel: fælles elevlogin med adgang til titler og fag; individuelle lærerlogins med samme lærerrolle; fremtidig administratorrolle skal kunne tilføjes. Global `.htaccess`-adgang fjernes først efter testet overgang til applikationslogin. |
| 2026-12-12 | Brugeren bekræftede applikationslogin med adgangskoder gemt som sikre hashes. |
| 2026-12-12 | Aftalt at brugere oprettes og adgangskoder ændres direkte i databasen i første version; brugeradministration i applikationen kan overvejes ved vækst. |
| 2026-12-12 | Brugeren oplyste, at databasen sikkerhedskopieres årligt ved masseoprettelse, og at implementeringen skal have unit tests samt enkle tests af elev- og lærerrollen. |
| 2026-12-12 | Plan for punkt 5 skrevet. Brugeren har udtrykkeligt krævet, at intet implementeres uden særskilt tilladelse. |
| 2026-12-12 | Sikkerhedsplan oprettet. Øvrige delopgaver er endnu ikke implementeret eller verificeret. |
