# Overordnet plan for SRP-søgning

## Formål

Dette dokument samler rækkefølge, afhængigheder og fælles beslutninger for
arbejdet med SRP-systemet. De detaljerede opgaver og status føres i:

- [Sikkerhedsplan](./SIKKERHEDSPLAN.md)
- [Arkitekturplan](./ARKITEKTURPLAN.md)
- [Stylingplan](./STYLINGPLAN.md)

Planen fastlægger rækkefølge, men giver ikke tilladelse til implementering.
Ingen kodeændringer må udføres, før brugeren udtrykkeligt har godkendt dem.

## Overordnet rækkefølge

**Sikkerhed har højeste prioritet**, men sikkerhedsarbejdet kræver en begrænset
arkitekturforberedelse. Derfor gennemføres først den nødvendige kortlægning og
det minimale fælles grundlag — ikke en fuld arkitekturomskrivning. Derefter
implementeres sikkerheden, de resterende arkitekturopgaver og til sidst styling.

| Fase | Arbejde | Status | Afhængighed |
|---|---|---|---|
| 0 | Afklar driftsforudsætninger, database og ændrings-/tilbagerulningsprocedure | **Ikke påbegyndt** | Før databaseændringer og produktionstilpasninger |
| 1 | Kortlæg aktive sider og endpoints; etabler kun nødvendig fælles arkitektur | **Ikke påbegyndt** | Forudsætning for at beskytte alle indgange |
| 2 | Implementér og test adgangskontrol, roller og øvrige sikkerhedstiltag | **Ikke påbegyndt** | Fase 1; sikkerhedsplanen |
| 3 | Gennemfør resterende arkitekturforbedringer trinvist | **Ikke påbegyndt** | Koordineres med sikkerhedskontrollerne |
| 4 | Gennemfør stylingforbedringer | **Ikke påbegyndt** | Når login og centrale brugerflows er stabile |
| 5 | Samlet test, udrulning og tilbagerulningskontrol | **Ikke påbegyndt** | Efter de ændringer, der godkendes til implementering |

## Fælles beslutninger

- **Adgang:** Alle brugere skal logge ind. Elever deler én konto og kan kun
  søge i titler og fag. Lærere har individuelle konti og én fælles lærerrolle.
- **Lærerrettigheder:** Lærere kan se alle opgaveformuleringer og indsætte nye.
  Sletning er kun tilladt samme dag, som opgaven blev indtastet.
- **Administrator:** En administratorrolle kan tilføjes senere, men er ikke
  nødvendig i første version. Brugere oprettes og adgangskoder ændres direkte
  i databasen af en administrator.
- **Adgangskoder:** Gemmes som sikre hashes, aldrig i klartekst.
- **Katalogdata:** Opgavebeskrivelser må ikke returneres til elevrollen eller
  kunne udledes gennem søgning.
- **Styling:** Udføres til sidst; visuel identitet ændres ikke uden særskilt
  aftale.
- **Implementering:** Afventer altid brugerens udtrykkelige godkendelse.

## Nødvendige forberedelser og drift

- Aktive sider, formularer og direkte data-endpoints skal kortlægges, før
  adgangskontrol ændres.
- Serveren bruger PHP 8.4. Databaseversionen er oplyst som 10.6; den konkrete
  databasemotor og versionsstreng skal bekræftes, før versionsafhængige valg
  træffes.
- Masseoprettelse foregår manuelt direkte i databasen. Databasen sikkerhedskopieres
  årligt i forbindelse med masseoprettelsen.
- Før ændringer af databaseskemaet, eksempelvis oprettelse af brugertabel, skal
  backup og tilbagerulning af databasen afklares særskilt. En GitHub-branch
  ruller kun kode tilbage, ikke databaseændringer.
- Serverfiler udrulles via GitHub-brancher. Unit tests laves under
  implementeringen, suppleret med enkle brugertests med elev- og lærerrollen.
- Den nuværende `.htaccess`-adgang beskytter endpoints, men brugeren har
  rapporteret, at gyldige loginoplysninger afvises. HTTP-viderestilling til
  HTTPS og Basic Auth-prompten er kontrolleret. Behold adgangsbarrieren, indtil
  en ny applikationsloginløsning og alle endpoint-rettigheder er testet.

## Afhængigheder og kendte faldgruber

1. **Kortlægning før adgangskontrol:** Alle direkte PHP- og AJAX-endpoints skal
   med, ikke kun siderne og deres knapper.
2. **Applikationslogin før fjernelse af Basic Auth:** En global `.htaccess`-
   prompt kan ikke skelne mellem elev- og lærerrettigheder. Fjern den først,
   når applikationslogin beskytter alle dataendpoints.
3. **Serverkontrol af sletning:** Begrænsningen til samme dag må håndhæves på
   serveren/databaseforespørgslen, ikke kun ved at skjule sletteknappen.
4. **Databaseændringer har separat rollback:** Kodebrancher og databaseændringer
   skal håndteres hver for sig.
5. **Gamle beslutninger:** Offentlig adgang uden login blev tidligere overvejet,
   men er erstattet af login for både elev- og læreradgang.

## Afslutningskriterier

- De godkendte opgaver i hver delplan er gennemført og har bestået deres
  afslutningskontroller.
- Elev- og lærerforløb er testet, og ingen rolle får mere adgang end aftalt.
- Databaseændringer og kodeudrulning har hver deres plan for backup og
  tilbagerulning.
- Styling er kontrolleret på relevante skærmstørrelser uden at ændre
  funktionaliteten utilsigtet.
- De tre delplaner og denne overordnede plan afspejler den aktuelle status.

## Ændringslog

| Dato | Ændring eller aftale |
|---|---|
| 2026-12-12 | Overordnet rækkefølge fastlagt: nødvendig arkitekturforberedelse, sikkerhed, resterende arkitektur, derefter styling. |
| 2026-12-12 | Overordnet plan oprettet i `docs/`. Ingen kode implementeret; implementering afventer særskilt godkendelse. |
