//var element;

function search(name){
    if(name.length>0){
        fetchSearchData(name);
    }else{
        //hvis der ikke står noget i søgefeltet
        fetchSearchData("xxx");
    }
}


function soegElev(name, callback1, callback2){
    if(name.length>0){
        callback1(name, callback2);
    }else{
        //hvis der ikke står noget i søgefeltet
        callback1("xxx", callback2);
    }
}

//SRP
function soegTitel(name, callback1, callback2){
    if(name.length>0){
        callback1(name, callback2);
    }else{
        //hvis der ikke står noget i søgefeltet
        callback1("xxx", callback2);
    }
}

//SRP

function hentSearchData2(name, callback){
    fetch('searchTitel.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => callback(res))
    .catch(e => console.error('Error: ' + e))
    //.catch(e => alert(e+name))
}

function hentSearchData(name, callback){
    fetch('searchTitel.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(d => callback(d))
    .catch(e => console.error('Error: ' + e))
}

//i forbindelse med at få vist en opgaveformulering ved onclick i tabellen
function fetchOpgaveFormulering(opgaveID){ //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
    fetch('includes/hentOpgaveID.inc.php', {
        method: 'POST',
        body: new URLSearchParams('opgaveID=' + opgaveID)
    }).then(res => res.json())
    .then(res => visOpgaveformuleringen(res))
    .catch(e => console.error('Error: ' + e))
}

function selectText() {
  const input = document.getElementById("text-box");
  input.focus();
  input.select();
}

function evaluerSletning(value){
    if(value){
        alert("opgaven blev slettet");
        window.location.href = window.location.href;
    }else{
        alert("opgaven blev ikke slettet");
    }
}

//sletter en opgave  ///<<<<<<<<<<<<<<<<<<<<
function sletOpgave(opgaveID){
    let text = "Er du sikker på, at opgaven skal slettes?";
    if (confirm(text) == true) {
        fetch('includes/sletOpgave.inc.php', {
            method: 'POST',
            body: new URLSearchParams('opgaveID=' + opgaveID)
            }).then(res => res.json())
            .then(res => evaluerSletning(res))
            .catch(e => console.error('Error: ' + e))
    } else {
        text = "Opgaven slettes ikke.";
    }
    
    
    
}

function visOpgaveformuleringen(data){
    const dataViewer = document.getElementById("dataViewerOpgavetekst2");
    dataViewer.innerHTML = "";

    const table = document.createElement("table");
    table.setAttribute("class", "ramme");
    //for(let i = 0; i < data.length; i++){
        const tr1 = document.createElement("tr");
        const tr2 = document.createElement("tr");
        const tr3 = document.createElement("tr");
        const td1 = document.createElement("td");
        td1.setAttribute("style","color: blue");
        const td2 = document.createElement("td");
        td2.setAttribute("style","color: blue");
        const td3 = document.createElement("td");
        td3.setAttribute("colspan", "3");
        td3.setAttribute("id", "text-box");
        const td4 = document.createElement("td");
        //const p = document.createElement("p");
        td1.innerText = data[0]['Opgavetitel'];
        td2.innerText = data[0]['skoleaar'];
        td3.innerText = data[0]['Opgavetekst'];
        //td3.onclick = selectText();
        tr1.appendChild(td1);
        tr1.appendChild(td2);
        tr2.appendChild(td3);
        table.appendChild(tr1);
        table.appendChild(tr2);
    //}
    dataViewer.appendChild(table);
}

//SRP
//Viser resultatet af en almindelig titelsøgning
function viewSearchResultTekstSoegning(data){
    //alert(data[0]['opgaveID']);
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    const form = document.createElement("form");
    form.setAttribute("method", "post");
    form.setAttribute("action", window.location.href);
    form.setAttribute("class", "ramme");
    const table = document.createElement("table");
    table.setAttribute("class", "soegeTabel");
    
    for(let i = 0; i < data.length; i++){
        const row = document.createElement("tr");
        const cell1 = document.createElement("td");
        const cell2 = document.createElement("td");
        const radio = document.createElement("input");
        cell1.innerText = data[i]['Opgavetitel'];
        radio.setAttribute("type", "radio");
        radio.setAttribute("name", "opgaveID");
        radio.setAttribute("value", data[i]['opgaveID']);
        cell2.appendChild(radio);
        row.appendChild(cell1);
        row.appendChild(cell2);
        table.appendChild(row);
    }
    form.appendChild(table);
    const submit = document.createElement("input");
    submit.setAttribute("type", "submit");
    submit.setAttribute("value", "Vis opgaven");
    submit.setAttribute("name", "vis_knap");
    form.appendChild(submit);
    dataViewer.appendChild(form);
}

function viewSearchResultTekstSoegningNy(data){
    //alert(data[0]['opgaveID']);
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    const table = document.createElement("table");
    table.setAttribute("class", "ramme");

    for(let i = 0; i < data.length; i++){
        const tr = document.createElement("tr");
        const td1 = document.createElement("td");
        const td2 = document.createElement("td");
        const td3 = document.createElement("td");
        td1.innerText = data[i]['fag1'];
        td2.innerText = data[i]['fag2'];
        //td3.setAttribute('onclick', fetchOpgaveFormulering(data[i]['opgaveID']));
        //td3.setAttribute('onclick', alert('xxx'));
        td3.onclick = function() {
            fetchOpgaveFormulering(data[i]['opgaveID']);
            //fetchOpgaveFormulering(data[i]['100']);
        };
        td3.innerText = data[i]['Opgavetitel'];  //<<<<<<<<<<<<<<<< onclick=fetchOpgaveFormulering('".$d['opgaveID']."')
        tr.appendChild(td1);
        tr.appendChild(td2);
        tr.appendChild(td3);
        table.appendChild(tr);
    }
    dataViewer.appendChild(table);
}
/*
function hentSearchDataAlle(name, callback){
    fetch('searchAlle.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => callback(res))
    .catch(e => console.error('Error: ' + e))
}

function searchTest2(name, callback1, callback2){
    if(name.length>0){
        callback1(name, callback2);
    }else{
        //hvis der ikke står noget i søgefeltet
        callback1("xxx", callback2);
    }
}

function fetchSearchDataTest(name, callback){
    fetch('search.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => callback(res))
    .catch(e => console.error('Error: ' + e))
}

//searchTest2(name,fetchSearchDataTest,viewSearchResult);

function fetchSearchData(name){
    fetch('search.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => viewSearchResult(res))
    .catch(e => console.error('Error: ' + e))
}

//Viser resultatet af en almindelig elevsøgning.
function viewSearchResultElevSoegning(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        p.innerHTML = "<a href='tel:" + data[i]["telefon"] + "'>" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + ", " + data[i]["husNavn"].substr(0,3) + " " + data[i]["vaerelsesNummer"] +", " + data[i]["klasseNavn"] + "</a>";
        dataViewer.appendChild(p);
    }
}




//Viser resultatet af en almindelig elevsøgning.
function viewSearchResultElevSoegningxxx(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        p.innerHTML = "" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + ", " + data[i]["husNavn"].substr(0,3) + " " + data[i]["vaerelsesNummer"] +", " + data[i]["klasseNavn"] + "";
        dataViewer.appendChild(p);
    }
}

//i forbindelse med søgning efter elevid til visning af samlet morgenfravær for en elev
function search3(name){
    if(name.length>0){
        fetchSearchData3(name);
    }else{
        //hvis der ikke står noget i søgefeltet
        fetchSearchData3("xxx");
    }
}

//i forbindelse med søgning efter elevid til fjernelse af morgenfravær
function search4(name){
    if(name.length>0){
        fetchSearchData4(name);
    }else{
        //hvis der ikke står noget i søgefeltet
        fetchSearchData4("xxx");
    }
}

//bruges i relation med at få vist elevers morgenmadsfravær ved søgning
function fetchSearchData3(name){
    fetch('search.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => viewSearchResult3(res))
    .catch(e => console.error('Error: ' + e))
}

//bruges i relation med at fjerne elevers morgenmadsfravær ved søgning
function fetchSearchData4(name){
    fetch('search.php', {
        method: 'POST',
        body: new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => viewSearchResultxxxx(res))
    .catch(e => console.error('Error: ' + e));
}


//er ikke færdig endnu !!!!!!!!!!!!!!!!!!!!!!!!
//skal bruge returværdien til noget -> kvittering for fjernelse af fravær
//fjerner en elevs morgenfravær den pågældende dag
function fjernElevsFravaer(elevID){
    fetch('includes/fjernElevsFravaer.inc.php', {
        method: 'POST',
        body: new URLSearchParams('elevID=' + elevID)
    })
    .then(res => res.json())
    .then(res => viewSearchResult5(res))
    .catch(e => console.error('Error: ' + e ));
}

function visMorgenmadsfravaeret(elevID){
    fetch('soegMorgenmadsudeblivelser.php', {
        method: 'POST',
        body: new URLSearchParams('elevID=' + elevID)
    }).then(res => res.json())
    .then(res => viewSearchResult4(res))
    .catch(e => console.error('Error: ' + e ));
}

function visRetElev(elevID){
    fetch('includes/hentElevInfo.inc.php', {
        method: 'POST',
        body: new URLSearchParams('elevID=' + elevID)
    }).then(res => res.json())
    .then(res => viewSearchRetElev(res))
    .catch(e => console.error('Error: ' + e ));
}
//hvis mode = 0 -> opret ny elev, mode = 1 -> ret elev
function soegLedigeVaerelserHus(husID,mode){
    fetch('includes/soegLedigeVaerelserHus.php', {
        method: 'POST',
        body: new URLSearchParams('husID=' + husID)
    }).then(res => res.json())
    .then(res => visLedigeVaerelserHus(res,mode))
    .catch(e => console.error('Error: ' + e ));
}


function visLedigeVaerelserHus(data,mode){
    let dataViewerLedigeVaerelserNavn = "";
    if(mode==0){
        dataViewerLedigeVaerelserNavn = "dataViewerLedigeVaerelserOpret";
    }else{
       dataViewerLedigeVaerelserNavn = "dataViewerLedigeVaerelserRet";
    }
    const dataViewer = document.getElementById(dataViewerLedigeVaerelserNavn); 

    //console.log("i main, visLedigeVaerelserHus");
    dataViewer.innerHTML=""; //----------------------------------------------------
    //Hvis der allerede er en dropdown i forvejen, skal den fjernes
    if(dataViewer.hasChildNodes()){
            dataViewer.removeChild(dataViewer.firstChild);
            //alert("fjernet child");
        }
    //Hvis der ikke er nogen ledige værelser, skal der ikke ske noget
    if(data.length){
        //console.log("i main, visLedigeVaerelserHus;" + data[0]['vaerelseID'] + " " + data[0]['vaerelsesNummer']);
        const select = document.createElement("select");
        let attr = document.createAttribute("name");
        attr.value = "vaerelser";
        select.setAttributeNode(attr);
        let attr2 = document.createAttribute("id");
        attr2.value = "vaerelser";
        select.setAttributeNode(attr2);
        const option = document.createElement("option");
        option.innerHTML = "Vælg værelse";
        select.appendChild(option);
        for(let i = 0; i < data.length; i++){
            let option = document.createElement("option");
            option.value = data[i]["vaerelseID"];
            option.innerHTML = data[i]["vaerelsesNummer"];
            select.appendChild(option);
        }
        dataViewer.append(select);
    }
}

//viser resultatet af søgningen for en elev. I forbindelse med visning af en elevs morgenfravær. Returnere elevens elevID
function viewSearchResultMorgenmadsFravaer(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        let elevID = data[i]["elevID"];
        p.innerHTML = "<a onclick='visMorgenmadsfravaeret( "+ elevID +");'" + ">" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + ", " + data[i]["husNavn"].substr(0,3) + " " + data[i]["vaerelsesNummer"] +", " + data[i]["klasseNavn"] + "</a>";
        dataViewer.appendChild(p);
    }
}

function viewSearchResultRetElev(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        let elevID = data[i]["elevID"];
        p.innerHTML = "<a onclick='visRetElev( "+ elevID +");'" + ">" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + ", " + data[i]["husNavn"].substr(0,3) + " " + data[i]["vaerelsesNummer"] +", " + data[i]["klasseNavn"] + "</a>";
        dataViewer.appendChild(p);
    }
}

//viser en oversigt over elever fra elevsøgninger; også dem som ikke er tildelt værelse;
function viewSearchResultRetElevAlle(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        let elevID = data[i]["elevID"];
        p.innerHTML = "<a onclick='visRetElev( "+ elevID +");'" + ">" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + "</a>";
        dataViewer.appendChild(p);
    }
}

//viser resultatet af søgningen for en elev. I forbindelse med fjernelse af morgenfravær. Returnere elevens elevID
function viewSearchResultFjernMorgenfravaer(data){
    const dataViewer = document.getElementById("dataViewer4");
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        let elevID = data[i]["elevID"];
        //her skal den valgte elevs frafær fra morgenmaden fjernes -> indsættes i databasen for den pågældende dag
        p.innerHTML = "<a onclick='fjernElevsFravaer( "+ elevID +");'" + ">" + data[i]["fornavn"] + " " 
        + data[i]["efternavn"].substr(0,20) + ", " + data[i]["husNavn"].substr(0,3) + " " + data[i]["vaerelsesNummer"] +", " + data[i]["klasseNavn"] + "</a>";
        dataViewer.appendChild(p);
    }
}
//i forbindelse med at vise hvilke dage en elev har haft morgenmadsfravær
function viewSearchResult4(data){
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = "<p>Ugenr dag måned</p>";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        p.innerHTML = data[i]["uge"] + " " 
        + data[i]["ugedag"].substr(0,20) + ", " + data[i]["dag"].substr(0,3) + " " + data[i]["maned"];
        dataViewer.appendChild(p);
    }
}
/*
<form action="/retElev.php" method="post">
    <input type="hidden" name="elevID" value="1000">
    <input type="text" name="navn" value="elev elevsen" readonly>
    <input type="submit" value="Ret elev">
</form>


function viewSearchRetElev(data){
    document.getElementById("searchBox").value = "";
    const elevID = data[0]["elevID"];
    const fornavn = data[0]["fornavn"];
    const efternavn = data[0]["efternavn"];
    //const hus = data[0]["husNavn"];
    //const vaerelse = data[0]["vaerelsesNummer"];
    //const initialer = data[0]["initialer"];
    //const f_dato = data[0]["f_dato"];
    //const telefon = data[0]["telefon"];
    //const klasse = data[0]["klasseNavn"];
    const dataViewer = document.getElementById("dataViewer");
    dataViewer.innerHTML = 
        '<form action="/elevAdm.php" method="post">' +
        '<input type="hidden" name="elevID" value="'+elevID +'">' +
        '<input type="text" name="navn" value="'+fornavn+ ' ' + efternavn + '" readonly><br>' +
//        '<input type="text" name="navn" value="'+ hus+ ' ' + vaerelse +', ' +f_dato + '" readonly><br>' +
//        '<input type="text" name="navn" value="'+ initialer + ', ' + klasse + ', ' + telefon + '" readonly><br>' +
        
        '<input type="submit" value="Ret elev">' +
        '</form>';
    //document.getElementById("retElevSoegning").style.visibility = "hidden";
    //const p = document.createElement("p");
    //p.innerHTML = data[0]["fornavn"] + " " + data[0]["efternavn"];
    //dataViewer.appendChild(p);
}

//i forbindelse med fjernelse af morgenfravær gives der en kvittering for fjernelse
function viewSearchResult5(data){
    const dataViewer = document.getElementById("dataViewer4");
    if(data==1){
        dataViewer.innerHTML = "Fraværet blev fjernet.";
    }else{
        dataViewer.innerHTML = "Fraværet blev ikke fjernet.";
    }
}


//Generel funktion som returnerer elevID ved elevsøgning
function searchX(name){
    if(name.length>0){
        fetchSearchDataX(name);
    }else{
        //hvis der ikke står noget i søgefeltet
        fetchSearchDataX("xxx");
    }
}

function fetchSearchDataX(name){
    fetch('search.php', {
        "method": "POST",
        "body": new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => viewSearchResultX(res))
    .catch(e => console.error('Error: ' + e))
}

//læserosfravær
function viewSearchResultLaeseRoFravaer(data){
    const dataViewer = document.getElementById("dataViewerX2");
    const dataViewerForm = document.getElementById("dataViewerX3");
    dataViewer.addEventListener('click', ev => {
        const retur = ev.target.innerHTML;
        const array = retur.split(", ");
        //console.log('click' , array[3]);
        dataViewer.innerHTML="";

        const div = document.createElement("div");
        const form = document.createElement("div");

        const label = document.createElement("label");
        const label2 = document.createElement("label");
        const label3 = document.createElement("label");
        //const label4 = document.createElement("label"); //*
        const br = document.createElement("br");
        const br2 = document.createElement("br");
        const br3 = document.createElement("br");
        const br4 = document.createElement("br"); //*
        const br5 = document.createElement("br"); //*
        label.innerHTML = retur;
        form.append(label);
        form.append(br);
        form.setAttribute("class", "ramme");
        const r1 = document.createElement("INPUT");
        r1.setAttribute("type", "radio");
        r1.setAttribute('name', 'skole');
        r1.setAttribute('value', 0);
        r1.setAttribute('checked', 'checked');
        r1.setAttribute('id', "radioSkole");
        label2.innerHTML = "Lovligt fravær";
        form.append(r1);
        form.append(label2);
        form.append(br2);
        
        const r2 = document.createElement("INPUT");
        r2.setAttribute("type", "radio");
        r2.setAttribute('name', 'skole');
        r2.setAttribute('value', 1);
        r2.setAttribute('id', "radioSygHjemme");
        label3.innerHTML = "Ikke lovligt fravær";
        form.append(r2);
        form.append(label3);
        form.append(br3);
        /*
        const r3 = document.createElement("INPUT");
        r3.setAttribute("type", "radio");
        r3.setAttribute('name', 'skole');
        r3.setAttribute('value', 2);
        label4.innerHTML = "Zover Hjemme";
        form.append(r3);
        form.append(label4);
        form.append(br4);
        form.append(br5);

        const submit = document.createElement('input');
        submit.setAttribute("type", "submit");
        submit.setAttribute("value", "Send");
        //const tekst ="alert('" + array[3] + "')";
        //const erSygSkole = false;
        
        //const tekst ="gemDataTilDB("+ array[3] + "," + true + ")";
        //submit.setAttribute("onclick", tekst);

        submit.addEventListener("click", () => {
            let fravaerKode = -1;
            if(document.getElementById("radioSkole").checked){
                fravaerKode = 0;
            }else{
                fravaerKode = 1;
            }
            //alert(fravaerKode);
            gemLaeseRoDataTilDB(array[3], fravaerKode);   //erstattes---------------------------<--------------
          });

        form.append(submit);
        div.append(form);
        dataViewerForm.innerHTML="";
        dataViewerForm.append(div);
        
    });
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        p.innerHTML = data[i]["fornavn"] + " " + data[i]["efternavn"].substr(0,10) + ", "
        + data[i]["husNavn"] + " " + data[i]["vaerelsesNummer"] + ", " 
        + data[i]["klasseNavn"] + ", " 
        + data[i]["elevID"] ;
        dataViewer.appendChild(p);
        
    }
}



function search2(name){
    if(name.length>0){
        fetchSearchData2(name);
    }else{
        //hvis der ikke står noget i søgefeltet
        fetchSearchData2("xxx");
    }
}

function fetchSearchData2(name){
    fetch('search.php', {
        "method": "POST",
        "body": new URLSearchParams('name=' + name)
    }).then(res => res.json())
    .then(res => viewSearchResult2(res))
    .catch(e => console.error('Error: ' + e))
}

async function gemSygeMeldingDBxxx(obj) {
    const response = await fetch(
        "storeSyg.php",
        {
            "method": "POST",
            "body": JSON.stringify(obj),
            "headers": {
                "x-rapidapi-host": "carbonfootprint1.p.rapidapi.com",
                "x-rapidapi-key": "your_api_key"
            }
        }
    );
    const data = await response.json(); // Extracting data as a JSON Object from the response
    //console.log("11: responsData: " + data.svar);
    return data.svar;
    
}

async function gemSygeMeldingDB(obj) {
    try{
        const response = await fetch(
            "https://kostskolen.nu/storeSyg.php",
            {
                "method": "POST",
                "body": JSON.stringify(obj),
                "headers": {
                    "Content-Type": "application/json; charset=utf-8"
                }
            }
        );

        if (!response.ok){
            throw new Error(`HTTP error: ${response.status}`);
        }

        const data = await response.json();
        //console.log("11: responsData: " + data.svar);
        return data.svar;
    }catch (error){
        console.log(`fejl i gemSygeMeldingDB ${error}`)
    }
}

async function gemLaeseroTilDB(obj) {
    try{
        const response = await fetch(
            "https://kostskolen.nu/storeLaesero.php", 
            {
                "method": "POST",
                "body": JSON.stringify(obj),
                "headers": {
                    "Content-Type": "application/json; charset=utf-8"
                }
            }
        );

        if (!response.ok){
            throw new Error(`HTTP error: ${response.status}`);
        }

        const data = await response.json();
        //console.log("xx: responsData: " + data.svar);
        return data.svar;
    }catch (error){
        console.log(`fejl i gemLaeseroTilDB ${error}`)
    }
}

function gemLaeseRoDataTilDB(elevID,kode){
    //alert(kode);
    const data = {
        elevID: elevID,
        kode: kode
    };
    gemLaeseroTilDB(data).then(svar =>{
        if(svar == true){
            //alert("gemt i DB");
            location.reload();
        }else{
            alert("Læserofravær blev ikke gemt.");
            location.reload();
        }
    });
}



function gemDataTilDB(elevID,erSygSkole){
    //alert("73: " + erSygSkole);
    const data = {
        elevID: elevID,
        erSygSkole: erSygSkole
    };
    gemSygeMeldingDB(data).then(svar =>{
        if(svar == true){
            //alert("gemt i DB");
            location.reload();
        }else{
            //alert(svar);
            alert("Sygemelding eller morgenfravær blev ikke gemt!");
            location.reload();
        }
    });
}

//Vedrørende sygemelding

function viewSearchResultSygemelding(data){
    const dataViewer = document.getElementById("dataViewer2");
    const dataViewerForm = document.getElementById("dataViewer3");
    dataViewer.addEventListener('click', ev => {
        const retur = ev.target.innerHTML;
        const array = retur.split(", ");
        //console.log('click' , array[3]);
        dataViewer.innerHTML="";

        const div = document.createElement("div");
        const form = document.createElement("div");
        //form.setAttribute("action","/action_page.php");
        //form.setAttribute("method","get");



        const label = document.createElement("label");
        const label2 = document.createElement("label");
        const label3 = document.createElement("label");
        const label4 = document.createElement("label"); //*
        const br = document.createElement("br");
        const br2 = document.createElement("br");
        const br3 = document.createElement("br");
        const br4 = document.createElement("br"); //*
        const br5 = document.createElement("br"); //*
        label.innerHTML = retur;
        form.append(label);
        form.append(br);
        form.setAttribute("class", "ramme")
        const r1 = document.createElement("INPUT");
        r1.setAttribute("type", "radio");
        r1.setAttribute('name', 'skole');
        r1.setAttribute('value', 0);
        r1.setAttribute('checked', 'checked');
        r1.setAttribute('id', "radioSkole")
        label2.innerHTML = "Syg Skole";
        form.append(r1);
        form.append(label2);
        form.append(br2);
        
        const r2 = document.createElement("INPUT");
        r2.setAttribute("type", "radio");
        r2.setAttribute('name', 'skole');
        r2.setAttribute('value', 1);
        r2.setAttribute('id', "radioSygHjemme")
        label3.innerHTML = "Syg Hjemme";
        form.append(r2);
        form.append(label3);
        form.append(br3);
        
        const r3 = document.createElement("INPUT");
        r3.setAttribute("type", "radio");
        r3.setAttribute('name', 'skole');
        r3.setAttribute('value', 2);
        label4.innerHTML = "Zover Hjemme";
        form.append(r3);
        form.append(label4);
        form.append(br4);
        form.append(br5); //*

        const submit = document.createElement('input');
        submit.setAttribute("type", "submit");
        submit.setAttribute("value", "Send");
        //const tekst ="alert('" + array[3] + "')";
        //const erSygSkole = false;
        
        //const tekst ="gemDataTilDB("+ array[3] + "," + true + ")";
        //submit.setAttribute("onclick", tekst);

        submit.addEventListener("click", () => {
            let fravaerKode = -1;
            if(document.getElementById("radioSkole").checked){
                fravaerKode = 0;
            }else if(document.getElementById("radioSygHjemme").checked){
                fravaerKode = 1;
            }else{
                fravaerKode = 2;
            }
            //alert(fravaerKode);
            gemDataTilDB(array[3], fravaerKode);
          });

        form.append(submit);
        div.append(form);
        dataViewerForm.innerHTML="";
        dataViewerForm.append(div);
        
    });
    dataViewer.innerHTML = "";
    for(let i = 0; i < data.length; i++){
        const p = document.createElement("p");
        p.innerHTML = data[i]["fornavn"] + " " + data[i]["efternavn"].substr(0,10) + ", "
        + data[i]["husNavn"] + " " + data[i]["vaerelsesNummer"] + ", " 
        + data[i]["klasseNavn"] + ", " 
        + data[i]["elevID"] ;
        dataViewer.appendChild(p);
        
    }
    
}
*/
